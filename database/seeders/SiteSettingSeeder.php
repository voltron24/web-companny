<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SiteSettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $settings = [
            // General
            ['key' => 'site_name', 'value' => 'TaniHub Broker', 'type' => 'text', 'group' => 'general', 'description' => 'Nama website'],
            ['key' => 'site_tagline', 'value' => 'Menghubungkan Petani dengan Pembeli', 'type' => 'text', 'group' => 'general', 'description' => 'Tagline website'],
            ['key' => 'site_description', 'value' => 'Platform broker pertanian terpercaya yang menghubungkan petani dan pemasok hasil pertanian dengan pembeli seperti pedagang besar, pengolah, restoran, dan distributor di seluruh Indonesia.', 'type' => 'textarea', 'group' => 'general', 'description' => 'Deskripsi website'],
            
            // Contact
            ['key' => 'company_name', 'value' => 'TaniHub Broker', 'type' => 'text', 'group' => 'contact', 'description' => 'Nama perusahaan'],
            ['key' => 'company_phone', 'value' => '+62-21-1234-5678', 'type' => 'text', 'group' => 'contact', 'description' => 'Nomor telepon'],
            ['key' => 'company_whatsapp', 'value' => '+6281234567890', 'type' => 'text', 'group' => 'contact', 'description' => 'Nomor WhatsApp'],
            ['key' => 'company_email', 'value' => 'info@tanihubbroker.com', 'type' => 'text', 'group' => 'contact', 'description' => 'Email perusahaan'],
            ['key' => 'company_address', 'value' => 'Jl. Pertanian No. 123, Jakarta Selatan, DKI Jakarta 12345', 'type' => 'textarea', 'group' => 'contact', 'description' => 'Alamat lengkap'],
            
            // Social Media
            ['key' => 'facebook_url', 'value' => '', 'type' => 'text', 'group' => 'social', 'description' => 'URL Facebook'],
            ['key' => 'instagram_url', 'value' => '', 'type' => 'text', 'group' => 'social', 'description' => 'URL Instagram'],
            ['key' => 'twitter_url', 'value' => '', 'type' => 'text', 'group' => 'social', 'description' => 'URL Twitter/X'],
            ['key' => 'linkedin_url', 'value' => '', 'type' => 'text', 'group' => 'social', 'description' => 'URL LinkedIn'],
            
            // Homepage
            ['key' => 'hero_title', 'value' => 'Solusi Broker Pertanian Terpercaya', 'type' => 'text', 'group' => 'homepage', 'description' => 'Judul hero section'],
            ['key' => 'hero_subtitle', 'value' => 'Kami menghubungkan petani dengan pembeli untuk transaksi hasil pertanian yang mudah, aman, dan menguntungkan', 'type' => 'textarea', 'group' => 'homepage', 'description' => 'Subjudul hero section'],
            
            // About
            ['key' => 'about_title', 'value' => 'Tentang Kami', 'type' => 'text', 'group' => 'about', 'description' => 'Judul halaman tentang'],
            ['key' => 'about_content', 'value' => 'TaniHub Broker adalah platform broker pertanian yang berfokus pada menghubungkan petani dan pemasok hasil pertanian dengan pembeli potensial. Kami berkomitmen untuk memfasilitasi transaksi yang adil, transparan, dan menguntungkan bagi semua pihak.', 'type' => 'textarea', 'group' => 'about', 'description' => 'Konten tentang perusahaan'],
        ];

        foreach ($settings as $setting) {
            \App\Models\SiteSetting::create($setting);
        }
    }
}
