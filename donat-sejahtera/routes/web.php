<?php

use Illuminate\Support\Facades\Route;
use App\Models\Menu;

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