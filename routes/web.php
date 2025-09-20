<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ArsipSuratController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\AboutController;

// Route utama ('/') diarahkan ke method 'index' di ArsipSuratController
Route::get('/', [ArsipSuratController::class, 'index'])->name('home');

// === Rute Lengkap untuk Arsip Surat ===
// Route::get('/', function () {
//     return view('layouts.master_nav'); // Halaman utama
// });

// Route khusus untuk halaman unggah agar URL-nya lebih bagus
Route::get('/arsip/unggah', [ArsipSuratController::class, 'create'])->name('arsip.unggah');

// Route khusus untuk download
Route::get('/arsip/{surat}/download', [ArsipSuratController::class, 'download'])->name('arsip.download');

// Route untuk melihat surat (detail)
Route::get('/arsip/{surat}/lihat', [ArsipSuratController::class, 'show'])->name('arsip.lihat');

// Menggunakan Route Resource untuk operasi CRUD standar
// Ini akan otomatis membuat route untuk index, store, edit, update, destroy
Route::resource('arsip', ArsipSuratController::class)->except(['create', 'show']);

// Rute khusus untuk menangani unduhan file
// Route::get('/arsip/{id}/download', [ArsipSuratController::class, 'download'])->name('arsip.download');


// === Rute Lengkap untuk Kategori ===
Route::resource('/kategori', KategoriController::class)->names([
    'index'   => 'kategori.index',
    'create'  => 'kategori.tambah',
    'store'   => 'kategori.store',
    'edit'    => 'kategori.ubah',
    'update'  => 'kategori.update',
    'destroy' => 'kategori.destroy'
]);

// === Rute untuk Halaman About ===
Route::get('/about', [AboutController::class, 'index'])->name('about.index');