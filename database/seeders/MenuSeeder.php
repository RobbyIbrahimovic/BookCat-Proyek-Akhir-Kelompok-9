<?php

namespace Database\Seeders;

use App\Models\Menu;
use Illuminate\Database\Seeder;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['Kopi Susu Gula Aren', 'Espresso, susu, gula aren', 22000],
            ['Teh Tarik Hangat', 'Teh hitam, susu kental', 18000],
            ['Roti Bakar Cokelat', 'Roti tebal, cokelat leleh', 20000],
            ['Mie Goreng Spesial', 'Telur, sayuran, ayam suwir', 28000],
        ];

        foreach ($items as [$name, $description, $price]) {
            Menu::firstOrCreate(['name' => $name], compact('description', 'price'));
        }
    }
}
