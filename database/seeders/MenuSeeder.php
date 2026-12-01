<?php

namespace Database\Seeders;

use App\Models\Menu;
use Illuminate\Database\Seeder;

/** Opsional: php artisan db:seed --class=MenuSeeder  (hanya mengisi jika tabel menus kosong) */
class MenuSeeder extends Seeder
{
    public function run(): void
    {
        if (Menu::count() > 0) {
            return;
        }

        foreach ([
            ['Kopi Susu Gula Aren', 'Espresso, susu, gula aren', 22000, true],
            ['Teh Tarik Hangat', 'Teh hitam, susu kental', 18000, false],
            ['Roti Bakar Cokelat', 'Roti tebal, cokelat leleh', 20000, true],
            ['Mie Goreng Spesial', 'Telur, sayuran, ayam suwir', 28000, false],
        ] as [$nama, $deskripsi, $harga, $rec]) {
            Menu::create(['nama_menu' => $nama, 'deskripsi' => $deskripsi, 'harga' => $harga, 'is_recommended' => $rec]);
        }
    }
}
