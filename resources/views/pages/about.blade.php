@extends('layouts.app')

@section('title', 'Tentang Kami - ' . config('app.name'))

@section('content')
<div class="bg-gradient-to-r from-green-600 to-green-800 text-white py-16">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="text-4xl font-bold mb-4">Tentang Kami</h1>
        <p class="text-xl text-green-100">Mengenal lebih dekat {{ config('app.company_name') }}</p>
    </div>
</div>

<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <!-- Company Profile -->
    <div class="bg-white rounded-lg shadow-lg p-8 mb-8">
        <h2 class="text-2xl font-bold text-gray-900 mb-4">Profil Perusahaan</h2>
        <div class="prose max-w-none">
            <p class="text-gray-700 leading-relaxed mb-4">
                <strong>{{ config('app.company_name') }}</strong> adalah platform broker pertanian yang berkomitmen untuk menghubungkan 
                petani dan pemasok hasil pertanian dengan pembeli potensial di seluruh Indonesia. Kami memahami tantangan 
                yang dihadapi petani dalam memasarkan hasil panen mereka, sekaligus kesulitan pembeli dalam menemukan 
                sumber komoditas pertanian yang berkualitas dan terpercaya.
            </p>
            <p class="text-gray-700 leading-relaxed mb-4">
                Melalui platform kami, kami memfasilitasi transaksi yang transparan, adil, dan menguntungkan bagi semua pihak. 
                Kami bekerja sama dengan jaringan petani, pemasok, pedagang besar, pengolah, restoran, dan distributor untuk 
                menciptakan ekosistem perdagangan pertanian yang efisien.
            </p>
        </div>
    </div>

    <!-- Vision & Mission -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow-lg p-6">
            <div class="text-4xl mb-4">🎯</div>
            <h3 class="text-xl font-bold text-gray-900 mb-3">Visi</h3>
            <p class="text-gray-700">
                Menjadi platform broker pertanian terpercaya yang menghubungkan seluruh pemangku kepentingan 
                dalam rantai pasok pertanian Indonesia.
            </p>
        </div>
        
        <div class="bg-white rounded-lg shadow-lg p-6">
            <div class="text-4xl mb-4">🚀</div>
            <h3 class="text-xl font-bold text-gray-900 mb-3">Misi</h3>
            <ul class="text-gray-700 space-y-2">
                <li>✓ Memfasilitasi transaksi yang adil dan transparan</li>
                <li>✓ Meningkatkan akses pasar bagi petani</li>
                <li>✓ Menyediakan komoditas berkualitas bagi pembeli</li>
                <li>✓ Mendukung pertumbuhan sektor pertanian Indonesia</li>
            </ul>
        </div>
    </div>

    <!-- Our Values -->
    <div class="bg-white rounded-lg shadow-lg p-8 mb-8">
        <h2 class="text-2xl font-bold text-gray-900 mb-6 text-center">Nilai-Nilai Kami</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="text-center">
                <div class="text-4xl mb-3">🤝</div>
                <h4 class="font-bold text-gray-900 mb-2">Integritas</h4>
                <p class="text-gray-600 text-sm">Kami berkomitmen pada kejujuran dan transparansi dalam setiap transaksi</p>
            </div>
            
            <div class="text-center">
                <div class="text-4xl mb-3">⭐</div>
                <h4 class="font-bold text-gray-900 mb-2">Kualitas</h4>
                <p class="text-gray-600 text-sm">Kami hanya menyediakan komoditas dengan standar kualitas terbaik</p>
            </div>
            
            <div class="text-center">
                <div class="text-4xl mb-3">💼</div>
                <h4 class="font-bold text-gray-900 mb-2">Profesional</h4>
                <p class="text-gray-600 text-sm">Layanan cepat, responsif, dan profesional untuk kepuasan klien</p>
            </div>
        </div>
    </div>

    <!-- Why Choose Us -->
    <div class="bg-gradient-to-r from-green-50 to-green-100 rounded-lg p-8 mb-8">
        <h2 class="text-2xl font-bold text-gray-900 mb-6 text-center">Mengapa Memilih Kami?</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="flex items-start gap-3">
                <span class="text-green-600 text-xl">✓</span>
                <div>
                    <h4 class="font-semibold text-gray-900">Jaringan Luas</h4>
                    <p class="text-gray-700 text-sm">Terhubung dengan ribuan petani dan pembeli di seluruh Indonesia</p>
                </div>
            </div>
            <div class="flex items-start gap-3">
                <span class="text-green-600 text-xl">✓</span>
                <div>
                    <h4 class="font-semibold text-gray-900">Proses Mudah</h4>
                    <p class="text-gray-700 text-sm">Platform yang user-friendly dengan proses transaksi yang sederhana</p>
                </div>
            </div>
            <div class="flex items-start gap-3">
                <span class="text-green-600 text-xl">✓</span>
                <div>
                    <h4 class="font-semibold text-gray-900">Harga Kompetitif</h4>
                    <p class="text-gray-700 text-sm">Dapatkan harga terbaik dengan kualitas terjamin</p>
                </div>
            </div>
            <div class="flex items-start gap-3">
                <span class="text-green-600 text-xl">✓</span>
                <div>
                    <h4 class="font-semibold text-gray-900">Support 24/7</h4>
                    <p class="text-gray-700 text-sm">Tim kami siap membantu Anda kapan saja</p>
                </div>
            </div>
        </div>
    </div>

    <!-- CTA -->
    <div class="text-center bg-white rounded-lg shadow-lg p-8">
        <h3 class="text-2xl font-bold text-gray-900 mb-4">Tertarik Bekerja Sama?</h3>
        <p class="text-gray-600 mb-6">Mari bergabung bersama kami dan raih peluang bisnis pertanian yang menguntungkan</p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="{{ route('quotes.create') }}" 
               class="bg-green-600 text-white px-8 py-3 rounded-lg font-semibold hover:bg-green-700 transition">
                Minta Penawaran
            </a>
            <a href="{{ route('contact') }}" 
               class="bg-gray-200 text-gray-700 px-8 py-3 rounded-lg font-semibold hover:bg-gray-300 transition">
                Hubungi Kami
            </a>
        </div>
    </div>
</div>
@endsection
