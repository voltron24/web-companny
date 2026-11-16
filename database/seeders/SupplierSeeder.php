<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SupplierSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $suppliers = [
            [
                'name' => 'Kelompok Tani Maju Bersama',
                'contact_person' => 'Budi Santoso',
                'phone' => '081234567890',
                'email' => null,
                'address' => 'Desa Sukamaju, Kec. Cianjur',
                'area' => 'Cianjur, Jawa Barat',
                'notes' => '[DATA DEMO] Supplier contoh untuk demonstrasi sistem.',
                'is_verified' => true,
                'is_active' => true,
            ],
            [
                'name' => 'CV Makmur Pertanian',
                'contact_person' => 'Siti Aminah',
                'phone' => '082345678901',
                'email' => null,
                'address' => 'Jl. Pertanian No. 45, Karawang',
                'area' => 'Karawang, Jawa Barat',
                'notes' => '[DATA DEMO] Supplier contoh untuk demonstrasi sistem.',
                'is_verified' => true,
                'is_active' => true,
            ],
            [
                'name' => 'Koperasi Tani Sejahtera',
                'contact_person' => 'Ahmad Fauzi',
                'phone' => '083456789012',
                'email' => null,
                'address' => 'Desa Sidoarjo, Kec. Kediri',
                'area' => 'Kediri, Jawa Timur',
                'notes' => '[DATA DEMO] Supplier contoh untuk demonstrasi sistem.',
                'is_verified' => true,
                'is_active' => true,
            ],
        ];

        foreach ($suppliers as $supplier) {
            \App\Models\Supplier::create($supplier);
        }
    }
}
