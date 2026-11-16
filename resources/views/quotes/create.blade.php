@extends('layouts.app')

@section('title', 'Minta Penawaran - ' . config('app.name'))

@section('content')
<div class="bg-white py-8 border-b">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-3xl font-bold text-gray-900 mb-2">Minta Penawaran</h1>
        <p class="text-gray-600">Isi formulir di bawah untuk mendapatkan penawaran dari kami</p>
    </div>
</div>

<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="bg-white rounded-lg shadow-lg p-6 md:p-8">
        @if($commodity)
        <div class="bg-green-50 border border-green-200 rounded-lg p-4 mb-6">
            <p class="text-green-800">
                <strong>Komoditas:</strong> {{ $commodity->name }} 
                <span class="text-sm">({{ $commodity->category->name }})</span>
            </p>
        </div>
        @endif

        <form action="{{ route('quotes.store') }}" method="POST">
            @csrf
            
            @if($commodity)
            <input type="hidden" name="commodity_id" value="{{ $commodity->id }}">
            @endif

            <!-- Data Perusahaan -->
            <div class="mb-8">
                <h3 class="text-lg font-semibold text-gray-900 mb-4 pb-2 border-b">Data Perusahaan</h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="company_name" class="block text-sm font-medium text-gray-700 mb-2">
                            Nama Perusahaan <span class="text-red-500">*</span>
                        </label>
                        <input type="text" id="company_name" name="company_name" value="{{ old('company_name') }}" required
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 @error('company_name') border-red-500 @enderror">
                        @error('company_name')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label for="contact_person" class="block text-sm font-medium text-gray-700 mb-2">
                            Nama Kontak Person <span class="text-red-500">*</span>
                        </label>
                        <input type="text" id="contact_person" name="contact_person" value="{{ old('contact_person') }}" required
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 @error('contact_person') border-red-500 @enderror">
                        @error('contact_person')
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
                            Nomor Telepon <span class="text-red-500">*</span>
                        </label>
                        <input type="tel" id="phone" name="phone" value="{{ old('phone') }}" required
                               placeholder="contoh: 08123456789"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 @error('phone') border-red-500 @enderror">
                        @error('phone')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
                
                <div class="mt-4">
                    <label for="address" class="block text-sm font-medium text-gray-700 mb-2">
                        Alamat Lengkap
                    </label>
                    <textarea id="address" name="address" rows="2"
                              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 @error('address') border-red-500 @enderror">{{ old('address') }}</textarea>
                    @error('address')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Detail Permintaan -->
            <div class="mb-8">
                <h3 class="text-lg font-semibold text-gray-900 mb-4 pb-2 border-b">Detail Permintaan</h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="md:col-span-2">
                        <label for="commodity_name" class="block text-sm font-medium text-gray-700 mb-2">
                            Nama Komoditas <span class="text-red-500">*</span>
                        </label>
                        <input type="text" id="commodity_name" name="commodity_name" 
                               value="{{ old('commodity_name', $commodity ? $commodity->name : '') }}" required
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 @error('commodity_name') border-red-500 @enderror">
                        @error('commodity_name')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label for="quantity" class="block text-sm font-medium text-gray-700 mb-2">
                            Jumlah <span class="text-red-500">*</span>
                        </label>
                        <input type="number" id="quantity" name="quantity" step="0.01" min="0.01" 
                               value="{{ old('quantity') }}" required
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 @error('quantity') border-red-500 @enderror">
                        @error('quantity')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label for="unit" class="block text-sm font-medium text-gray-700 mb-2">
                            Satuan <span class="text-red-500">*</span>
                        </label>
                        <select id="unit" name="unit" required
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 @error('unit') border-red-500 @enderror">
                            <option value="">Pilih Satuan</option>
                            <option value="kg" {{ old('unit', $commodity ? $commodity->unit : '') == 'kg' ? 'selected' : '' }}>Kilogram (kg)</option>
                            <option value="ton" {{ old('unit', $commodity ? $commodity->unit : '') == 'ton' ? 'selected' : '' }}>Ton</option>
                            <option value="kuintal" {{ old('unit', $commodity ? $commodity->unit : '') == 'kuintal' ? 'selected' : '' }}>Kuintal</option>
                            <option value="karung" {{ old('unit', $commodity ? $commodity->unit : '') == 'karung' ? 'selected' : '' }}>Karung</option>
                            <option value="ikat" {{ old('unit', $commodity ? $commodity->unit : '') == 'ikat' ? 'selected' : '' }}>Ikat</option>
                            <option value="pcs" {{ old('unit', $commodity ? $commodity->unit : '') == 'pcs' ? 'selected' : '' }}>Pcs</option>
                            <option value="lainnya" {{ old('unit') == 'lainnya' ? 'selected' : '' }}>Lainnya</option>
                        </select>
                        @error('unit')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div class="md:col-span-2">
                        <label for="expected_delivery_date" class="block text-sm font-medium text-gray-700 mb-2">
                            Estimasi Tanggal Pengiriman
                        </label>
                        <input type="date" id="expected_delivery_date" name="expected_delivery_date" 
                               value="{{ old('expected_delivery_date') }}" 
                               min="{{ date('Y-m-d', strtotime('+1 day')) }}"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 @error('expected_delivery_date') border-red-500 @enderror">
                        @error('expected_delivery_date')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div class="md:col-span-2">
                        <label for="message" class="block text-sm font-medium text-gray-700 mb-2">
                            Pesan Tambahan
                        </label>
                        <textarea id="message" name="message" rows="4"
                                  placeholder="Tuliskan informasi tambahan seperti spesifikasi khusus, metode pengiriman, dll."
                                  class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 @error('message') border-red-500 @enderror">{{ old('message') }}</textarea>
                        @error('message')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Submit Button -->
            <div class="flex flex-col sm:flex-row gap-4">
                <button type="submit" 
                        class="flex-1 bg-green-600 text-white py-3 px-6 rounded-lg font-semibold hover:bg-green-700 transition">
                    Kirim Permintaan
                </button>
                <a href="{{ url()->previous() }}" 
                   class="flex-1 bg-gray-200 text-gray-700 py-3 px-6 rounded-lg font-semibold hover:bg-gray-300 transition text-center">
                    Batal
                </a>
            </div>
            
            <p class="text-sm text-gray-600 mt-4 text-center">
                <span class="text-red-500">*</span> Wajib diisi
            </p>
        </form>
    </div>
    
    <!-- Info Box -->
    <div class="mt-6 bg-blue-50 border border-blue-200 rounded-lg p-6">
        <h4 class="font-semibold text-blue-900 mb-2">💡 Informasi</h4>
        <ul class="text-blue-800 text-sm space-y-1">
            <li>• Tim kami akan menghubungi Anda dalam 1x24 jam (hari kerja)</li>
            <li>• Pastikan nomor telepon dan email yang Anda berikan aktif</li>
            <li>• Untuk pertanyaan mendesak, hubungi kami di {{ config('app.company_phone') }}</li>
        </ul>
    </div>
</div>
@endsection
