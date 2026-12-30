<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Sebagian database sudah punya tabel ini dari chat lama.
        if (Schema::hasTable('pesan_laporan')) {
            return;
        }

        Schema::create('pesan_laporan', function (Blueprint $table) {
            $table->id('id_pesan');
            $table->unsignedBigInteger('id_laporan')->index();
            $table->unsignedBigInteger('id_pengirim')->index();
            $table->text('isi')->nullable();
            $table->string('file_path', 255)->nullable();
            $table->string('file_nama', 255)->nullable();
            $table->dateTime('dibuat_pada');
        });
    }

    public function down(): void
    {
        // Sengaja kosong: tabel mungkin sudah berisi pesan sebelum migration ini ada.
    }
};
