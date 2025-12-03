<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\produkController;
use App\Http\Controllers\kategoriController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\KaryawanController;
use App\Http\Controllers\AbsenKaryawan;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/about', function () {
    return view ('about');
});


Route::get('/kontak/{nomor}',function
($nomor){echo" Nomor saya adalah : ".$nomor;}); 

Route::get('/produk', [produkController::class, 'index']);

Route::get('/kategori', [kategoriController::class, 'index']);

// Route untuk menampilkan form tambah barang
Route::get('/barang/tambah', [BarangController::class, 'create'])->name('barang.create');

// Route untuk memproses data dari form (menyimpan ke database)
Route::post('/barang', [BarangController::class, 'store'])->name('barang.store');

// Anda bisa menambahkan route lain di sini
Route::get('/', function () {
    return view('welcome');
});

Route::get('/barang/{barang}/edit', [BarangController::class, 'edit'])->name('barang.edit');

// Rute untuk memproses update data
Route::put('/barang/{barang}', [BarangController::class, 'update'])->name('barang.update');

// Rute untuk menghapus data
Route::delete('/barang/{barang}', [BarangController::class, 'destroy'])->name('barang.destroy');

Route::resource('/karyawan', KaryawanController::class);

Route::resource('/absensikaryawan', AbsenKaryawan::class);