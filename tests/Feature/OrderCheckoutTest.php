<?php

namespace Tests\Feature;

use App\Models\Menu;
use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderCheckoutTest extends TestCase
{
    use RefreshDatabase;

    private function menu(array $override = []): Menu
    {
        return Menu::create(array_merge(['nama_menu' => 'Kopi', 'harga' => 20000], $override));
    }

    private function payload(Menu $menu, array $override = []): array
    {
        return array_merge([
            'menu_id' => $menu->id_menu,
            'quantity' => 3,
            'phone' => '081234567890',
            'address' => 'Jl. Kalimantan No. 37, Jember',
            'delivery_date' => now()->addDay()->toDateString(),
            'time_slot' => config('booking.slots')[0],
        ], $override);
    }

    public function test_place_order_calculates_total_on_server(): void
    {
        $user = User::factory()->create();
        $menu = $this->menu();

        $payload = $this->payload($menu, ['price' => 1]);
        $response = $this->actingAs($user)->post(route('orders.store'), $payload);

        $order = Order::firstOrFail();
        $response->assertRedirect(route('checkout.show', $order));
        $this->assertEquals(60000, $order->total_price);
        $this->assertSame('pending', $order->status);
        $this->assertDatabaseHas('orders', ['id' => $order->id, 'delivery_date' => $payload['delivery_date']]);
        $this->assertDatabaseHas('order_details', ['order_id' => $order->id, 'menu_id' => $menu->id_menu, 'quantity' => 3]);
    }

    public function test_full_slot_is_rejected(): void
    {
        $user = User::factory()->create();
        $menu = $this->menu();
        config(['booking.slot_capacity' => 1]);

        $this->actingAs($user)->post(route('orders.store'), $this->payload($menu));
        $response = $this->actingAs($user)->post(route('orders.store'), $this->payload($menu));

        $response->assertSessionHasErrors('time_slot');
        $this->assertSame(1, Order::count());
    }

    public function test_past_delivery_date_is_rejected(): void
    {
        $user = User::factory()->create();
        $menu = $this->menu();

        $this->actingAs($user)
            ->post(route('orders.store'), $this->payload($menu, ['delivery_date' => now()->subDay()->toDateString()]))
            ->assertSessionHasErrors('delivery_date');
    }

    public function test_started_slots_are_unavailable_but_future_slots_remain_open(): void
    {
        $this->travelTo(now()->setTime(10, 30));
        $user = User::factory()->create();

        $response = $this->actingAs($user)->getJson(
            route('orders.slots').'?date='.today()->toDateString()
        );

        $response->assertOk();
        $this->assertSame(true, $response->json('0.started'));
        $this->assertSame(0, $response->json('0.remaining'));
        $this->assertSame(false, $response->json('1.started'));
        $this->assertSame(5, $response->json('1.remaining'));
    }

    public function test_order_cannot_use_a_slot_that_has_started_today(): void
    {
        $this->travelTo(now()->setTime(21, 0));
        $user = User::factory()->create();
        $menu = $this->menu();

        $slotsResponse = $this->actingAs($user)
            ->getJson(route('orders.slots').'?date='.today()->toDateString());

        $slotsResponse->assertOk();
        $this->assertSame(true, $slotsResponse->json('4.started'));
        $this->assertSame(0, $slotsResponse->json('4.remaining'));

        foreach ([0, 4] as $slotIndex) {
            $this->actingAs($user)
                ->post(route('orders.store'), $this->payload($menu, [
                    'delivery_date' => today()->toDateString(),
                    'time_slot' => config('booking.slots')[$slotIndex],
                ]))
                ->assertSessionHasErrors('time_slot');
        }

        $this->assertDatabaseCount('orders', 0);
    }

    public function test_payment_simulation_marks_order_paid(): void
    {
        $user = User::factory()->create();
        $menu = $this->menu();
        $this->actingAs($user)->post(route('orders.store'), $this->payload($menu));
        $order = Order::firstOrFail();

        $this->actingAs($user)->post(route('checkout.pay', $order), [
            'payment_method' => 'dana', 'wallet_phone' => '081234567890', 'pin' => '123456',
        ])->assertRedirect(route('checkout.show', $order));

        $this->assertSame('paid', $order->fresh()->status);
        $this->assertSame('dana', $order->fresh()->payment_method);
    }

    public function test_pin_000000_simulates_failed_payment(): void
    {
        $user = User::factory()->create();
        $menu = $this->menu();
        $this->actingAs($user)->post(route('orders.store'), $this->payload($menu));
        $order = Order::firstOrFail();

        $this->actingAs($user)->post(route('checkout.pay', $order), [
            'payment_method' => 'gopay', 'wallet_phone' => '081234567890', 'pin' => '000000',
        ])->assertSessionHasErrors('pin');

        $this->assertSame('pending', $order->fresh()->status);
    }

    public function test_other_user_cannot_open_checkout(): void
    {
        $owner = User::factory()->create();
        $menu = $this->menu();
        $this->actingAs($owner)->post(route('orders.store'), $this->payload($menu));
        $order = Order::firstOrFail();

        $this->actingAs(User::factory()->create())->get(route('checkout.show', $order))->assertForbidden();
    }

    public function test_checkout_page_shows_menu_name(): void
    {
        $user = User::factory()->create();
        $menu = $this->menu(['nama_menu' => 'Kue Pandan']);
        $this->actingAs($user)->post(route('orders.store'), $this->payload($menu));

        $this->actingAs($user)->get(route('checkout.show', Order::firstOrFail()))
            ->assertOk()
            ->assertSee('Kue Pandan')
            ->assertSee('Jadwal pengiriman')
            ->assertSee('Batalkan Pesanan');
    }

    public function test_customer_can_cancel_a_pending_order(): void
    {
        $user = User::factory()->create();
        $menu = $this->menu();
        $this->actingAs($user)->post(route('orders.store'), $this->payload($menu));
        $order = Order::firstOrFail();

        $response = $this->actingAs($user)->post(route('checkout.cancel', $order));

        $response->assertRedirect(route('checkout.show', $order));
        $response->assertSessionHas('success', 'Pesanan berhasil dibatalkan.');
        $this->assertSame('cancelled', $order->fresh()->status);
        $this->assertSame('dibatalkan', $order->fresh()->fulfillment_status);
    }

    public function test_paid_order_cannot_be_cancelled(): void
    {
        $user = User::factory()->create();
        $menu = $this->menu();
        $this->actingAs($user)->post(route('orders.store'), $this->payload($menu));
        $order = Order::firstOrFail();
        $order->update(['status' => 'paid']);

        $response = $this->actingAs($user)->post(route('checkout.cancel', $order));

        $response->assertRedirect(route('checkout.show', $order));
        $response->assertSessionHas('error');
        $this->assertSame('paid', $order->fresh()->status);
    }

    public function test_other_user_cannot_cancel_order(): void
    {
        $owner = User::factory()->create();
        $menu = $this->menu();
        $this->actingAs($owner)->post(route('orders.store'), $this->payload($menu));
        $order = Order::firstOrFail();

        $this->actingAs(User::factory()->create())
            ->post(route('checkout.cancel', $order))
            ->assertForbidden();
    }

    public function test_pemesanan_page_lists_menus_and_filters_recommended(): void
    {
        $this->menu(['nama_menu' => 'Menu Biasa']);
        $this->menu(['nama_menu' => 'Menu Pilihan', 'is_recommended' => true]);
        $user = User::factory()->create();

        $this->actingAs($user)->get('/pemesanan')
            ->assertOk()->assertSee('Menu Biasa')->assertSee('Menu Pilihan')->assertSee('Pesan Menu Ini');

        $this->actingAs($user)->get('/pemesanan?recommended=1')
            ->assertOk()->assertSee('Menu Pilihan')->assertDontSee('Menu Biasa');
    }

    public function test_catalog_page_connects_menu_buttons_to_order_modal(): void
    {
        $menu = $this->menu(['nama_menu' => 'Kue Pandan']);

        $this->get(route('catalog.index'))
            ->assertOk()
            ->assertSee('data-menu-id="'.$menu->id_menu.'"', false)
            ->assertSee('id="orderModal"', false)
            ->assertSee('action="'.route('orders.store').'"', false);
    }
}
