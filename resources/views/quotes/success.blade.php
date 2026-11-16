@extends('layouts.app')

@section('title', 'Permintaan Terkirim - ' . config('app.name'))

@section('content')
<div class="min-h-screen flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full text-center">
        <div class="bg-white rounded-lg shadow-lg p-8">
            <!-- Success Icon -->
            <div class="w-20 h-20 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-6">
                <svg class="w-12 h-12 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                </svg>
            </div>
            
            <h1 class="text-2xl font-bold text-gray-900 mb-4">Permintaan Terkirim!</h1>
            <p class="text-gray-600 mb-6">
                Terima kasih atas permintaan penawaran Anda. Tim kami akan segera menghubungi Anda dalam waktu 1x24 jam (hari kerja).
            </p>
            
            <div class="bg-green-50 border border-green-200 rounded-lg p-4 mb-6 text-left">
                <h3 class="font-semibold text-green-900 mb-2">Langkah Selanjutnya:</h3>
                <ul class="text-green-800 text-sm space-y-1">
                    <li>✓ Cek email Anda untuk konfirmasi</li>
                    <li>✓ Pastikan nomor telepon Anda aktif</li>
                    <li>✓ Tim kami akan mengirimkan penawaran harga</li>
                </ul>
            </div>
            
            <div class="space-y-3">
                <a href="{{ route('commodities.index') }}" 
                   class="block w-full bg-green-600 text-white py-3 rounded-lg font-semibold hover:bg-green-700 transition">
                    Lihat Komoditas Lainnya
                </a>
                <a href="{{ route('home') }}" 
                   class="block w-full bg-gray-200 text-gray-700 py-3 rounded-lg font-semibold hover:bg-gray-300 transition">
                    Kembali ke Beranda
                </a>
            </div>
            
            <div class="mt-6 pt-6 border-t text-sm text-gray-600">
                <p class="mb-2">Butuh bantuan?</p>
                <p class="font-medium">
                    📞 {{ config('app.company_phone') }}<br>
                    ✉️ {{ config('app.company_email') }}
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
