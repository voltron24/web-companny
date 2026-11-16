@extends('layouts.app')

@section('title', 'Komoditas - ' . config('app.name'))

@section('content')
<div class="bg-white py-8 border-b">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-3xl font-bold text-gray-900 mb-2">Komoditas Pertanian</h1>
        <p class="text-gray-600">Temukan berbagai komoditas pertanian berkualitas</p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="flex flex-col lg:flex-row gap-8">
        <!-- Sidebar Filter -->
        <div class="lg:w-64 flex-shrink-0">
            <div class="bg-white rounded-lg shadow p-6 sticky top-20">
                <h3 class="font-bold text-lg mb-4">Filter</h3>
                
                <form action="{{ route('commodities.index') }}" method="GET">
                    <!-- Search -->
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Pencarian</label>
                        <input type="text" name="search" value="{{ request('search') }}" 
                               placeholder="Cari komoditas..."
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500">
                    </div>
                    
                    <!-- Category Filter -->
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Kategori</label>
                        <select name="category" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500">
                            <option value="">Semua Kategori</option>
                            @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                    
                    <!-- Location Filter -->
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Lokasi</label>
                        <input type="text" name="location" value="{{ request('location') }}" 
                               placeholder="Cari lokasi..."
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500">
                    </div>
                    
                    <!-- Sort -->
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Urutkan</label>
                        <select name="sort" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500">
                            <option value="latest" {{ request('sort') == 'latest' ? 'selected' : '' }}>Terbaru</option>
                            <option value="name" {{ request('sort') == 'name' ? 'selected' : '' }}>Nama (A-Z)</option>
                            <option value="price_low" {{ request('sort') == 'price_low' ? 'selected' : '' }}>Harga Terendah</option>
                            <option value="price_high" {{ request('sort') == 'price_high' ? 'selected' : '' }}>Harga Tertinggi</option>
                        </select>
                    </div>
                    
                    <button type="submit" class="w-full bg-green-600 text-white py-2 rounded-lg hover:bg-green-700 transition">
                        Terapkan Filter
                    </button>
                    
                    @if(request()->hasAny(['search', 'category', 'location', 'sort']))
                    <a href="{{ route('commodities.index') }}" class="block text-center w-full text-gray-600 py-2 mt-2 hover:text-gray-800">
                        Reset Filter
                    </a>
                    @endif
                </form>
            </div>
        </div>
        
        <!-- Commodities Grid -->
        <div class="flex-1">
            @if($commodities->count() > 0)
            <div class="mb-4 text-gray-600">
                Menampilkan {{ $commodities->firstItem() }}-{{ $commodities->lastItem() }} dari {{ $commodities->total() }} komoditas
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($commodities as $commodity)
                <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition">
                    <div class="h-48 bg-gradient-to-br from-green-400 to-green-600 flex items-center justify-center">
                        <span class="text-white text-6xl">🌾</span>
                    </div>
                    <div class="p-4">
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-xs bg-green-100 text-green-800 px-2 py-1 rounded">
                                {{ $commodity->category->name }}
                            </span>
                            @if($commodity->quality_grade)
                            <span class="text-xs bg-blue-100 text-blue-800 px-2 py-1 rounded">
                                {{ $commodity->quality_grade }}
                            </span>
                            @endif
                        </div>
                        
                        <h3 class="font-bold text-lg mb-2">{{ $commodity->name }}</h3>
                        <p class="text-gray-600 text-sm mb-3 line-clamp-2">{{ Str::limit($commodity->description, 100) }}</p>
                        
                        @if($commodity->location)
                        <p class="text-sm text-gray-500 mb-2">📍 {{ $commodity->location }}</p>
                        @endif
                        
                        <div class="flex justify-between items-center pt-3 border-t">
                            <div>
                                <span class="text-green-600 font-bold text-lg">{{ $commodity->formatted_price }}</span>
                                <span class="text-gray-500 text-sm">/{{ $commodity->unit }}</span>
                            </div>
                            <a href="{{ route('commodities.show', $commodity->slug) }}" 
                               class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700 transition text-sm font-medium">
                                Detail
                            </a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            
            <!-- Pagination -->
            <div class="mt-8">
                {{ $commodities->links() }}
            </div>
            @else
            <div class="bg-white rounded-lg shadow p-12 text-center">
                <div class="text-6xl mb-4">🔍</div>
                <h3 class="text-xl font-bold text-gray-900 mb-2">Tidak ada komoditas ditemukan</h3>
                <p class="text-gray-600 mb-4">Coba ubah filter pencarian Anda</p>
                <a href="{{ route('commodities.index') }}" class="text-green-600 hover:text-green-700 font-medium">
                    Reset Filter
                </a>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
