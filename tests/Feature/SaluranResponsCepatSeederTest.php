<?php

namespace Tests\Feature;

use Database\Seeders\SaluranResponsCepatSeeder;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class SaluranResponsCepatSeederTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config([
            'database.default' => 'layanan_uji',
            'database.connections.layanan_uji' => [
                'driver' => 'sqlite',
                'database' => ':memory:',
                'prefix' => '',
            ],
        ]);

        DB::statement('CREATE TABLE direktori_bantuan (
            id_bantuan INTEGER PRIMARY KEY,
            nama_lembaga TEXT NOT NULL,
            deskripsi TEXT NULL,
            kontak TEXT NULL,
            alamat TEXT NULL,
            tautan TEXT NULL,
            status TEXT NOT NULL
        )');
    }

    public function test_menambahkan_layanan_tanpa_mengarang_kontak_dan_tanpa_duplikasi(): void
    {
        $seeder = new SaluranResponsCepatSeeder();

        $seeder->run();
        $seeder->run();

        $this->assertDatabaseCount('direktori_bantuan', 1);
        $this->assertDatabaseHas('direktori_bantuan', [
            'nama_lembaga' => 'Saluran Respons Cepat',
            'deskripsi' => 'Akses cepat informasi darurat saat kamu membutuhkan bantuan segera.',
            'kontak' => null,
            'alamat' => null,
            'tautan' => null,
            'status' => 'aktif',
        ]);
    }

    public function test_layanan_yang_sudah_ada_tidak_diubah(): void
    {
        DB::table('direktori_bantuan')->insert([
            'nama_lembaga' => '  SALURAN  Respons Cepat ',
            'deskripsi' => 'Deskripsi lokal',
            'kontak' => 'Kontak lokal',
            'status' => 'non aktif',
        ]);

        (new SaluranResponsCepatSeeder())->run();

        $this->assertDatabaseCount('direktori_bantuan', 1);
        $this->assertDatabaseHas('direktori_bantuan', [
            'nama_lembaga' => '  SALURAN  Respons Cepat ',
            'deskripsi' => 'Deskripsi lokal',
            'kontak' => 'Kontak lokal',
            'status' => 'non aktif',
        ]);
    }
}
