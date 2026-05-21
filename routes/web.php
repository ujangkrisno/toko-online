<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ShopController;
use Illuminate\Support\Facades\Route;

Route::permanentRedirect('/dashboard', '/')->name('dashboard');
Route::get('/', [ShopController::class, 'catalog'])->name('shop.catalog');
Route::get('/produk/{product:slug}', [ShopController::class, 'product'])->name('shop.product');
Route::get('/keranjang', [ShopController::class, 'cart'])->name('shop.cart');
Route::post('/keranjang/tambah/{product:id}', [ShopController::class, 'addToCart'])->name('shop.cart.add');
Route::patch('/keranjang/{cart}', [ShopController::class, 'updateCart'])->name('shop.cart.update');
Route::delete('/keranjang/{cart}', [ShopController::class, 'removeFromCart'])->name('shop.cart.remove');
Route::get('/checkout', [ShopController::class, 'checkout'])->name('shop.checkout');
Route::post('/checkout', [ShopController::class, 'placeOrder'])->name('shop.checkout.process');
Route::get('/pesanan/{order}/bayar', [ShopController::class, 'pay'])->name('shop.pay');
Route::get('/pesanan/{order}/sukses', [ShopController::class, 'orderSuccess'])->name('shop.success');

Route::middleware(['auth'])->group(function () {
    Route::get('/pesanan-saya', function () {
        return view('shop.orders', ['orders' => auth()->user()->orders()->latest()->get()]);
    })->name('shop.orders');
});

require __DIR__.'/auth.php';

Route::middleware('auth')->group(function () {
    Route::get('/profile', [App\Http\Controllers\ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [App\Http\Controllers\ProfileController::class, 'destroy'])->name('profile.destroy');
});
