<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CommoditySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $commodities = [
            // Padi & Beras
            [
                'category_id' => 1,
                'name' => 'Beras Premium IR64',
                'description' => 'Beras premium kualitas terbaik dengan butiran panjang dan pulen. Cocok untuk konsumsi rumah tangga maupun restoran.',
                'unit' => 'kg',
                'price' => 13500,
                'location' => 'Karawang, Jawa Barat',
                'quality_grade' => 'Premium',
                'min_order' => 100,
                'is_available' => true,
                'is_featured' => true,
            ],
            [
                'category_id' => 1,
                'name' => 'Beras Merah Organik',
                'description' => 'Beras merah organik tanpa pestisida, kaya serat dan nutrisi.',
                'unit' => 'kg',
                'price' => 18000,
                'location' => 'Cianjur, Jawa Barat',
                'quality_grade' => 'Organik',
                'min_order' => 50,
                'is_available' => true,
                'is_featured' => true,
            ],
            // Jagung
            [
                'category_id' => 2,
                'name' => 'Jagung Hibrida Pipilan Kering',
                'description' => 'Jagung pipilan kering untuk pakan ternak dan industri pangan.',
                'unit' => 'ton',
                'price' => 4500000,
                'location' => 'Kediri, Jawa Timur',
                'quality_grade' => 'Grade A',
                'min_order' => 5,
                'is_available' => true,
                'is_featured' => false,
            ],
            [
                'category_id' => 2,
                'name' => 'Jagung Manis Segar',
                'description' => 'Jagung manis segar siap konsumsi atau diolah.',
                'unit' => 'kg',
                'price' => 8500,
                'location' => 'Malang, Jawa Timur',
                'quality_grade' => 'Grade A',
                'min_order' => 200,
                'is_available' => true,
                'is_featured' => false,
            ],
            // Sayuran
            [
                'category_id' => 4,
                'name' => 'Cabai Merah Keriting',
                'description' => 'Cabai merah keriting segar dengan tingkat kepedasan sedang hingga tinggi.',
                'unit' => 'kg',
                'price' => 45000,
                'location' => 'Garut, Jawa Barat',
                'quality_grade' => 'Super',
                'min_order' => 50,
                'is_available' => true,
                'is_featured' => true,
            ],
            [
                'category_id' => 4,
                'name' => 'Tomat Sayur',
                'description' => 'Tomat segar berkualitas untuk kebutuhan pasar dan industri.',
                'unit' => 'kg',
                'price' => 12000,
                'location' => 'Lembang, Jawa Barat',
                'quality_grade' => 'Grade A',
                'min_order' => 100,
                'is_available' => true,
                'is_featured' => false,
            ],
            // Buah-buahan
            [
                'category_id' => 5,
                'name' => 'Pisang Cavendish',
                'description' => 'Pisang cavendish berkualitas ekspor, ukuran seragam.',
                'unit' => 'kg',
                'price' => 15000,
                'location' => 'Lumajang, Jawa Timur',
                'quality_grade' => 'Export Quality',
                'min_order' => 500,
                'is_available' => true,
                'is_featured' => true,
            ],
            [
                'category_id' => 5,
                'name' => 'Mangga Gedong Gincu',
                'description' => 'Mangga gedong gincu manis dan harum khas Majalengka.',
                'unit' => 'kg',
                'price' => 25000,
                'location' => 'Majalengka, Jawa Barat',
                'quality_grade' => 'Premium',
                'min_order' => 100,
                'is_available' => true,
                'is_featured' => false,
            ],
            // Kedelai
            [
                'category_id' => 3,
                'name' => 'Kedelai Kuning Import',
                'description' => 'Kedelai kuning import untuk industri tahu, tempe, dan kecap.',
                'unit' => 'ton',
                'price' => 8500000,
                'location' => 'Jakarta',
                'quality_grade' => 'Import',
                'min_order' => 10,
                'is_available' => true,
                'is_featured' => false,
            ],
            // Rempah
            [
                'category_id' => 7,
                'name' => 'Bawang Merah Brebes',
                'description' => 'Bawang merah varietas lokal Brebes, tahan lama dan berkualitas.',
                'unit' => 'kg',
                'price' => 35000,
                'location' => 'Brebes, Jawa Tengah',
                'quality_grade' => 'Super',
                'min_order' => 100,
                'is_available' => true,
                'is_featured' => true,
            ],
        ];

        foreach ($commodities as $commodity) {
            \App\Models\Commodity::create($commodity);
        }
    }
}
