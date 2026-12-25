<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_homepage_shows_only_visible_posts_in_the_guest_feed(): void
    {
        config([
            'database.default' => 'homepage_test',
            'database.connections.homepage_test' => [
                'driver' => 'sqlite',
                'database' => ':memory:',
                'prefix' => '',
            ],
        ]);

        DB::statement('CREATE TABLE kategori (id_kategori INTEGER PRIMARY KEY, nama_kategori TEXT)');
        DB::statement('CREATE TABLE pengguna (id_pengguna INTEGER PRIMARY KEY, nama TEXT)');
        DB::statement('CREATE TABLE unggahan (id_unggahan INTEGER PRIMARY KEY, judul TEXT, isi TEXT, status_moderasi TEXT, dibuat_pada TEXT, kategori_id_kategori1 INTEGER)');
        DB::statement('CREATE TABLE komentar (id_komentar INTEGER PRIMARY KEY, isi_komentar TEXT, status_moderasi TEXT, unggahan_id_unggahan INTEGER, pengguna_id_pengguna INTEGER)');

        DB::table('kategori')->insert(['id_kategori' => 1, 'nama_kategori' => 'Kategori Uji']);
        DB::table('pengguna')->insert(['id_pengguna' => 1, 'nama' => 'Anggota Uji']);
        DB::table('unggahan')->insert([
            ['id_unggahan' => 1, 'judul' => 'Postingan Tampil Uji', 'isi' => 'Isi tampil', 'status_moderasi' => 'tampil', 'dibuat_pada' => null, 'kategori_id_kategori1' => 1],
            ['id_unggahan' => 2, 'judul' => 'Postingan Tersembunyi Uji', 'isi' => 'Isi tersembunyi', 'status_moderasi' => 'disembunyikan', 'dibuat_pada' => null, 'kategori_id_kategori1' => 1],
        ]);
        DB::table('komentar')->insert([
            'id_komentar' => 1,
            'isi_komentar' => 'Komentar Tampil Uji',
            'status_moderasi' => 'tampil',
            'unggahan_id_unggahan' => 1,
            'pengguna_id_pengguna' => 1,
        ]);

        $response = $this->get('/');

        $response->assertOk()
            ->assertSee('Postingan Tampil Uji')
            ->assertSee('Kategori Uji')
            ->assertSee('Komentar Tampil Uji')
            ->assertDontSee('Postingan Tersembunyi Uji');
    }
}
