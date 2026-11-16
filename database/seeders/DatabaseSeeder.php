<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Seed kategori terlebih dahulu
        $this->call([
            CategorySeeder::class,
            CommoditySeeder::class,
            SiteSettingSeeder::class,
        ]);

        // Buat user admin default
        User::factory()->create([
            'name' => 'Admin',
            'email' => 'admin@tanihubbroker.com',
            'password' => bcrypt('password'), // Ganti password ini!
        ]);
    }
}
