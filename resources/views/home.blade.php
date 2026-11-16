@extends('layouts.app')

@section('title', 'Beranda - ' . config('app.name'))

@section('content')
<!-- Hero Section -->
<div class="bg-gradient-to-r from-green-600 to-green-800 text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
        <div class="text-center">
            <h1 class="text-4xl md:text-5xl font-bold mb-4">
                Solusi Broker Pertanian Terpercaya
            </h1>
            <p class="text-xl md:text-2xl mb-8 text-green-100">
                Menghubungkan petani dengan pembeli untuk transaksi yang mudah, aman, dan menguntungkan
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="{{ route('commodities.index') }}" 
                   class="bg-white text-green-600 px-8 py-3 rounded-lg font-semibold hover:bg-green-50 transition">
                    Lihat Komoditas
                </a>
                <a href="{{ route('quotes.create') }}" 
                   class="bg-green-500 text-white px-8 py-3 rounded-lg font-semibold hover:bg-green-400 transition">
                    Minta Penawaran
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Featured Commodities -->
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <div class="text-center mb-12">
        <h2 class="text-3xl font-bold text-gray-900 mb-4">Komoditas Unggulan</h2>
        <p class="text-gray-600">Produk pilihan dengan kualitas terbaik</p>
    </div>
    
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        @forelse($featuredCommodities as $commodity)
        <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition">
            <div class="h-48 bg-gradient-to-br from-green-400 to-green-600 flex items-center justify-center">
                <span class="text-white text-6xl">🌾</span>
            </div>
            <div class="p-4">
                <span class="text-xs text-gray-500">{{ $commodity->category->name }}</span>
                <h3 class="font-bold text-lg mb-2">{{ $commodity->name }}</h3>
                <p class="text-gray-600 text-sm mb-3 line-clamp-2">{{ Str::limit($commodity->description, 80) }}</p>
                <div class="flex justify-between items-center">
                    <span class="text-green-600 font-bold">{{ $commodity->formatted_price }}</span>
                    <a href="{{ route('commodities.show', $commodity->slug) }}" 
                       class="text-green-600 hover:text-green-700 font-medium">
                        Detail →
                    </a>
                </div>
            </div>
        </div>
        @empty
        <div class="col-span-full text-center py-8 text-gray-500">
            Belum ada komoditas unggulan
        </div>
        @endforelse
    </div>
    
    <div class="text-center mt-8">
        <a href="{{ route('commodities.index') }}" 
           class="inline-block bg-green-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-green-700 transition">
            Lihat Semua Komoditas
        </a>
    </div>
</div>

<!-- Why Choose Us -->
<div class="bg-gray-100 py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-gray-900 mb-4">Mengapa Memilih Kami?</h2>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="bg-white p-6 rounded-lg shadow-md text-center">
                <div class="text-5xl mb-4">🤝</div>
                <h3 class="text-xl font-bold mb-2">Terpercaya</h3>
                <p class="text-gray-600">Kami memfasilitasi transaksi yang aman dan transparan untuk semua pihak</p>
            </div>
            
            <div class="bg-white p-6 rounded-lg shadow-md text-center">
                <div class="text-5xl mb-4">🌾</div>
                <h3 class="text-xl font-bold mb-2">Kualitas Terjamin</h3>
                <p class="text-gray-600">Produk pertanian berkualitas tinggi dari petani terpilih</p>
            </div>
            
            <div class="bg-white p-6 rounded-lg shadow-md text-center">
                <div class="text-5xl mb-4">🚚</div>
                <h3 class="text-xl font-bold mb-2">Mudah & Cepat</h3>
                <p class="text-gray-600">Proses pemesanan yang sederhana dengan respons cepat</p>
            </div>
        </div>
    </div>
</div>

<!-- CTA Section -->
<div class="bg-green-600 text-white py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-3xl font-bold mb-4">Siap Bertransaksi?</h2>
        <p class="text-xl mb-8 text-green-100">Hubungi kami untuk mendapatkan penawaran terbaik</p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="{{ route('quotes.create') }}" 
               class="bg-white text-green-600 px-8 py-3 rounded-lg font-semibold hover:bg-green-50 transition">
                Minta Penawaran Sekarang
            </a>
            <a href="{{ route('supply-offers.index') }}" 
               class="bg-green-500 text-white px-8 py-3 rounded-lg font-semibold hover:bg-green-400 transition border-2 border-white">
                Lihat Peluang Pasokan
            </a>
            <a href="{{ route('contact') }}" 
               class="bg-green-500 text-white px-8 py-3 rounded-lg font-semibold hover:bg-green-400 transition border-2 border-white">
                Hubungi Kami
            </a>
        </div>
    </div>
</div>
@endsection
