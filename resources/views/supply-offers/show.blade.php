@extends('layouts.app')

@section('title', $offer->commodity_name . ' - Peluang Pasokan')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Breadcrumb -->
    <nav class="mb-6 text-sm text-gray-600">
        <a href="{{ route('home') }}" class="hover:text-green-600">Beranda</a>
        <span class="mx-2">/</span>
        <a href="{{ route('supply-offers.index') }}" class="hover:text-green-600">Peluang Pasokan</a>
        <span class="mx-2">/</span>
        <span class="text-gray-900">{{ $offer->commodity_name }}</span>
    </nav>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Main Content -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-lg shadow-lg overflow-hidden">
                <!-- Image -->
                <div class="h-80 bg-gradient-to-br from-green-500 to-green-700 flex items-center justify-center">
                    <span class="text-white text-9xl">🌾</span>
                </div>
                
                <!-- Content -->
                <div class="p-6">
                    <div class="flex items-center gap-2 mb-4">
                        <span class="bg-green-100 text-green-800 px-3 py-1 rounded text-sm font-medium">
                            Tersedia
                        </span>
                        @if($offer->quality_grade)
                        <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded text-sm font-medium">
                            {{ $offer->quality_grade }}
                        </span>
                        @endif
                    </div>
                    
                    <h1 class="text-3xl font-bold text-gray-900 mb-4">{{ $offer->commodity_name }}</h1>
                    
                    <!-- Description -->
                    @if($offer->description)
                    <div class="mb-6">
                        <h3 class="text-lg font-semibold mb-2">Deskripsi</h3>
                        <p class="text-gray-700 leading-relaxed">{{ $offer->description }}</p>
                    </div>
                    @endif
                    
                    <!-- Important Notice -->
                    <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                        <p class="text-yellow-800 text-sm">
                            <strong>Catatan:</strong> Informasi detail kontak pemasok hanya dapat diberikan melalui perusahaan broker kami. 
                            Silakan <a href="{{ route('contact') }}" class="underline font-medium">hubungi kami</a> untuk negosiasi dan transaksi.
                        </p>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Sidebar -->
        <div class="lg:col-span-1">
            <!-- Info Card -->
            <div class="bg-white rounded-lg shadow-lg p-6 mb-6 sticky top-20">
                <h3 class="font-bold text-lg mb-4 pb-2 border-b">Informasi Pasokan</h3>
                
                <div class="space-y-3 text-sm mb-6">
                    <div class="flex justify-between py-2">
                        <span class="text-gray-600">Komoditas</span>
                        <span class="font-medium text-right">{{ $offer->commodity_name }}</span>
                    </div>
                    <div class="flex justify-between py-2">
                        <span class="text-gray-600">Jumlah</span>
                        <span class="font-medium">{{ number_format($offer->quantity, 0, ',', '.') }} {{ $offer->unit }}</span>
                    </div>
                    <div class="flex justify-between py-2">
                        <span class="text-gray-600">Area Asal</span>
                        <span class="font-medium text-right">{{ $offer->area }}</span>
                    </div>
                    @if($offer->quality_grade)
                    <div class="flex justify-between py-2">
                        <span class="text-gray-600">Kualitas</span>
                        <span class="font-medium">{{ $offer->quality_grade }}</span>
                    </div>
                    @endif
                    @if($offer->harvest_date)
                    <div class="flex justify-between py-2">
                        <span class="text-gray-600">Tanggal Panen</span>
                        <span class="font-medium">{{ $offer->harvest_date->format('d/m/Y') }}</span>
                    </div>
                    @endif
                    @if($offer->available_from)
                    <div class="flex justify-between py-2">
                        <span class="text-gray-600">Tersedia Mulai</span>
                        <span class="font-medium">{{ $offer->available_from->format('d/m/Y') }}</span>
                    </div>
                    @endif
                    @if($offer->available_until)
                    <div class="flex justify-between py-2">
                        <span class="text-gray-600">Tersedia Hingga</span>
                        <span class="font-medium">{{ $offer->available_until->format('d/m/Y') }}</span>
                    </div>
                    @endif
                </div>
                
                <div class="space-y-3">
                    <a href="{{ route('contact') }}" 
                       class="block w-full bg-green-600 text-white text-center py-3 rounded-lg font-semibold hover:bg-green-700 transition">
                        Hubungi Kami
                    </a>
                    <a href="{{ route('quotes.create') }}" 
                       class="block w-full bg-white border-2 border-green-600 text-green-600 text-center py-3 rounded-lg font-semibold hover:bg-green-50 transition">
                        Minta Penawaran
                    </a>
                </div>
                
                <div class="mt-6 pt-6 border-t text-sm text-gray-600">
                    <p class="flex items-start gap-2">
                        <span>ℹ️</span>
                        <span>Kami akan menghubungkan Anda dengan pemasok dan memfasilitasi proses transaksi dengan aman.</span>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
