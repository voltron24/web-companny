@extends('layouts.app')

@section('title', $commodity->name . ' - ' . config('app.name'))

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Breadcrumb -->
    <nav class="mb-6 text-sm text-gray-600">
        <a href="{{ route('home') }}" class="hover:text-green-600">Beranda</a>
        <span class="mx-2">/</span>
        <a href="{{ route('commodities.index') }}" class="hover:text-green-600">Komoditas</a>
        <span class="mx-2">/</span>
        <a href="{{ route('commodities.index', ['category' => $commodity->category_id]) }}" class="hover:text-green-600">
            {{ $commodity->category->name }}
        </a>
        <span class="mx-2">/</span>
        <span class="text-gray-900">{{ $commodity->name }}</span>
    </nav>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Main Content -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-lg shadow-lg overflow-hidden">
                <!-- Image -->
                <div class="h-96 bg-gradient-to-br from-green-400 to-green-600 flex items-center justify-center">
                    <span class="text-white text-9xl">🌾</span>
                </div>
                
                <!-- Content -->
                <div class="p-6">
                    <div class="flex items-center gap-2 mb-4">
                        <span class="bg-green-100 text-green-800 px-3 py-1 rounded text-sm font-medium">
                            {{ $commodity->category->name }}
                        </span>
                        @if($commodity->quality_grade)
                        <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded text-sm font-medium">
                            {{ $commodity->quality_grade }}
                        </span>
                        @endif
                        @if($commodity->is_featured)
                        <span class="bg-yellow-100 text-yellow-800 px-3 py-1 rounded text-sm font-medium">
                            ⭐ Unggulan
                        </span>
                        @endif
                    </div>
                    
                    <h1 class="text-3xl font-bold text-gray-900 mb-4">{{ $commodity->name }}</h1>
                    
                    <div class="flex items-center gap-4 text-gray-600 mb-6">
                        @if($commodity->location)
                        <span>📍 {{ $commodity->location }}</span>
                        @endif
                        <span>👁️ {{ $commodity->view_count }} views</span>
                    </div>
                    
                    <div class="prose max-w-none mb-6">
                        <h3 class="text-lg font-semibold mb-2">Deskripsi Produk</h3>
                        <p class="text-gray-700 leading-relaxed">{{ $commodity->description }}</p>
                    </div>
                    
                    @if($commodity->min_order)
                    <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 mb-6">
                        <p class="text-yellow-800">
                            <strong>Minimum Order:</strong> {{ $commodity->min_order }} {{ $commodity->unit }}
                        </p>
                    </div>
                    @endif
                </div>
            </div>
        </div>
        
        <!-- Sidebar -->
        <div class="lg:col-span-1">
            <!-- Price Card -->
            <div class="bg-white rounded-lg shadow-lg p-6 mb-6 sticky top-20">
                <div class="text-center mb-6">
                    <p class="text-gray-600 mb-2">Harga Indikasi</p>
                    <p class="text-4xl font-bold text-green-600">{{ $commodity->formatted_price }}</p>
                    <p class="text-gray-500 mt-1">per {{ $commodity->unit }}</p>
                </div>
                
                <div class="space-y-3 mb-6 text-sm">
                    <div class="flex justify-between py-2 border-b">
                        <span class="text-gray-600">Kategori</span>
                        <span class="font-medium">{{ $commodity->category->name }}</span>
                    </div>
                    <div class="flex justify-between py-2 border-b">
                        <span class="text-gray-600">Satuan</span>
                        <span class="font-medium">{{ $commodity->unit }}</span>
                    </div>
                    @if($commodity->location)
                    <div class="flex justify-between py-2 border-b">
                        <span class="text-gray-600">Lokasi</span>
                        <span class="font-medium">{{ $commodity->location }}</span>
                    </div>
                    @endif
                    @if($commodity->quality_grade)
                    <div class="flex justify-between py-2 border-b">
                        <span class="text-gray-600">Kualitas</span>
                        <span class="font-medium">{{ $commodity->quality_grade }}</span>
                    </div>
                    @endif
                </div>
                
                <div class="space-y-3">
                    <a href="{{ route('quotes.create', ['commodity_id' => $commodity->id]) }}" 
                       class="block w-full bg-green-600 text-white text-center py-3 rounded-lg font-semibold hover:bg-green-700 transition">
                        Minta Penawaran
                    </a>
                    <a href="{{ route('contact') }}" 
                       class="block w-full bg-white border-2 border-green-600 text-green-600 text-center py-3 rounded-lg font-semibold hover:bg-green-50 transition">
                        Hubungi Kami
                    </a>
                </div>
                
                <div class="mt-6 pt-6 border-t text-sm text-gray-600">
                    <p class="flex items-start gap-2">
                        <span>ℹ️</span>
                        <span>Harga dapat berubah sewaktu-waktu. Hubungi kami untuk harga terkini dan ketersediaan stok.</span>
                    </p>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Related Commodities -->
    @if($relatedCommodities->count() > 0)
    <div class="mt-16">
        <h2 class="text-2xl font-bold text-gray-900 mb-6">Komoditas Terkait</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($relatedCommodities as $related)
            <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition">
                <div class="h-40 bg-gradient-to-br from-green-400 to-green-600 flex items-center justify-center">
                    <span class="text-white text-5xl">🌾</span>
                </div>
                <div class="p-4">
                    <span class="text-xs text-gray-500">{{ $related->category->name }}</span>
                    <h3 class="font-bold text-lg mb-2">{{ $related->name }}</h3>
                    <div class="flex justify-between items-center">
                        <span class="text-green-600 font-bold">{{ $related->formatted_price }}</span>
                        <a href="{{ route('commodities.show', $related->slug) }}" 
                           class="text-green-600 hover:text-green-700 font-medium">
                            Detail →
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif
</div>
@endsection
