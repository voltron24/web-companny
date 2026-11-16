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
        // Seed kategori dan komoditas terlebih dahulu
        $this->call([
            CategorySeeder::class,
            CommoditySeeder::class,
            SiteSettingSeeder::class,
            SupplierSeeder::class,
            SupplyOfferSeeder::class,
        ]);

        // Buat user admin default HANYA untuk development/local
        if (app()->environment('local')) {
            User::factory()->create([
                'name' => 'Admin Demo',
                'email' => 'admin@demo.local',
                'password' => bcrypt('password'), // Password demo - JANGAN untuk production!
            ]);
            
            echo "\n⚠️  Admin demo dibuat: admin@demo.local / password\n";
            echo "⚠️  WAJIB diganti untuk production! Gunakan: php artisan admin:create\n\n";
        }
    }
}
