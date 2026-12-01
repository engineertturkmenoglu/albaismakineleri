<?php

use App\Http\Controllers\CartController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProfileController;
use App\Http\Middleware\EnsureShoppingEnabled;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

// Katalog (herkese açık)
Route::get('/arama/oneri', [CatalogController::class, 'suggest'])->name('search.suggest');
Route::get('/arama', [CatalogController::class, 'search'])->name('search');
Route::get('/urun/{product}', [CatalogController::class, 'product'])->name('product.show');
Route::get('/marka/{brand}', [CatalogController::class, 'brand'])->name('brand.show');
Route::get('/kategori/{category}', [CatalogController::class, 'category'])->name('category.show');

// Sepet (alışveriş açıkken erişilebilir)
Route::prefix('sepet')->name('cart.')->middleware(EnsureShoppingEnabled::class)->group(function () {
    Route::get('/', [CartController::class, 'index'])->name('index');
    Route::post('/ekle/{product:id}', [CartController::class, 'add'])->name('add');
    Route::patch('/{product}', [CartController::class, 'update'])->name('update');
    Route::delete('/{product}', [CartController::class, 'remove'])->name('remove');
    Route::delete('/', [CartController::class, 'clear'])->name('clear');
});

// iyzico ödeme sonucu (dış servis çağrısı — CSRF muaf)
Route::match(['get', 'post'], '/odeme/{order}/sonuc', [PaymentController::class, 'callback'])->name('payment.callback');

// Sipariş vermek için giriş zorunlu
Route::middleware('auth')->group(function () {
    Route::middleware(EnsureShoppingEnabled::class)->group(function () {
        Route::get('/odeme', [CheckoutController::class, 'index'])->name('checkout.index');
        Route::post('/odeme', [CheckoutController::class, 'store'])->name('checkout.store');
        Route::get('/odeme/{order}/basla', [PaymentController::class, 'start'])->name('payment.start');
    });

    Route::get('/siparislerim', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/siparis/{order}', [OrderController::class, 'show'])->name('orders.show');

    Route::get('/hesabim', [OrderController::class, 'index'])->name('dashboard');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
