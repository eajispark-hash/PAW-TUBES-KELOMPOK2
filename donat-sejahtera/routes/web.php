<?php

use App\Http\Controllers\AdminMenuController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderManagementController;
use App\Http\Controllers\OwnerDashboardController;
use App\Models\Menu;
use Illuminate\Support\Facades\Route;

// Halaman Utama: hanya ambil 4 Doughnut & 4 Drinks highlight/best seller
Route::get('/', function () {
    $doughnuts = Menu::where('category', 'doughnut')->take(4)->get();
    $drinks    = Menu::where('category', 'drink')->take(4)->get();

    return view('home', compact('doughnuts', 'drinks'));
})->name('home');

// Halaman All Menu: ambil SEMUA Doughnut & Drinks dari database
Route::get('/menu', function () {
    $doughnuts = Menu::where('category', 'doughnut')->get();
    $drinks    = Menu::where('category', 'drink')->get();

    return view('menu', compact('doughnuts', 'drinks'));
})->name('menu');

// Halaman Keranjang, Check Out, dan Konfirmasi Pesanan
Route::get('/keranjang', [CartController::class, 'index'])->name('cart.index');
Route::post('/keranjang/add', [CartController::class, 'add'])->name('cart.add');
Route::patch('/keranjang/update', [CartController::class, 'update'])->name('cart.update');
Route::delete('/keranjang/remove', [CartController::class, 'remove'])->name('cart.remove');
Route::delete('/keranjang/clear', [CartController::class, 'clear'])->name('cart.clear');

Route::post('/checkout', [CartController::class, 'checkout'])->name('cart.checkout');
Route::get('/pesanan/{orderNumber}', [CartController::class, 'success'])->name('order.success');

// Autentikasi (Login 3 Kategori & Sign Up Customer)
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/signup', [AuthController::class, 'showSignup'])->name('signup');
Route::post('/signup', [AuthController::class, 'signup'])->name('signup.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Halaman Admin: Kelola Menu & Transaksi
Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {
    Route::get('/', [AdminMenuController::class, 'index'])->name('admin.dashboard');
    Route::post('/menus', [AdminMenuController::class, 'store'])->name('admin.menus.store');
    Route::put('/menus/{menu}', [AdminMenuController::class, 'update'])->name('admin.menus.update');
    Route::patch('/menus/{menu}/price', [AdminMenuController::class, 'updatePrice'])->name('admin.menus.updatePrice');
    Route::delete('/menus/{menu}', [AdminMenuController::class, 'destroy'])->name('admin.menus.destroy');
});

// Halaman Owner: Laporan Penjualan (Seminggu, Sebulan, Setahun) & Transaksi
Route::get('/owner', [OwnerDashboardController::class, 'index'])
    ->middleware(['auth', 'role:owner'])
    ->name('owner.dashboard');

// Kelola Transaksi & Penjualan Manual (Hanya Admin & Owner)
Route::middleware(['auth', 'role:admin,owner'])->prefix('transaksi')->group(function () {
    Route::post('/', [OrderManagementController::class, 'store'])->name('orders.store');
    Route::put('/{order}', [OrderManagementController::class, 'update'])->name('orders.update');
    Route::delete('/{order}', [OrderManagementController::class, 'destroy'])->name('orders.destroy');
});