<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class DirektoriBantuanPenggunaTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config([
            'database.default' => 'directory_test',
            'database.connections.directory_test' => [
                'driver' => 'sqlite',
                'database' => ':memory:',
                'prefix' => '',
            ],
            'session.driver' => 'array',
            'cache.default' => 'array',
        ]);

        DB::statement('CREATE TABLE direktori_bantuan (
            id_bantuan INTEGER PRIMARY KEY,
            nama_lembaga VARCHAR(100) NOT NULL,
            deskripsi TEXT,
            kontak VARCHAR(20),
            alamat TEXT,
            tautan VARCHAR(255),
            status VARCHAR(20) NOT NULL
        )');
        DB::statement('CREATE TABLE notifikasi (
            id_notifikasi INTEGER PRIMARY KEY,
            pengguna_id INTEGER,
            sudah_dibaca INTEGER
        )');

        $pengguna = new User();
        $pengguna->id_pengguna = 1;
        $pengguna->nama = 'Pengguna Uji';
        $this->actingAs($pengguna);
    }

    public function test_only_active_services_are_displayed(): void
    {
        DB::table('direktori_bantuan')->insert([
            ['nama_lembaga' => 'Layanan Aktif Uji', 'deskripsi' => 'Deskripsi uji', 'status' => 'aktif'],
            ['nama_lembaga' => 'Layanan Nonaktif Uji', 'deskripsi' => null, 'status' => 'non aktif'],
        ]);

        $this->get(route('pengguna.direktori'))
            ->assertOk()
            ->assertSee('Layanan Aktif Uji')
            ->assertSee('Deskripsi uji')
            ->assertDontSee('Layanan Nonaktif Uji')
            ->assertSee('Informasi kontak belum tersedia.');
    }

    public function test_empty_state_is_displayed_without_active_services(): void
    {
        $this->get(route('pengguna.direktori'))
            ->assertOk()
            ->assertSee('Belum ada layanan bantuan aktif.');
    }
}
