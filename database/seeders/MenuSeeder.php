<?php

namespace Database\Seeders;

use App\Models\Menu;
use Illuminate\Database\Seeder;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        $menus = [
            [
                'nama_menu' => 'Brownies Kukus',
                'deskripsi' => 'Brownies kukus rasa cokelat yang mmuach.',
                'harga' => 6000,
                'foto_menu' => null,
                'is_recommended' => true,
            ],
            [
                'nama_menu' => 'Kue Pastel',
                'deskripsi' => 'Kue pastel berisi sayuran, daging ayam, dan juga telur',
                'harga' => 8000,
                'foto_menu' => null,
                'is_recommended' => true,
            ],
            [
                'nama_menu' => 'Kue Bikang',
                'deskripsi' => 'Kue bikang dengan rasa manis dan beragam warna',
                'harga' => 5000,
                'foto_menu' => null,
                'is_recommended' => true,
            ],
            [
                'nama_menu' => 'Donat',
                'deskripsi' => 'Donat dengan berbagai topping.',
                'harga' => 7000,
                'foto_menu' => null,
                'is_recommended' => false,
            ],
            [
                'nama_menu' => 'Kue Tok',
                'deskripsi' => 'Kue tok dengan rasa manis dan warna menarik.',
                'harga' => 5000,
                'foto_menu' => null,
                'is_recommended' => false,
            ],
            [
                'nama_menu' => 'Lemper',
                'deskripsi' => 'Lemper yang mengenyangkan.',
                'harga' => 6000,
                'foto_menu' => null,
                'is_recommended' => false,
            ],
            [
                'nama_menu' => 'Kue Sus',
                'deskripsi' => 'Kue sus dengan isian krim manis.',
                'harga' => 6000,
                'foto_menu' => null,
                'is_recommended' => false,
            ],
            [
                'nama_menu' => 'Kue Lumpia',
                'deskripsi' => 'Kue lumpia isian sayur',
                'harga' => 5000,
                'foto_menu' => null,
                'is_recommended' => false,
            ],
        ];

        foreach ($menus as $menu) {
            $attributes = $menu;

            if ($attributes['foto_menu'] === null) {
                unset($attributes['foto_menu']);
            }

            Menu::updateOrCreate(
                ['nama_menu' => $menu['nama_menu']],
                $attributes
            );
        }
    }
}
