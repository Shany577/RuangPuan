<?php

namespace Database\Seeders;

use App\Models\DirektoriBantuan;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class SaluranResponsCepatSeeder extends Seeder
{
    public function run(): void
    {
        $nama = 'Saluran Respons Cepat';

        $sudahAda = DirektoriBantuan::query()->get(['nama_lembaga'])
            ->contains(fn (DirektoriBantuan $layanan): bool =>
                Str::lower(Str::squish($layanan->nama_lembaga)) === Str::lower($nama)
            );

        if ($sudahAda) {
            return;
        }

        DirektoriBantuan::create([
            'nama_lembaga' => $nama,
            'deskripsi' => 'Akses cepat informasi darurat saat kamu membutuhkan bantuan segera.',
            'kontak' => null,
            'alamat' => null,
            'tautan' => null,
            'status' => 'aktif',
        ]);
    }
}
