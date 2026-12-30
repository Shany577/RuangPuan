<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('notifikasi', 'laporan_id')) {
            return;
        }

        // Kosong untuk notifikasi yang tidak berhubungan dengan laporan kejadian.
        Schema::table('notifikasi', function (Blueprint $table) {
            $table->unsignedBigInteger('laporan_id')->nullable();
        });
    }

    public function down(): void
    {
        // Sengaja kosong agar data tidak terhapus.
    }
};
