<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\OrderController;
use App\Models\Product;

/*
|--------------------------------------------------------------------------
| Web Routes - Coffee Shop
|--------------------------------------------------------------------------
*/

// 🔹 Redirect root ke dashboard
Route::get('/', function () {
    return redirect()->route('dashboard');
});

// 🔹 Dashboard utama
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

// 🔹 Produk
Route::resource('products', ProductController::class);

// 🔹 Kategori
Route::resource('categories', CategoryController::class);

// 🔹 Pesanan
Route::resource('orders', OrderController::class);

// 🔹 Logout route — penting untuk tombol logout
Route::post('/logout', function () {
    Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();

    return redirect('/')->with('success', 'Berhasil logout!');
})->name('logout');

// 🔹 Route opsional untuk testing (hapus semua produk)
Route::get('/hapus-produk', function () {
    Product::truncate();
    return '✅ Semua produk berhasil dihapus!';
});
