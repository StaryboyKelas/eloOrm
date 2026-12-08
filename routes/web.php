<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\PeminjamanController;
use App\Models\Siswa;
use App\Models\Buku;
use App\Models\Kategori;
use App\Models\Peminjaman;

// Dashboard
// Dashboard
Route::get('/', function () {
    $totalSiswa = Siswa::count();
    $totalBuku = Buku::count();
    $totalStok = Buku::sum('stok');
    $totalKategori = Kategori::count();

    $peminjamanAktif = Peminjaman::where('status', 'Dipinjam')->count();
    $peminjamanSelesai = Peminjaman::where('status', 'Dikembalikan')->count();

    return view('pages.index', compact(
        'totalSiswa',
        'totalBuku',
        'totalStok',
        'totalKategori',
        'peminjamanAktif',
        'peminjamanSelesai'
    ));
});

// Siswa
Route::get('/siswa', [SiswaController::class, 'index'])->name('siswa.index');
Route::get('/siswa/create', [SiswaController::class, 'create'])->name('siswa.create');
Route::post('/siswa/store', [SiswaController::class, 'store'])->name('siswa.store');
Route::put('/siswa/update/{id}', [SiswaController::class, 'update'])->name('siswa.update');
Route::delete('/siswa/destroy/{id}', [SiswaController::class, 'destroy'])->name('siswa.destroy');

// Buku
Route::get('/buku', [BukuController::class, 'index'])->name('buku.index');
Route::get('/buku/create', [BukuController::class, 'create'])->name('buku.create');
Route::post('/buku/store', [BukuController::class, 'store'])->name('buku.store');
Route::put('/buku/update/{id}', [BukuController::class, 'update'])->name('buku.update');
Route::delete('/buku/destroy/{id}', [BukuController::class, 'destroy'])->name('buku.destroy');

// Kategori
Route::post('/kategori/store', [BukuController::class, 'kategoriStore'])->name('buku.kategori.store');
Route::put('/kategori/update/{id}', [BukuController::class, 'kategoriUpdate'])->name('buku.kategori.update');
Route::delete('/kategori/destroy/{id}', [BukuController::class, 'kategoriDestroy'])->name('buku.kategori.destroy');

// Peminjaman
Route::get('/peminjaman', [PeminjamanController::class, 'index'])->name('peminjaman.index');
Route::get('/peminjaman/create', [PeminjamanController::class, 'create'])->name('peminjaman.create');
Route::post('/peminjaman/store', [PeminjamanController::class, 'store'])->name('peminjaman.store');
Route::put('/peminjaman/update/{id}', [PeminjamanController::class, 'update'])->name('peminjaman.update');
Route::delete('/peminjaman/destroy/{id}', [PeminjamanController::class, 'destroy'])->name('peminjaman.destroy');
