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
                'name' => 'Beras Premium IR64 [DEMO]',
                'description' => '[DATA DEMO] Beras premium kualitas terbaik dengan butiran panjang dan pulen. Data ini hanya contoh untuk demonstrasi sistem.',
                'unit' => 'kg',
                'price' => 13500,
                'price_updated_at' => now(),
                'price_notes' => 'Harga indikatif per ' . now()->format('d/m/Y') . '. Dapat berubah tergantung volume, kualitas, dan kondisi pasar.',
                'location' => 'Karawang, Jawa Barat',
                'area' => 'Karawang',
                'quality_grade' => 'Premium',
                'min_order' => 100,
                'is_available' => true,
                'is_featured' => true,
            ],
            [
                'category_id' => 1,
                'name' => 'Beras Merah Organik [DEMO]',
                'description' => '[DATA DEMO] Beras merah organik tanpa pestisida, kaya serat dan nutrisi. Data contoh sistem.',
                'unit' => 'kg',
                'price' => 18000,
                'price_updated_at' => now(),
                'price_notes' => 'Harga indikatif, dapat berubah tergantung ketersediaan dan volume pembelian.',
                'location' => 'Cianjur, Jawa Barat',
                'area' => 'Cianjur',
                'quality_grade' => 'Organik',
                'min_order' => 50,
                'is_available' => true,
                'is_featured' => true,
            ],
            // Jagung
            [
                'category_id' => 2,
                'name' => 'Jagung Hibrida Pipilan Kering [DEMO]',
                'description' => '[DATA DEMO] Jagung pipilan kering untuk pakan ternak dan industri pangan. Data contoh.',
                'unit' => 'ton',
                'price' => 4500000,
                'price_updated_at' => now()->subDays(7),
                'price_notes' => 'Harga indikatif per ' . now()->subDays(7)->format('d/m/Y') . '. Hubungi untuk harga terkini.',
                'location' => 'Kediri, Jawa Timur',
                'area' => 'Kediri',
                'quality_grade' => 'Grade A',
                'min_order' => 5,
                'is_available' => true,
                'is_featured' => false,
            ],
            [
                'category_id' => 2,
                'name' => 'Jagung Manis Segar [DEMO]',
                'description' => '[DATA DEMO] Jagung manis segar siap konsumsi atau diolah. Data contoh sistem.',
                'unit' => 'kg',
                'price' => 8500,
                'price_updated_at' => now(),
                'price_notes' => 'Harga indikatif, dapat berubah sesuai kondisi panen.',
                'location' => 'Malang, Jawa Timur',
                'area' => 'Malang',
                'quality_grade' => 'Grade A',
                'min_order' => 200,
                'is_available' => true,
                'is_featured' => false,
            ],
            // Sayuran
            [
                'category_id' => 4,
                'name' => 'Cabai Merah Keriting [DEMO]',
                'description' => '[DATA DEMO] Cabai merah keriting segar dengan tingkat kepedasan sedang hingga tinggi. Data contoh.',
                'unit' => 'kg',
                'price' => 45000,
                'price_updated_at' => now(),
                'price_notes' => 'Harga indikatif per ' . now()->format('d/m/Y') . '. Harga cabai sangat fluktuatif, konfirmasi untuk harga aktual.',
                'location' => 'Garut, Jawa Barat',
                'area' => 'Garut',
                'quality_grade' => 'Super',
                'min_order' => 50,
                'is_available' => true,
                'is_featured' => true,
            ],
            [
                'category_id' => 4,
                'name' => 'Tomat Sayur [DEMO]',
                'description' => '[DATA DEMO] Tomat segar berkualitas untuk kebutuhan pasar dan industri. Data contoh sistem.',
                'unit' => 'kg',
                'price' => 12000,
                'price_updated_at' => now(),
                'price_notes' => 'Harga indikatif, dapat berubah tergantung musim dan ketersediaan.',
                'location' => 'Lembang, Jawa Barat',
                'area' => 'Lembang',
                'quality_grade' => 'Grade A',
                'min_order' => 100,
                'is_available' => true,
                'is_featured' => false,
            ],
            // Buah-buahan
            [
                'category_id' => 5,
                'name' => 'Pisang Cavendish [DEMO]',
                'description' => '[DATA DEMO] Pisang cavendish berkualitas ekspor, ukuran seragam. Data contoh sistem.',
                'unit' => 'kg',
                'price' => 15000,
                'price_updated_at' => now(),
                'price_notes' => 'Harga indikatif untuk volume besar. Harga retail dapat berbeda.',
                'location' => 'Lumajang, Jawa Timur',
                'area' => 'Lumajang',
                'quality_grade' => 'Export Quality',
                'min_order' => 500,
                'is_available' => true,
                'is_featured' => true,
            ],
            [
                'category_id' => 5,
                'name' => 'Mangga Gedong Gincu [DEMO]',
                'description' => '[DATA DEMO] Mangga gedong gincu manis dan harum khas Majalengka. Data contoh.',
                'unit' => 'kg',
                'price' => 25000,
                'price_updated_at' => now()->subDays(3),
                'price_notes' => 'Harga indikatif musiman. Ketersediaan tergantung musim panen.',
                'location' => 'Majalengka, Jawa Barat',
                'area' => 'Majalengka',
                'quality_grade' => 'Premium',
                'min_order' => 100,
                'is_available' => true,
                'is_featured' => false,
            ],
            // Kedelai
            [
                'category_id' => 3,
                'name' => 'Kedelai Kuning Import [DEMO]',
                'description' => '[DATA DEMO] Kedelai kuning import untuk industri tahu, tempe, dan kecap. Data contoh sistem.',
                'unit' => 'ton',
                'price' => 8500000,
                'price_updated_at' => now()->subDays(14),
                'price_notes' => 'Harga indikatif per ' . now()->subDays(14)->format('d/m/Y') . '. Hubungi untuk harga dan ketersediaan terkini.',
                'location' => 'Jakarta',
                'area' => 'Jakarta',
                'quality_grade' => 'Import',
                'min_order' => 10,
                'is_available' => true,
                'is_featured' => false,
            ],
            // Rempah
            [
                'category_id' => 7,
                'name' => 'Bawang Merah Brebes [DEMO]',
                'description' => '[DATA DEMO] Bawang merah varietas lokal Brebes, tahan lama dan berkualitas. Data contoh.',
                'unit' => 'kg',
                'price' => 35000,
                'price_updated_at' => now(),
                'price_notes' => 'Harga indikatif per ' . now()->format('d/m/Y') . '. Harga bawang sangat fluktuatif sesuai musim.',
                'location' => 'Brebes, Jawa Tengah',
                'area' => 'Brebes',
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
