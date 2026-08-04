<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        \App\Models\User::firstOrCreate(
            ['email' => 'admin@kopisembilan.com'],
            [
                'name' => 'Admin Toko Kopi 9',
                'password' => bcrypt('password123'),
                'role' => 'admin',
            ]
        );

        \App\Models\User::firstOrCreate(
            ['email' => 'budi@gmail.com'],
            [
                'name' => 'Budi Customer',
                'password' => bcrypt('password123'),
                'role' => 'customer',
            ]
        );

        // Panggil seeder custom kita untuk Toko Kopi Sembilan
        $this->call([
            SettingSeeder::class,
            CategorySeeder::class,
            ProductSeeder::class,
            CouponSeeder::class,
            CourierSeeder::class,
        ]);
    }
}
