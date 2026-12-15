<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PerpusController;
use App\Http\Controllers\AuthController;

// Autentikasi Login & Logout
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Halaman Utama: Langsung Form Peminjaman Buku (Tanpa Login)
Route::get('/', [PerpusController::class, 'showPinjamCepat'])->name('home');
Route::get('/profil', [PerpusController::class, 'showProfil'])->name('profil.perpustakaan');
Route::get('/pengunjung', [PerpusController::class, 'showPengunjung'])->name('pengunjung.index');
Route::post('/pengunjung', [PerpusController::class, 'storePengunjung'])->name('pengunjung.store');

 // Data Kunjungan untuk halaman petugas
 Route::get('/perpus/data-kunjungan', [PerpusController::class, 'dataKunjungan'])->name('perpus.data-kunjungan');
 Route::get('/perpus/laporan-kunjungan', [PerpusController::class, 'laporanKunjungan'])->name('perpus.laporan-kunjungan');

// Dashboard Petugas Perpustakaan
Route::get('/dashboard', [PerpusController::class, 'index'])->name('perpus.index');

// Halaman Khusus Portal Siswa
Route::get('/siswa', [PerpusController::class, 'siswaDashboard'])->name('siswa.dashboard');
Route::post('/siswa/foto', [PerpusController::class, 'updateFotoSiswa'])->name('siswa.foto.update');
Route::post('/siswa/password', [PerpusController::class, 'updatePasswordSiswa'])->name('siswa.password.update');

// Halaman Pure Peminjaman Khusus Jam Pelajaran
Route::get('/pinjam-cepat', [PerpusController::class, 'showPinjamCepat'])->name('pinjam.cepat');
Route::post('/pinjam-cepat', [PerpusController::class, 'storePinjamCepat'])->name('pinjam.cepat.store');

Route::get('/transaksi/{id}', [PerpusController::class, 'showTransaksi'])->name('transaksi.show');

Route::prefix('perpus')->name('perpus.')->group(function () {
    // Anggota / Siswa CRUD
    Route::post('/anggota', [PerpusController::class, 'storeAnggota'])->name('anggota.store');
    Route::put('/anggota/{nis}', [PerpusController::class, 'updateAnggota'])->name('anggota.update');
    Route::delete('/anggota/{nis}', [PerpusController::class, 'destroyAnggota'])->name('anggota.destroy');

    // Petugas CRUD
    Route::post('/petugas', [PerpusController::class, 'storePetugas'])->name('petugas.store');
    Route::put('/petugas/{id}', [PerpusController::class, 'updatePetugas'])->name('petugas.update');
    Route::delete('/petugas/{id}', [PerpusController::class, 'destroyPetugas'])->name('petugas.destroy');

    // Transaksi & Sirkulasi
    Route::post('/transaksi/{id}/kembali', [PerpusController::class, 'kembalikanBuku'])->name('transaksi.kembali');
    Route::get('/laporan/sirkulasi', [PerpusController::class, 'exportLaporanSirkulasi'])->name('laporan.sirkulasi');
    Route::get('/buku/search-ajax', [PerpusController::class, 'searchBukuAjax'])->name('buku.search.ajax');
    Route::post('/buku', [PerpusController::class, 'storeBuku'])->name('buku.store');
    Route::put('/buku/{id}', [PerpusController::class, 'updateBuku'])->name('buku.update');
    Route::delete('/buku/{id}', [PerpusController::class, 'destroyBuku'])->name('buku.destroy');
    Route::post('/transaksi', [PerpusController::class, 'storeTransaksi'])->name('transaksi.store');
    Route::post('/kasus', [PerpusController::class, 'storeKasus'])->name('kasus.store');
    Route::patch('/kasus/{id}/status', [PerpusController::class, 'updateStatusKasus'])->name('kasus.status');
    Route::post('/pengaturan', [PerpusController::class, 'updatePengaturan'])->name('pengaturan.update');
    Route::get('/tahun-anggaran-json', [PerpusController::class, 'tahunAnggaranJson'])->name('tahun-anggaran.json');
    Route::post('/password', [PerpusController::class, 'updatePasswordPetugas'])->name('password.update');
});
