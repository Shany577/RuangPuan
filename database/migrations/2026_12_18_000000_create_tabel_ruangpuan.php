<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Semua tabel aplikasi RuangPuan.
// Tabel bawaan Laravel (sessions, cache, jobs) sudah dibuat oleh migrasi 0001_01_01_*.
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengguna', function (Blueprint $table) {
            $table->id('id_pengguna');
            $table->string('nama', 50);
            $table->string('email', 50);
            $table->string('kata_sandi', 255);
            $table->enum('peran', ['pengguna', 'admin', 'pengunjung'])->nullable();
            $table->enum('status_akun', ['aktif', 'non aktif', 'menunggu', 'ditolak'])->nullable();
            $table->dateTime('dibuat_pada')->nullable();
            $table->string('foto', 255)->nullable();
        });

        Schema::create('kategori', function (Blueprint $table) {
            $table->id('id_kategori');
            $table->string('nama_kategori', 50);
            $table->text('deskripsi')->nullable();
        });

        Schema::create('direktori_bantuan', function (Blueprint $table) {
            $table->id('id_bantuan');
            $table->string('nama_lembaga', 100);
            $table->text('deskripsi')->nullable();
            $table->string('kontak', 20)->nullable();
            $table->text('alamat')->nullable();
            $table->string('tautan', 255)->nullable();
            $table->enum('status', ['aktif', 'non aktif'])->default('aktif');
        });

        Schema::create('event', function (Blueprint $table) {
            $table->id('id_event');
            $table->string('nama_event', 50)->nullable();
            $table->text('deskripsi')->nullable();
            $table->dateTime('tanggal_event')->nullable();
            $table->string('lokasi', 100)->nullable();
            $table->string('gambar', 150)->nullable();
            $table->enum('status_event', ['akan datang', 'berlangsung', 'selesai', 'dibatalkan'])->nullable();
            $table->dateTime('dibuat_pada')->nullable();
            $table->unsignedBigInteger('id_admin');
            $table->index('id_admin');
        });

        Schema::create('unggahan', function (Blueprint $table) {
            $table->id('id_unggahan');
            $table->string('judul', 100);
            $table->text('isi')->nullable();
            $table->enum('status_moderasi', ['tampil', 'disembunyikan'])->nullable();
            $table->dateTime('dibuat_pada')->nullable();
            $table->dateTime('diperbarui_pada')->nullable();
            $table->unsignedBigInteger('pengguna_id_pengguna');
            $table->unsignedBigInteger('kategori_id_kategori1');
            $table->index('pengguna_id_pengguna');
            $table->index('kategori_id_kategori1');
        });

        Schema::create('komentar', function (Blueprint $table) {
            $table->id('id_komentar');
            $table->text('isi_komentar')->nullable();
            $table->enum('status_moderasi', ['tampil', 'disembunyikan'])->nullable();
            $table->dateTime('dibuat_pada')->nullable();
            $table->unsignedBigInteger('unggahan_id_unggahan');
            $table->unsignedBigInteger('unggahan_pengguna_id_pengguna');
            $table->unsignedBigInteger('pengguna_id_pengguna');
            $table->index('unggahan_id_unggahan');
            $table->index('pengguna_id_pengguna');
        });

        Schema::create('dukungan_unggahan', function (Blueprint $table) {
            $table->id('id_dukungan');
            $table->dateTime('dibuat_pada')->nullable();
            $table->unsignedBigInteger('unggahan_id_unggahan');
            $table->unsignedBigInteger('unggahan_pengguna_id_pengguna');
            $table->unsignedBigInteger('pengguna_id_pengguna');
            $table->index('unggahan_id_unggahan');
            $table->index('pengguna_id_pengguna');
        });

        Schema::create('pengajuan_postingan', function (Blueprint $table) {
            $table->id('id_pengajuan');
            $table->unsignedBigInteger('pengguna_id');
            $table->string('judul', 100);
            $table->text('isi');
            $table->enum('status', ['menunggu', 'disetujui', 'ditolak', 'dihapus'])->default('menunggu');
            $table->unsignedBigInteger('kategori_id')->nullable();
            $table->string('catatan_admin', 255)->nullable();
            $table->dateTime('dibuat_pada');
            $table->dateTime('ditinjau_pada')->nullable();
            $table->index('pengguna_id');
        });

        Schema::create('gambar_postingan', function (Blueprint $table) {
            $table->id('id_gambar');
            $table->unsignedBigInteger('pengajuan_id');
            $table->unsignedBigInteger('unggahan_id')->nullable();
            $table->string('path', 255);
            $table->tinyInteger('urutan')->default(0);
            $table->dateTime('dibuat_pada');
            $table->index('pengajuan_id');
            $table->index('unggahan_id');
        });

        Schema::create('notifikasi', function (Blueprint $table) {
            $table->id('id_notifikasi');
            $table->unsignedBigInteger('pengguna_id');
            $table->string('judul', 100);
            $table->string('isi', 255);
            $table->boolean('sudah_dibaca')->default(false);
            $table->dateTime('dibuat_pada');
            $table->index('pengguna_id');
        });

        Schema::create('laporan_konten', function (Blueprint $table) {
            $table->id('id_laporan_konten');
            $table->string('alasan', 100)->nullable();
            $table->text('keterangan')->nullable();
            $table->enum('status_laporan', ['menunggu', 'ditinjau', 'selesai'])->default('menunggu');
            $table->dateTime('dibuat_pada')->nullable();
            $table->dateTime('ditinjau_pada')->nullable();

            // postingan yang dilaporkan (untuk laporan komentar, ini postingan induk komentarnya)
            $table->unsignedBigInteger('unggahan_id_unggahan');
            $table->unsignedBigInteger('unggahan_pengguna_id_pengguna');

            // komentar yang dilaporkan (kosong kalau yang dilaporkan postingan)
            $table->unsignedBigInteger('komentar_id_komentar')->nullable();
            $table->unsignedBigInteger('komentar_unggahan_id_unggahan')->nullable();
            $table->unsignedBigInteger('komentar_unggahan_pengguna_id_pengguna')->nullable();
            $table->unsignedBigInteger('komentar_pengguna_id_pengguna')->nullable();

            $table->unsignedBigInteger('pengguna_id_pengguna')->nullable(); // admin peninjau
            $table->unsignedBigInteger('pengguna_id_pengguna1');            // pelapor

            $table->index('unggahan_id_unggahan');
            $table->index('komentar_id_komentar');
            $table->index('pengguna_id_pengguna1');
        });
    }

    public function down(): void
    {
        foreach ([
            'laporan_konten', 'notifikasi', 'gambar_postingan', 'pengajuan_postingan',
            'dukungan_unggahan', 'komentar', 'unggahan', 'event',
            'direktori_bantuan', 'kategori', 'pengguna',
        ] as $tabel) {
            Schema::dropIfExists($tabel);
        }
    }
};