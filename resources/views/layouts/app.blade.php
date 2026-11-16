<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', config('app.name'))</title>
    
    <!-- Tailwind CSS via CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Alpine.js untuk interaksi sederhana -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
    <style>
        [x-cloak] { display: none !important; }
    </style>
    
    @stack('styles')
</head>
<body class="bg-gray-50">
    <!-- Navbar -->
    <nav class="bg-white shadow-lg sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <a href="{{ route('home') }}" class="flex items-center">
                        <span class="text-2xl font-bold text-green-600">{{ config('app.name') }}</span>
                    </a>
                </div>
                
                <!-- Desktop Menu -->
                <div class="hidden md:flex items-center space-x-8">
                    <a href="{{ route('home') }}" class="text-gray-700 hover:text-green-600 font-medium">Beranda</a>
                    <a href="{{ route('commodities.index') }}" class="text-gray-700 hover:text-green-600 font-medium">Komoditas</a>
                    <a href="{{ route('supply-offers.index') }}" class="text-gray-700 hover:text-green-600 font-medium">Peluang Pasokan</a>
                    <a href="{{ route('about') }}" class="text-gray-700 hover:text-green-600 font-medium">Tentang</a>
                    <a href="{{ route('contact') }}" class="text-gray-700 hover:text-green-600 font-medium">Kontak</a>
                    <a href="{{ route('quotes.create') }}" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition">
                        Minta Penawaran
                    </a>
                </div>
                
                <!-- Mobile Menu Button -->
                <div class="md:hidden flex items-center">
                    <button @click="mobileMenuOpen = !mobileMenuOpen" type="button" class="text-gray-700">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>
                </div>
            </div>
        </div>
        
        <!-- Mobile Menu -->
        <div x-data="{ mobileMenuOpen: false }" x-show="mobileMenuOpen" @click.away="mobileMenuOpen = false" x-cloak
             class="md:hidden border-t border-gray-200">
            <div class="px-2 pt-2 pb-3 space-y-1">
                <a href="{{ route('home') }}" class="block px-3 py-2 text-gray-700 hover:bg-green-50 rounded">Beranda</a>
                <a href="{{ route('commodities.index') }}" class="block px-3 py-2 text-gray-700 hover:bg-green-50 rounded">Komoditas</a>
                <a href="{{ route('supply-offers.index') }}" class="block px-3 py-2 text-gray-700 hover:bg-green-50 rounded">Peluang Pasokan</a>
                <a href="{{ route('about') }}" class="block px-3 py-2 text-gray-700 hover:bg-green-50 rounded">Tentang</a>
                <a href="{{ route('contact') }}" class="block px-3 py-2 text-gray-700 hover:bg-green-50 rounded">Kontak</a>
                <a href="{{ route('quotes.create') }}" class="block px-3 py-2 bg-green-600 text-white rounded hover:bg-green-700">Minta Penawaran</a>
            </div>
        </div>
    </nav>

    <!-- Content -->
    <main>
        <!-- Alert Messages -->
        @if(session('success'))
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4">
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
                <span class="block sm:inline">{{ session('success') }}</span>
            </div>
        </div>
        @endif

        @if(session('error'))
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4">
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
                <span class="block sm:inline">{{ session('error') }}</span>
            </div>
        </div>
        @endif

        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white mt-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <!-- Company Info -->
                <div class="col-span-1 md:col-span-2">
                    <h3 class="text-xl font-bold mb-4">{{ config('app.company_name') }}</h3>
                    <p class="text-gray-400 mb-4">
                        Platform broker pertanian terpercaya yang menghubungkan petani dengan pembeli di seluruh Indonesia.
                    </p>
                </div>
                
                <!-- Quick Links -->
                <div>
                    <h4 class="text-lg font-semibold mb-4">Tautan Cepat</h4>
                    <ul class="space-y-2">
                        <li><a href="{{ route('home') }}" class="text-gray-400 hover:text-white">Beranda</a></li>
                        <li><a href="{{ route('commodities.index') }}" class="text-gray-400 hover:text-white">Komoditas</a></li>
                        <li><a href="{{ route('supply-offers.index') }}" class="text-gray-400 hover:text-white">Peluang Pasokan</a></li>
                        <li><a href="{{ route('about') }}" class="text-gray-400 hover:text-white">Tentang Kami</a></li>
                        <li><a href="{{ route('contact') }}" class="text-gray-400 hover:text-white">Kontak</a></li>
                    </ul>
                </div>
                
                <!-- Contact Info -->
                <div>
                    <h4 class="text-lg font-semibold mb-4">Kontak</h4>
                    <ul class="space-y-2 text-gray-400">
                        <li>📞 {{ config('app.company_phone') }}</li>
                        <li>✉️ {{ config('app.company_email') }}</li>
                        <li>📍 {{ config('app.company_address') }}</li>
                    </ul>
                </div>
            </div>
            
            <div class="border-t border-gray-700 mt-8 pt-8 text-center text-gray-400">
                <p>&copy; {{ date('Y') }} {{ config('app.company_name') }}. Semua hak dilindungi.</p>
            </div>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
