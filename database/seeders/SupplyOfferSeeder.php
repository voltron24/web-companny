<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SupplyOfferSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $offers = [
            [
                'supplier_id' => 1,
                'commodity_id' => 1, // Beras Premium IR64
                'commodity_name' => 'Beras Premium IR64',
                'quantity' => 5000,
                'unit' => 'kg',
                'area' => 'Cianjur, Jawa Barat',
                'quality_grade' => 'Premium',
                'harvest_date' => now()->subDays(7),
                'available_from' => now(),
                'available_until' => now()->addDays(30),
                'description' => '[DATA DEMO] Beras premium hasil panen terbaru, kualitas terjaga dengan baik.',
                'internal_notes' => 'Supplier terverifikasi, sudah bekerja sama 2 tahun.',
                'status' => 'approved',
                'is_public' => true,
            ],
            [
                'supplier_id' => 2,
                'commodity_id' => 5, // Cabai Merah Keriting
                'commodity_name' => 'Cabai Merah Keriting Super',
                'quantity' => 500,
                'unit' => 'kg',
                'area' => 'Karawang, Jawa Barat',
                'quality_grade' => 'Super',
                'harvest_date' => now()->subDays(2),
                'available_from' => now(),
                'available_until' => now()->addDays(10),
                'description' => '[DATA DEMO] Cabai segar hasil panen minggu ini, warna merah cerah.',
                'internal_notes' => 'Kualitas bagus, sudah diperiksa.',
                'status' => 'approved',
                'is_public' => true,
            ],
            [
                'supplier_id' => 3,
                'commodity_id' => 3, // Jagung
                'commodity_name' => 'Jagung Pipilan Kering',
                'quantity' => 10,
                'unit' => 'ton',
                'area' => 'Kediri, Jawa Timur',
                'quality_grade' => 'Grade A',
                'harvest_date' => now()->subDays(14),
                'available_from' => now(),
                'available_until' => now()->addDays(60),
                'description' => '[DATA DEMO] Jagung pipilan kering siap untuk pakan ternak atau industri.',
                'internal_notes' => 'Stock besar, bisa nego untuk volume tinggi.',
                'status' => 'approved',
                'is_public' => true,
            ],
            [
                'supplier_id' => 1,
                'commodity_id' => null,
                'commodity_name' => 'Singkong Gajah',
                'quantity' => 2000,
                'unit' => 'kg',
                'area' => 'Cianjur, Jawa Barat',
                'quality_grade' => null,
                'harvest_date' => now()->addDays(10),
                'available_from' => now()->addDays(12),
                'available_until' => now()->addDays(25),
                'description' => '[DATA DEMO] Singkong gajah siap panen dalam 10 hari.',
                'internal_notes' => 'Belum panen, konfirmasi tanggal.',
                'status' => 'pending',
                'is_public' => false,
            ],
        ];

        foreach ($offers as $offer) {
            \App\Models\SupplyOffer::create($offer);
        }
    }
}
