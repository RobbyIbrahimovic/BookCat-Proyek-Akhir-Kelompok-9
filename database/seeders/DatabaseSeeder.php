<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        if (app()->isLocal()) {
            User::updateOrCreate(
                ['email' => 'customer@bookcat.test'],
                ['name' => 'Customer Demo', 'password' => 'password', 'role' => 'customer']
            );

            User::updateOrCreate(
                ['email' => 'admin@bookcat.test'],
                ['name' => 'Admin Demo', 'password' => 'password', 'role' => 'admin']
            );
        }

        $this->call(MenuSeeder::class);

        if (app()->isLocal()) {
            $this->call(DemoOrderSeeder::class);
        }
    }
}
