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

    private function payload(Menu $menu, array $override = []): array
    {
        return array_merge([
            'menu_id' => $menu->id_menu,
            'quantity' => 3,
            'phone' => '081234567890',
            'address' => 'Jl. Kalimantan No. 37, Jember',
            'order_date' => now()->addDay()->toDateString(),
            'time_slot' => config('booking.slots')[0],
        ], $override);
    }

    public function test_place_order_calculates_total_on_server(): void
    {
        $user = User::factory()->create();
        $menu = Menu::create(['nama_menu' => 'Kopi', 'harga' => 20000]);

        $response = $this->actingAs($user)->post('/orders', $this->payload($menu, ['price' => 1]));

        $order = Order::firstOrFail();
        $response->assertRedirect(route('checkout.show', $order));
        $this->assertEquals(60000, $order->total_price);
        $this->assertSame('pending', $order->status);
        $this->assertDatabaseHas('order_details', ['order_id' => $order->id, 'menu_id' => $menu->id_menu, 'quantity' => 3]);
    }

    public function test_full_slot_is_rejected(): void
    {
        $user = User::factory()->create();
        $menu = Menu::create(['nama_menu' => 'Kopi', 'harga' => 20000]);
        config(['booking.slot_capacity' => 1]);

        $this->actingAs($user)->post('/orders', $this->payload($menu));
        $response = $this->actingAs($user)->post('/orders', $this->payload($menu));

        $response->assertSessionHasErrors('time_slot');
        $this->assertSame(1, Order::count());
    }

    public function test_past_date_is_rejected(): void
    {
        $user = User::factory()->create();
        $menu = Menu::create(['nama_menu' => 'Kopi', 'harga' => 20000]);

        $this->actingAs($user)
            ->post('/orders', $this->payload($menu, ['order_date' => now()->subDay()->toDateString()]))
            ->assertSessionHasErrors('order_date');
    }

    public function test_payment_simulation_marks_order_paid(): void
    {
        $user = User::factory()->create();
        $menu = Menu::create(['nama_menu' => 'Kopi', 'harga' => 20000]);
        $this->actingAs($user)->post('/orders', $this->payload($menu));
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
        $menu = Menu::create(['nama_menu' => 'Kopi', 'harga' => 20000]);
        $this->actingAs($user)->post('/orders', $this->payload($menu));
        $order = Order::firstOrFail();

        $this->actingAs($user)->post(route('checkout.pay', $order), [
            'payment_method' => 'gopay', 'wallet_phone' => '081234567890', 'pin' => '000000',
        ])->assertSessionHasErrors('pin');

        $this->assertSame('pending', $order->fresh()->status);
    }

    public function test_other_user_cannot_open_checkout(): void
    {
        $owner = User::factory()->create();
        $menu = Menu::create(['nama_menu' => 'Kopi', 'harga' => 20000]);
        $this->actingAs($owner)->post('/orders', $this->payload($menu));
        $order = Order::firstOrFail();

        $this->actingAs(User::factory()->create())->get(route('checkout.show', $order))->assertForbidden();
    }
}
