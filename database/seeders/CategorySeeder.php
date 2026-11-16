<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Padi & Beras',
                'slug' => 'padi-beras',
                'description' => 'Berbagai jenis padi dan beras berkualitas',
                'is_active' => true,
            ],
            [
                'name' => 'Jagung',
                'slug' => 'jagung',
                'description' => 'Jagung hibrida dan lokal',
                'is_active' => true,
            ],
            [
                'name' => 'Kedelai',
                'slug' => 'kedelai',
                'description' => 'Kedelai untuk konsumsi dan industri',
                'is_active' => true,
            ],
            [
                'name' => 'Sayuran',
                'slug' => 'sayuran',
                'description' => 'Sayuran segar dari petani lokal',
                'is_active' => true,
            ],
            [
                'name' => 'Buah-buahan',
                'slug' => 'buah-buahan',
                'description' => 'Buah segar berkualitas premium',
                'is_active' => true,
            ],
            [
                'name' => 'Umbi-umbian',
                'slug' => 'umbi-umbian',
                'description' => 'Singkong, ubi, kentang, dan umbi lainnya',
                'is_active' => true,
            ],
            [
                'name' => 'Rempah & Bumbu',
                'slug' => 'rempah-bumbu',
                'description' => 'Rempah-rempah dan bumbu dapur',
                'is_active' => true,
            ],
            [
                'name' => 'Kacang-kacangan',
                'slug' => 'kacang-kacangan',
                'description' => 'Berbagai jenis kacang',
                'is_active' => true,
            ],
        ];

        foreach ($categories as $category) {
            \App\Models\Category::create($category);
        }
    }
}
