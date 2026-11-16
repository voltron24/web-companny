<?php

use App\Http\Controllers\CommodityController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\QuoteRequestController;
use App\Http\Controllers\SupplyOfferController;
use Illuminate\Support\Facades\Route;

// Halaman Publik
Route::get('/', [HomeController::class, 'index'])->name('home');

// Komoditas
Route::get('/komoditas', [CommodityController::class, 'index'])->name('commodities.index');
Route::get('/komoditas/{slug}', [CommodityController::class, 'show'])->name('commodities.show');

// Peluang Pasokan
Route::get('/peluang-pasokan', [SupplyOfferController::class, 'index'])->name('supply-offers.index');
Route::get('/peluang-pasokan/{id}', [SupplyOfferController::class, 'show'])->name('supply-offers.show');

// Permintaan Penawaran
Route::get('/minta-penawaran', [QuoteRequestController::class, 'create'])->name('quotes.create');
Route::post('/minta-penawaran', [QuoteRequestController::class, 'store'])->name('quotes.store');
Route::get('/minta-penawaran/sukses', [QuoteRequestController::class, 'success'])->name('quotes.success');

// Halaman Statis
Route::get('/tentang', [PageController::class, 'about'])->name('about');
Route::get('/kontak', [PageController::class, 'contact'])->name('contact');

// Form Kontak
Route::post('/kontak', [ContactController::class, 'store'])->name('contact.store');
