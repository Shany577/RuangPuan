<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\VisitorController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\UserDashboardController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\PostinganController;
use App\Http\Controllers\PengajuanPostinganController;
use App\Http\Controllers\GambarController;
use App\Http\Controllers\KontenController;
use App\Http\Controllers\ChatController;

// Halaman Pengunjung
Route::get('/', [VisitorController::class, 'index'])->name('home');

// Halaman & Proses Autentikasi
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Halaman Dashboard Pengguna
Route::middleware(['auth'])->prefix('pengguna')->name('pengguna.')->group(function () {

     // Beranda & Postingan (dengan persetujuan admin)
    Route::get('/dashboard', [PostinganController::class, 'beranda'])->name('dashboard');
    Route::get('/postingan/buat', [PostinganController::class, 'buat'])->name('postingan.buat');
    Route::get('/postingan', [PostinganController::class, 'saya'])->name('postingan');
    Route::post('/postingan', [PostinganController::class, 'store'])->name('postingan.store');
    Route::get('/notifikasi', [PostinganController::class, 'notifikasi'])->name('notifikasi');

    // Fitur Like
    Route::post('/postingan/{id}/suka', [PostinganController::class, 'suka'])
        ->name('suka');

    // Fitur Komentar
    Route::post('/postingan/{id}/komentar', [UserDashboardController::class, 'storeComment'])
        ->name('komentar.store');

    // Fitur Laporan Kejadian
    Route::view('/laporan-kejadian', 'pengguna.laporan-kejadian.index')
        ->name('kejadian');
    Route::post('/laporan-kejadian', [UserDashboardController::class, 'storeLaporanKejadian'])
        ->name('laporan-kejadian.store');

    // Direktori Bantuan
    Route::get('/direktori-bantuan', [UserDashboardController::class, 'direktoriBantuan'])
        ->name('direktori');

    Route::get('/laporan-konten/cari', [KontenController::class, 'cariKonten'])
    ->name('konten.cari');

    // Laporan Konten
    Route::get('/laporan-konten', [KontenController::class, 'formLapor'])
        ->name('konten');
    Route::post('/laporan-konten', [KontenController::class, 'kirimLaporan'])
        ->name('konten.store');

    // Hapus postingan & komentar milik sendiri
    Route::delete('/postingan/{id}', [KontenController::class, 'hapusPostinganSaya'])
        ->name('postingan.destroy');
    Route::delete('/komentar/{id}', [KontenController::class, 'hapusKomentarSaya'])
        ->name('komentar.destroy');
});

// Halaman Dashboard Admin
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {

    // Dashboard Admin
    Route::get('/dashboard', [AdminController::class, 'index'])
        ->name('dashboard');

    // Mengelola Akun Pengguna
    Route::get('/pengguna', [AdminController::class, 'pengguna'])
        ->name('pengguna.index');

    Route::put('/pengguna/{id}/status', [AdminController::class, 'ubahStatusPengguna'])
        ->name('pengguna.status');

    // Mengelola Pendaftaran
    Route::get('/pendaftaran', [AdminController::class, 'pendaftaran'])
        ->name('pendaftaran.index');

    Route::put('/pendaftaran/{id}/status', [AdminController::class, 'ubahStatusPendaftaran'])
        ->name('pendaftaran.status');

    // Mengelola Kategori
    Route::get('/kategori', [KategoriController::class, 'index'])
        ->name('kategori.index');

    Route::post('/kategori', [KategoriController::class, 'store'])
        ->name('kategori.store');

    Route::put('/kategori/{id}', [KategoriController::class, 'update'])
        ->name('kategori.update');

    Route::delete('/kategori/{id}', [KategoriController::class, 'destroy'])
        ->name('kategori.destroy');

    // Mengelola Postingan
    Route::get('/postingan', [AdminController::class, 'postingan'])
        ->name('postingan.index');

    Route::put('/pengajuan-postingan/{id}/setujui', [PengajuanPostinganController::class, 'setujui'])
        ->name('pengajuan.setujui');

    Route::put('/pengajuan-postingan/{id}/tolak', [PengajuanPostinganController::class, 'tolak'])
        ->name('pengajuan.tolak');

    // Mengelola Komentar
    Route::get('/komentar', [AdminController::class, 'komentar'])
        ->name('komentar.index');

    // Mengelola Laporan Konten
    Route::get('/laporan-konten', [AdminController::class, 'laporanKonten'])
        ->name('laporan-konten.index');
    Route::get('/laporan-konten/{id}', [KontenController::class, 'detailLaporan'])
        ->name('laporan-konten.show');

    // Hapus konten & tutup laporan
    Route::delete('/postingan/{id}', [KontenController::class, 'adminHapusPostingan'])
        ->name('postingan.destroy');
    Route::delete('/komentar/{id}', [KontenController::class, 'adminHapusKomentar'])
        ->name('komentar.destroy');
    Route::put('/laporan-konten/{id}/abaikan', [KontenController::class, 'abaikanLaporan'])
        ->name('laporan-konten.abaikan');

    // Mengelola Laporan Kejadian
    Route::get('/laporan-kejadian', [AdminController::class, 'laporanKejadian'])
        ->name('laporan-kejadian.index');

    // Riwayat Laporan
    Route::get('/riwayat-laporan', [AdminController::class, 'riwayatLaporan'])
        ->name('riwayat-laporan.index');

    Route::get('/riwayat-laporan-kejadian', [AdminController::class, 'riwayatLaporanKejadian'])
        ->name('riwayat-laporan-kejadian.index');

    // Mengelola Direktori Bantuan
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

    // Ubah status / catatan / rujukan laporan kejadian
    Route::put('/laporan-kejadian/{id}/status', [ChatController::class, 'ubahStatus'])
        ->name('laporan-kejadian.status');
});

// Chat laporan kejadian (pelapor & admin), lengkap dengan progres dan lampiran
Route::middleware(['auth'])->group(function () {
    Route::get('/laporan-saya', [ChatController::class, 'laporanSaya'])->name('laporan-saya');
    Route::get('/laporan/{id}/chat', [ChatController::class, 'show'])->name('chat.show');
    Route::post('/laporan/{id}/chat', [ChatController::class, 'kirim'])->name('chat.kirim');
    Route::get('/chat-berkas/{idPesan}', [ChatController::class, 'berkas'])->name('chat.berkas');
});

// Gambar postingan (hanya untuk anggota yang login)
Route::middleware(['auth'])->get('/gambar/{id}', [GambarController::class, 'show'])->name('gambar');
