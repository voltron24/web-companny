@extends('layouts.app')

@section('title', 'Hubungi Kami - ' . config('app.name'))

@section('content')
<div class="bg-gradient-to-r from-green-600 to-green-800 text-white py-16">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="text-4xl font-bold mb-4">Hubungi Kami</h1>
        <p class="text-xl text-green-100">Kami siap membantu kebutuhan pertanian Anda</p>
    </div>
</div>

<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Contact Information -->
        <div>
            <div class="bg-white rounded-lg shadow-lg p-8 mb-6">
                <h2 class="text-2xl font-bold text-gray-900 mb-6">Informasi Kontak</h2>
                
                <div class="space-y-6">
                    <!-- Office -->
                    <div class="flex items-start gap-4">
                        <div class="flex-shrink-0 w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                            <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-semibold text-gray-900 mb-1">Alamat Kantor</h3>
                            <p class="text-gray-600">{{ config('app.company_address') }}</p>
                        </div>
                    </div>
                    
                    <!-- Phone -->
                    <div class="flex items-start gap-4">
                        <div class="flex-shrink-0 w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                            <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-semibold text-gray-900 mb-1">Telepon</h3>
                            <p class="text-gray-600">{{ config('app.company_phone') }}</p>
                        </div>
                    </div>
                    
                    <!-- Email -->
                    <div class="flex items-start gap-4">
                        <div class="flex-shrink-0 w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                            <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-semibold text-gray-900 mb-1">Email</h3>
                            <p class="text-gray-600">{{ config('app.company_email') }}</p>
                        </div>
                    </div>
                    
                    <!-- Business Hours -->
                    <div class="flex items-start gap-4">
                        <div class="flex-shrink-0 w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                            <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-semibold text-gray-900 mb-1">Jam Operasional</h3>
                            <p class="text-gray-600">Senin - Jumat: 08:00 - 17:00 WIB</p>
                            <p class="text-gray-600">Sabtu: 08:00 - 14:00 WIB</p>
                            <p class="text-gray-600">Minggu & Libur: Tutup</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Quick Action -->
            <div class="bg-green-50 border border-green-200 rounded-lg p-6">
                <h3 class="font-semibold text-green-900 mb-4">💡 Tips Hubungi Kami</h3>
                <ul class="text-green-800 text-sm space-y-2">
                    <li>• Untuk permintaan penawaran, gunakan <a href="{{ route('quotes.create') }}" class="underline font-medium">form permintaan penawaran</a></li>
                    <li>• Siapkan detail kebutuhan Anda (jenis komoditas, jumlah, lokasi)</li>
                    <li>• Respons kami biasanya dalam 1x24 jam kerja</li>
                    <li>• Untuk pertanyaan mendesak, hubungi via telepon</li>
                </ul>
            </div>
        </div>
        
        <!-- Quick Contact Form or CTA -->
        <div>
            <div class="bg-white rounded-lg shadow-lg p-8 mb-6">
                <h2 class="text-2xl font-bold text-gray-900 mb-6">Kirim Pesan</h2>
                
                <form action="{{ route('contact.store') }}" method="POST" class="space-y-4">
                    @csrf
                    
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                            Nama <span class="text-red-500">*</span>
                        </label>
                        <input type="text" id="name" name="name" value="{{ old('name') }}" required
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 @error('name') border-red-500 @enderror">
                        @error('name')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                            Email <span class="text-red-500">*</span>
                        </label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" required
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 @error('email') border-red-500 @enderror">
                        @error('email')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">
                            Nomor Telepon
                        </label>
                        <input type="tel" id="phone" name="phone" value="{{ old('phone') }}"
                               placeholder="contoh: 08123456789"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 @error('phone') border-red-500 @enderror">
                        @error('phone')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label for="subject" class="block text-sm font-medium text-gray-700 mb-2">
                            Subjek
                        </label>
                        <input type="text" id="subject" name="subject" value="{{ old('subject') }}"
                               placeholder="Judul pesan Anda"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 @error('subject') border-red-500 @enderror">
                        @error('subject')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label for="message" class="block text-sm font-medium text-gray-700 mb-2">
                            Pesan <span class="text-red-500">*</span>
                        </label>
                        <textarea id="message" name="message" rows="5" required
                                  placeholder="Tulis pesan Anda di sini..."
                                  class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 @error('message') border-red-500 @enderror">{{ old('message') }}</textarea>
                        @error('message')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <button type="submit" 
                            class="w-full bg-green-600 text-white py-3 rounded-lg font-semibold hover:bg-green-700 transition">
                        Kirim Pesan
                    </button>
                    
                    <p class="text-sm text-gray-600 text-center">
                        <span class="text-red-500">*</span> Wajib diisi
                    </p>
                </form>
            </div>
            
            <div class="bg-white rounded-lg shadow-lg p-8">
                <h2 class="text-2xl font-bold text-gray-900 mb-6">Cara Lain Menghubungi</h2>
                
                <div class="space-y-4 mb-8">
                    <a href="{{ route('quotes.create') }}" 
                       class="block bg-green-600 text-white p-6 rounded-lg hover:bg-green-700 transition group">
                        <div class="flex items-center justify-between">
                            <div>
                                <h3 class="font-bold text-lg mb-2">📋 Minta Penawaran</h3>
                                <p class="text-green-100 text-sm">Isi form online untuk mendapatkan penawaran harga</p>
                            </div>
                            <svg class="w-6 h-6 group-hover:translate-x-1 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                            </svg>
                        </div>
                    </a>
                    
                    <a href="tel:{{ str_replace(['+', '-', ' '], '', config('app.company_phone')) }}" 
                       class="block bg-blue-600 text-white p-6 rounded-lg hover:bg-blue-700 transition group">
                        <div class="flex items-center justify-between">
                            <div>
                                <h3 class="font-bold text-lg mb-2">📞 Telepon Langsung</h3>
                                <p class="text-blue-100 text-sm">Hubungi kami untuk diskusi langsung</p>
                                <p class="text-white font-medium mt-1">{{ config('app.company_phone') }}</p>
                            </div>
                            <svg class="w-6 h-6 group-hover:translate-x-1 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                            </svg>
                        </div>
                    </a>
                    
                    <a href="mailto:{{ config('app.company_email') }}" 
                       class="block bg-purple-600 text-white p-6 rounded-lg hover:bg-purple-700 transition group">
                        <div class="flex items-center justify-between">
                            <div>
                                <h3 class="font-bold text-lg mb-2">✉️ Email</h3>
                                <p class="text-purple-100 text-sm">Kirim email untuk pertanyaan detail</p>
                                <p class="text-white font-medium mt-1">{{ config('app.company_email') }}</p>
                            </div>
                            <svg class="w-6 h-6 group-hover:translate-x-1 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                            </svg>
                        </div>
                    </a>
                </div>
                
                <!-- FAQ Preview -->
                <div class="bg-gray-50 rounded-lg p-6">
                    <h3 class="font-semibold text-gray-900 mb-4">Pertanyaan Umum</h3>
                    <div class="space-y-3 text-sm">
                        <div>
                            <p class="font-medium text-gray-900">Berapa minimum order?</p>
                            <p class="text-gray-600">Tergantung jenis komoditas, biasanya tertera di halaman produk.</p>
                        </div>
                        <div>
                            <p class="font-medium text-gray-900">Apakah ada biaya konsultasi?</p>
                            <p class="text-gray-600">Tidak, konsultasi dan permintaan penawaran gratis.</p>
                        </div>
                        <div>
                            <p class="font-medium text-gray-900">Area pengiriman?</p>
                            <p class="text-gray-600">Kami melayani pengiriman ke seluruh Indonesia.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
