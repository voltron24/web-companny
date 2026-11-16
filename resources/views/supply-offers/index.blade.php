@extends('layouts.app')

@section('title', 'Peluang Pasokan - ' . config('app.name'))

@section('content')
<div class="bg-white py-8 border-b">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-3xl font-bold text-gray-900 mb-2">Peluang Pasokan</h1>
        <p class="text-gray-600">Komoditas yang tersedia dari pemasok terpercaya</p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Info Banner -->
    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6">
        <div class="flex items-start gap-3">
            <span class="text-blue-600 text-xl">ℹ️</span>
            <div class="text-blue-800 text-sm">
                <p class="font-medium mb-1">Informasi Peluang Pasokan</p>
                <p>Peluang pasokan ini berasal dari pemasok yang telah diverifikasi. Untuk detail lebih lanjut dan negosiasi, silakan <a href="{{ route('contact') }}" class="underline font-medium">hubungi kami</a>.</p>
            </div>
        </div>
    </div>

    <div class="flex flex-col lg:flex-row gap-8">
        <!-- Sidebar Filter -->
        <div class="lg:w-64 flex-shrink-0">
            <div class="bg-white rounded-lg shadow p-6 sticky top-20">
                <h3 class="font-bold text-lg mb-4">Filter</h3>
                
                <form action="{{ route('supply-offers.index') }}" method="GET">
                    <!-- Search -->
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Cari Komoditas</label>
                        <input type="text" name="search" value="{{ request('search') }}" 
                               placeholder="Nama komoditas..."
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500">
                    </div>
                    
                    <!-- Area Filter -->
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Area</label>
                        <input type="text" name="area" value="{{ request('area') }}" 
                               placeholder="Cari area..."
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500">
                    </div>
                    
                    <button type="submit" class="w-full bg-green-600 text-white py-2 rounded-lg hover:bg-green-700 transition">
                        Terapkan Filter
                    </button>
                    
                    @if(request()->hasAny(['search', 'area']))
                    <a href="{{ route('supply-offers.index') }}" class="block text-center w-full text-gray-600 py-2 mt-2 hover:text-gray-800">
                        Reset Filter
                    </a>
                    @endif
                </form>
            </div>
        </div>
        
        <!-- Supply Offers Grid -->
        <div class="flex-1">
            @if($supplyOffers->count() > 0)
            <div class="mb-4 text-gray-600">
                Menampilkan {{ $supplyOffers->firstItem() }}-{{ $supplyOffers->lastItem() }} dari {{ $supplyOffers->total() }} peluang pasokan
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($supplyOffers as $offer)
                <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition">
                    <div class="h-40 bg-gradient-to-br from-green-500 to-green-700 flex items-center justify-center">
                        <span class="text-white text-6xl">🌾</span>
                    </div>
                    <div class="p-4">
                        <!-- Status Badge -->
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-xs bg-green-100 text-green-800 px-2 py-1 rounded font-medium">
                                Tersedia
                            </span>
                            @if($offer->quality_grade)
                            <span class="text-xs bg-blue-100 text-blue-800 px-2 py-1 rounded">
                                {{ $offer->quality_grade }}
                            </span>
                            @endif
                        </div>
                        
                        <h3 class="font-bold text-lg mb-2">{{ $offer->commodity_name }}</h3>
                        <p class="text-gray-600 text-sm mb-3 line-clamp-2">{{ Str::limit($offer->description, 100) }}</p>
                        
                        <!-- Info -->
                        <div class="space-y-1 text-sm mb-3">
                            <p class="text-gray-700">
                                <span class="font-medium">Jumlah:</span> {{ number_format($offer->quantity, 0, ',', '.') }} {{ $offer->unit }}
                            </p>
                            <p class="text-gray-700">
                                <span class="font-medium">Area:</span> {{ $offer->area }}
                            </p>
                            @if($offer->available_until)
                            <p class="text-gray-600 text-xs">
                                Tersedia hingga {{ $offer->available_until->format('d/m/Y') }}
                            </p>
                            @endif
                        </div>
                        
                        <div class="pt-3 border-t">
                            <a href="{{ route('supply-offers.show', $offer->id) }}" 
                               class="block w-full bg-green-600 text-white text-center py-2 rounded hover:bg-green-700 transition text-sm font-medium">
                                Lihat Detail
                            </a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            
            <!-- Pagination -->
            <div class="mt-8">
                {{ $supplyOffers->links() }}
            </div>
            @else
            <div class="bg-white rounded-lg shadow p-12 text-center">
                <div class="text-6xl mb-4">📦</div>
                <h3 class="text-xl font-bold text-gray-900 mb-2">Belum ada peluang pasokan</h3>
                <p class="text-gray-600 mb-4">
                    @if(request()->hasAny(['search', 'area']))
                    Tidak ada peluang pasokan yang sesuai dengan filter pencarian Anda.
                    @else
                    Saat ini belum ada peluang pasokan yang tersedia. Silakan cek kembali nanti.
                    @endif
                </p>
                @if(request()->hasAny(['search', 'area']))
                <a href="{{ route('supply-offers.index') }}" class="text-green-600 hover:text-green-700 font-medium">
                    Reset Filter
                </a>
                @endif
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
