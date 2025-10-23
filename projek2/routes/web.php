<?php

use App\Http\Controllers\akun;
use App\Http\Controller\belajar;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\produkcontroller;
use App\Http\Controllers\suratcontroller;
Route::get('/', function () {
    return view('welcome');
});

//ini untuk akun
Route::get('belajar',[belajarcontroller::class, 'belajar']);
Route::post('belajarproses',[belajarcontroller::class, 'belajarproses']);

Route::get('register',[akun::class, 'register'])->name('register');
Route::post('registerproses',[akun::class, 'registerproses'])->name('registerproses');

Route::get('/',[akun::class, 'login'])->name('login');
Route::post('loginproses',[akun::class, 'loginproses'])->name('loginproses');

Route::get('home',[akun::class, 'home'])->name('home')->middleware('auth');
Route::get('logout',[akun::class, 'logout'])->name('logout')->middleware('auth');

// Hanya admin yang boleh akses ini:
Route::middleware(['auth', 'cekrole:admin'])->group(function () {
    // Produk
    Route::get('/produk', [produkcontroller::class, 'produk'])->name('produk');
    Route::get('produktambah', [produkcontroller::class, 'produktambah'])->name('produktambah');
    Route::post('produktambahproses', [produkcontroller::class, 'produktambahproses'])->name('produktambahproses');
    Route::get('editproduk/{id}', [produkcontroller::class, 'editproduk'])->name('editproduk');
    Route::post('editproses', [produkcontroller::class, 'editproses'])->name('editproses');
    Route::get('hapus/{id}', [produkcontroller::class, 'hapus'])->name('hapus');

    // Surat
    Route::get('/surat', [suratcontroller::class, 'surat'])->name('surat');
    Route::get('surattambah', [suratcontroller::class, 'surattambah'])->name('surattambah');
    Route::post('surattambahproses', [suratcontroller::class, 'surattambahproses'])->name('surattambahproses');
});


