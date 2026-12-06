<?php

namespace Database\Seeders;

use App\Models\Menu;
use App\Models\Order;
use App\Models\User;
use Illuminate\Database\Seeder;

class DemoOrderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        if (! app()->isLocal()) {
            return;
        }

        $customer = User::where('email', 'customer@bookcat.test')->firstOrFail();

        $this->seedOrder($customer, 'BC-Demo-01', [
            'pickup_date' => now()->addDay()->toDateString(),
            'time_slot' => config('booking.slots')[0],
            'status' => 'pending',
            'fulfillment_status' => 'pending',
            'payment_method' => null,
            'payment_reference' => null,
            'paid_at' => null,
        ], [
            ['menu' => 'Brownies Kukus', 'quantity' => 2],
        ]);

        $this->seedOrder($customer, 'BC-Demo-02', [
            'pickup_date' => now()->addDay()->toDateString(),
            'time_slot' => config('booking.slots')[1],
            'status' => 'paid',
            'fulfillment_status' => 'diproses',
            'payment_method' => 'dana',
            'payment_reference' => 'DEMO-DANA-002',
            'paid_at' => now(),
        ], [
            ['menu' => 'Kue Pastel', 'quantity' => 3],
        ]);

        $this->seedOrder($customer, 'BC-Demo-03', [
            'pickup_date' => now()->subDay()->toDateString(),
            'time_slot' => config('booking.slots')[2],
            'status' => 'paid',
            'fulfillment_status' => 'selesai',
            'payment_method' => 'gopay',
            'payment_reference' => 'DEMO-GOPAY-003',
            'paid_at' => now(),
        ], [
            ['menu' => 'Donat', 'quantity' => 2],
        ]);

        $this->seedOrder($customer, 'BC-Demo-04', [
            'pickup_date' => now()->addDays(2)->toDateString(),
            'time_slot' => config('booking.slots')[3],
            'status' => 'pending',
            'fulfillment_status' => 'dibatalkan',
            'payment_method' => null,
            'payment_reference' => null,
            'paid_at' => null,
        ], [
            ['menu' => 'Kue Bikang', 'quantity' => 1],
        ]);
    }

    private function seedOrder(User $customer, string $orderCode, array $attributes, array $items): void
    {
        $menus = [];
        $totalPrice = 0;

        foreach ($items as $item) {
            $menu = Menu::where('nama_menu', $item['menu'])->firstOrFail();
            $quantity = $item['quantity'];
            $totalPrice += $menu->harga * $quantity;
            $menus[] = [$menu, $quantity];
        }

        $order = Order::updateOrCreate(
            ['order_code' => $orderCode],
            array_merge($attributes, [
                'user_id' => $customer->id,
                'phone' => '081234567890',
                'address' => 'Jl. Demo BookCat No. 9, Jember',
                'total_price' => $totalPrice,
            ])
        );

        foreach ($menus as [$menu, $quantity]) {
            $order->details()->updateOrCreate(
                ['menu_id' => $menu->id_menu],
                [
                    'quantity' => $quantity,
                    'price' => $menu->harga,
                    'subtotal' => $menu->harga * $quantity,
                ]
            );
        }
    }
}
