<?php

namespace Tests\Feature;

use App\Models\Menu;
use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminOrderManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_routes_require_an_authenticated_admin(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect('/login');

        $customer = User::factory()->create();

        $this->actingAs($customer)->get(route('admin.dashboard'))->assertForbidden();
    }

    public function test_admin_can_update_fulfillment_status_without_changing_payment_status(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $order = $this->createOrder($admin, ['status' => 'paid']);

        $response = $this->actingAs($admin)
            ->from(route('admin.dashboard'))
            ->patch(route('admin.orders.updateStatus', $order), ['fulfillment_status' => 'diproses']);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'fulfillment_status' => 'diproses',
            'status' => 'paid',
        ]);
    }

    public function test_invalid_fulfillment_status_is_rejected_without_changing_order(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $order = $this->createOrder($admin);

        $this->actingAs($admin)
            ->from(route('admin.dashboard'))
            ->patch(route('admin.orders.updateStatus', $order), ['fulfillment_status' => 'unknown'])
            ->assertSessionHasErrors('fulfillment_status');

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'fulfillment_status' => 'pending',
        ]);
    }

    public function test_admin_dashboard_shows_orders_and_menu_items(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $order = $this->createOrder($admin);

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee($order->order_code)
            ->assertSee('Pesanan Aktif')
            ->assertSee('Menu Uji');
    }

    public function test_admin_can_search_orders_by_code_and_customer_details(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $customer = User::factory()->create([
            'name' => 'Rina Searchable',
            'email' => 'rina-searchable@example.test',
        ]);
        $matchingOrder = $this->createOrder($customer, [
            'order_code' => 'BC-SEARCH-123',
            'phone' => '081211122233',
            'address' => 'Jl. Melati TestSearch No. 9',
        ]);
        $otherOrder = $this->createOrder(User::factory()->create([
            'name' => 'Customer Lain',
            'email' => 'lain@example.test',
        ]), [
            'order_code' => 'BC-OTHER-456',
            'phone' => '089999999999',
            'address' => 'Jl. Mawar No. 1',
        ]);

        foreach ([
            'BC-SEARCH-123',
            'Rina Searchable',
            '081211122233',
            'Jl. Melati TestSearch',
            'rina-searchable@example.test',
        ] as $term) {
            $this->actingAs($admin)
                ->get(route('admin.dashboard', ['order_search' => $term]))
                ->assertOk()
                ->assertSee($matchingOrder->order_code)
                ->assertDontSee($otherOrder->order_code);
        }
    }

    public function test_sales_report_filters_by_payment_status_and_method(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $paidOrder = $this->createOrder($admin, [
            'order_code' => 'BC-PAID-001',
            'status' => 'paid',
            'payment_method' => 'dana',
            'total_price' => 30000,
        ], 2);
        $pendingOrder = $this->createOrder($admin, [
            'order_code' => 'BC-PENDING-001',
            'status' => 'pending',
            'payment_method' => 'gopay',
            'total_price' => 20000,
        ]);

        $response = $this->actingAs($admin)->get(route('admin.report', [
            'start_date' => now()->startOfMonth()->toDateString(),
            'end_date' => now()->toDateString(),
            'status_pembayaran' => 'paid',
            'metode_pembayaran' => 'dana',
        ]));

        $response->assertOk()
            ->assertSee($paidOrder->order_code)
            ->assertDontSee($pendingOrder->order_code)
            ->assertViewHas('totalTransaksi', 1)
            ->assertViewHas('totalOmzetPaid', 30000)
            ->assertViewHas('totalPorsiTerjual', 2);
    }

    public function test_sales_report_rejects_an_end_date_before_the_start_date(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->get(route('admin.report', [
                'start_date' => now()->addDay()->toDateString(),
                'end_date' => now()->toDateString(),
            ]))
            ->assertSessionHasErrors('end_date');
    }

    private function createOrder(User $user, array $overrides = [], int $quantity = 1): Order
    {
        $menu = Menu::create([
            'nama_menu' => 'Menu Uji',
            'harga' => 10000,
        ]);

        $order = Order::create(array_merge([
            'user_id' => $user->id,
            'order_code' => Order::generateCode(),
            'phone' => '081234567890',
            'address' => 'Jl. Kalimantan No. 37, Jember',
            'delivery_date' => now()->addDay()->toDateString(),
            'time_slot' => config('booking.slots')[0],
            'total_price' => 10000 * $quantity,
            'status' => 'pending',
            'payment_method' => null,
        ], $overrides));

        $order->details()->create([
            'menu_id' => $menu->id_menu,
            'quantity' => $quantity,
            'price' => $menu->harga,
            'subtotal' => $menu->harga * $quantity,
        ]);

        return $order;
    }
}
