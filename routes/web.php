<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\VisitorController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\UserDashboardController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\PostinganController;
use App\Http\Controllers\PengajuanPostinganController;

// Halaman Pengunjung
Route::get('/', [VisitorController::class, 'index'])->name('home');

// Halaman & Proses Autentikasi
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Halaman Dashboard Pengguna (Setelah Login)
Route::middleware(['auth'])->prefix('pengguna')->name('pengguna.')->group(function () {

    Route::get('/dashboard', [PostinganController::class, 'beranda'])->name('dashboard');
    Route::get('/postingan', [PostinganController::class, 'saya'])->name('postingan');
    Route::post('/postingan', [PostinganController::class, 'store'])->name('postingan.store');
    Route::get('/notifikasi', [PostinganController::class, 'notifikasi'])->name('notifikasi');

    // Menyimpan laporan kejadian
    Route::post('/laporan-kejadian', [UserDashboardController::class, 'store'])
        ->name('laporan-kejadian.store');

    Route::view('/laporan-kejadian', 'pengguna.laporan-kejadian.index')
        ->name('kejadian');

    Route::view('/direktori-bantuan', 'pengguna.direktori-bantuan.index')->name('direktori');
    Route::view('/laporan-konten', 'pengguna.laporan-konten.index')->name('konten');
});



// Halaman Dashboard Admin
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {

    // Dashboard Admin
    Route::get('/dashboard', [AdminController::class, 'index'])
        ->name('dashboard');

    // Mengelola Akun Pengguna
    Route::get('/pengguna', [AdminController::class, 'pengguna'])
        ->name('pengguna.index');

    // Mengubah Status Akun Pengguna
    Route::put('/pengguna/{id}/status', [AdminController::class, 'ubahStatusPengguna'])
        ->name('pengguna.status');

    Route::get('/pendaftaran', [AdminController::class, 'pendaftaran'])
    ->name('pendaftaran.index');

    Route::put('/pendaftaran/{id}/status', [AdminController::class, 'ubahStatusPendaftaran'])
    ->name('pendaftaran.status');

    Route::get('/kategori', [KategoriController::class, 'index'])
    ->name('kategori.index');

    Route::post('/kategori', [KategoriController::class, 'store'])
        ->name('kategori.store');

    Route::put('/kategori/{id}', [KategoriController::class, 'update'])
        ->name('kategori.update');

    Route::delete('/kategori/{id}', [KategoriController::class, 'destroy'])
        ->name('kategori.destroy');

    Route::get('/postingan', [AdminController::class, 'postingan'])
        ->name('postingan.index');

    Route::get('/komentar', [AdminController::class, 'komentar'])
        ->name('komentar.index');

    Route::get('/laporan-konten', [AdminController::class, 'laporanKonten'])
        ->name('laporan-konten.index');

    Route::get('/laporan-kejadian', [AdminController::class, 'laporanKejadian'])
        ->name('laporan-kejadian.index');

    Route::get('/riwayat-laporan', [AdminController::class, 'riwayatLaporan'])
        ->name('riwayat-laporan.index');

    Route::get('/direktori-bantuan', [AdminController::class, 'direktoriBantuan'])
        ->name('direktori-bantuan.index');

    Route::post('/direktori-bantuan', [AdminController::class, 'tambahDirektoriBantuan'])
        ->name('direktori-bantuan.store');

    Route::get('/direktori-bantuan/{id}/edit', [AdminController::class, 'editDirektoriBantuan'])
        ->name('direktori-bantuan.edit');

    Route::put('/direktori-bantuan/{id}', [AdminController::class, 'updateDirektoriBantuan'])
        ->name('direktori-bantuan.update');

    Route::delete('/direktori-bantuan/{id}', [AdminController::class, 'hapusDirektoriBantuan'])
        ->name('direktori-bantuan.destroy');

    Route::put('/pengajuan-postingan/{id}/setujui', [PengajuanPostinganController::class, 'setujui'])
        ->name('pengajuan.setujui');

    Route::put('/pengajuan-postingan/{id}/tolak', [PengajuanPostinganController::class, 'tolak'])
        ->name('pengajuan.tolak');

    // Chat laporan kejadian (admin & pelapor)
    Route::middleware(['auth'])->group(function () {
        Route::get('/laporan-saya', [\App\Http\Controllers\ChatController::class, 'laporanSaya'])->name('laporan-saya');
        Route::get('/laporan/{id}/chat', [\App\Http\Controllers\ChatController::class, 'show'])->name('chat.show');
        Route::post('/laporan/{id}/chat', [\App\Http\Controllers\ChatController::class, 'kirim'])->name('chat.kirim');
        Route::get('/chat-berkas/{idPesan}', [\App\Http\Controllers\ChatController::class, 'berkas'])->name('chat.berkas');

    
});
});
