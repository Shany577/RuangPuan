<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class PaketDirektoriKategoriTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config([
            'database.default' => 'paket_test',
            'database.connections.paket_test' => [
                'driver' => 'sqlite',
                'database' => ':memory:',
                'prefix' => '',
            ],
            'session.driver' => 'array',
            'cache.default' => 'array',
        ]);

        foreach ([
            'CREATE TABLE direktori_bantuan (id_bantuan INTEGER PRIMARY KEY, nama_lembaga TEXT, deskripsi TEXT, kontak TEXT, alamat TEXT, tautan TEXT, status TEXT)',
            'CREATE TABLE kategori (id_kategori INTEGER PRIMARY KEY, nama_kategori TEXT, deskripsi TEXT)',
            'CREATE TABLE pengguna (id_pengguna INTEGER PRIMARY KEY, nama TEXT)',
            'CREATE TABLE unggahan (id_unggahan INTEGER PRIMARY KEY, judul TEXT, isi TEXT, status_moderasi TEXT, dibuat_pada TEXT, diperbarui_pada TEXT, pengguna_id_pengguna INTEGER, kategori_id_kategori1 INTEGER)',
            'CREATE TABLE komentar (id_komentar INTEGER PRIMARY KEY, isi_komentar TEXT, status_moderasi TEXT, dibuat_pada TEXT, unggahan_id_unggahan INTEGER, pengguna_id_pengguna INTEGER)',
            'CREATE TABLE dukungan_unggahan (id_dukungan INTEGER PRIMARY KEY, unggahan_id_unggahan INTEGER, pengguna_id_pengguna INTEGER, dibuat_pada TEXT)',
            'CREATE TABLE gambar_postingan (id_gambar INTEGER PRIMARY KEY, unggahan_id INTEGER, urutan INTEGER)',
            'CREATE TABLE notifikasi (id_notifikasi INTEGER PRIMARY KEY, pengguna_id INTEGER, sudah_dibaca INTEGER)',
        ] as $statement) {
            DB::statement($statement);
        }

        $admin = new User();
        $admin->id_pengguna = 1;
        $admin->nama = 'Admin Uji';
        $admin->peran = 'admin';
        $this->actingAs($admin);
    }

    public function test_directory_can_be_created_and_updated_with_both_statuses(): void
    {
        $this->post(route('admin.direktori-bantuan.store'), [
            'nama_lembaga' => 'Layanan Nonaktif Uji',
            'status' => 'non aktif',
        ])->assertRedirect(route('admin.direktori-bantuan.index'));
        $this->assertDatabaseHas('direktori_bantuan', ['nama_lembaga' => 'Layanan Nonaktif Uji', 'status' => 'non aktif']);

        $this->post(route('admin.direktori-bantuan.store'), [
            'nama_lembaga' => 'Layanan Uji',
            'status' => 'aktif',
        ])->assertRedirect(route('admin.direktori-bantuan.index'));

        $id = DB::table('direktori_bantuan')->where('nama_lembaga', 'Layanan Uji')->value('id_bantuan');
        $this->assertDatabaseHas('direktori_bantuan', ['id_bantuan' => $id, 'status' => 'aktif']);

        $this->put(route('admin.direktori-bantuan.update', $id), [
            'nama_lembaga' => 'Layanan Uji',
            'status' => 'non aktif',
        ])->assertRedirect(route('admin.direktori-bantuan.index'));

        $this->assertDatabaseHas('direktori_bantuan', ['id_bantuan' => $id, 'status' => 'non aktif']);
        $this->get(route('pengguna.direktori'))->assertDontSee('Layanan Uji');

        $this->put(route('admin.direktori-bantuan.update', $id), [
            'nama_lembaga' => 'Layanan Uji',
            'status' => 'aktif',
        ])->assertRedirect(route('admin.direktori-bantuan.index'));
        $this->get(route('pengguna.direktori'))->assertSee('Layanan Uji');
    }

    public function test_directory_rejects_invalid_status_and_lengths(): void
    {
        $this->from('/admin/direktori-bantuan')->post(route('admin.direktori-bantuan.store'), [
            'nama_lembaga' => str_repeat('a', 101),
            'kontak' => str_repeat('1', 21),
            'status' => 'Aktif',
        ])->assertSessionHasErrors(['nama_lembaga', 'kontak', 'status']);

        $this->assertDatabaseCount('direktori_bantuan', 0);
    }

    public function test_directory_update_rejects_invalid_status_without_changing_the_service(): void
    {
        $id = DB::table('direktori_bantuan')->insertGetId([
            'nama_lembaga' => 'Layanan Uji',
            'status' => 'aktif',
        ]);

        $this->from(route('admin.direktori-bantuan.edit', $id))
            ->put(route('admin.direktori-bantuan.update', $id), [
                'nama_lembaga' => 'Layanan Diubah',
                'status' => 'Tidak Aktif',
            ])
            ->assertSessionHasErrors('status');

        $this->assertDatabaseHas('direktori_bantuan', [
            'id_bantuan' => $id,
            'nama_lembaga' => 'Layanan Uji',
            'status' => 'aktif',
        ]);

        $this->get(route('admin.direktori-bantuan.edit', $id))
            ->assertOk()
            ->assertSee('Nonaktif');
    }

    public function test_admin_comment_page_and_directory_update_route_are_available(): void
    {
        DB::table('pengguna')->insert(['id_pengguna' => 1, 'nama' => 'Penulis Uji']);
        DB::table('komentar')->insert([
            'id_komentar' => 1,
            'isi_komentar' => 'Komentar Uji',
            'status_moderasi' => 'tampil',
            'pengguna_id_pengguna' => 1,
        ]);

        $this->get(route('admin.komentar.index'))
            ->assertOk()
            ->assertSee('Komentar Uji')
            ->assertSee('Penulis Uji');

        $routes = collect(Route::getRoutes()->getRoutes())->filter(
            fn ($route) => $route->getName() === 'admin.direktori-bantuan.update'
        );
        $this->assertCount(1, $routes);
    }

    public function test_duplicate_category_is_rejected_and_existing_name_can_be_edited(): void
    {
        DB::table('kategori')->insert([
            ['id_kategori' => 1, 'nama_kategori' => 'Kesehatan Mental'],
            ['id_kategori' => 2, 'nama_kategori' => 'kesehatan  mental'],
            ['id_kategori' => 3, 'nama_kategori' => 'Pendidikan'],
        ]);

        $this->from('/admin/kategori')->post(route('admin.kategori.store'), [
            'nama_kategori' => '  KESEHATAN   MENTAL  ',
        ])->assertSessionHasErrors('nama_kategori');

        $this->put(route('admin.kategori.update', 1), [
            'nama_kategori' => 'Kesehatan Mental',
            'deskripsi' => 'Deskripsi baru',
        ])->assertSessionHasNoErrors();
        $this->assertDatabaseHas('kategori', ['id_kategori' => 1, 'deskripsi' => 'Deskripsi baru']);

        $this->from('/admin/kategori')->put(route('admin.kategori.update', 1), [
            'nama_kategori' => ' pendidikan ',
        ])->assertSessionHasErrors('nama_kategori');
        $this->assertDatabaseCount('kategori', 3);
    }

    public function test_dashboard_filter_includes_all_ids_with_equivalent_names(): void
    {
        DB::table('kategori')->insert([
            ['id_kategori' => 1, 'nama_kategori' => 'Kesehatan Mental'],
            ['id_kategori' => 2, 'nama_kategori' => 'kesehatan  mental'],
            ['id_kategori' => 3, 'nama_kategori' => 'Pendidikan'],
        ]);
        foreach ([1, 2, 3] as $id) {
            DB::table('unggahan')->insert([
                'id_unggahan' => $id,
                'judul' => 'Postingan '.$id,
                'isi' => 'Isi uji',
                'status_moderasi' => 'tampil',
                'dibuat_pada' => '2026-01-01 10:00:00',
                'kategori_id_kategori1' => $id,
                'pengguna_id_pengguna' => 1,
            ]);
        }

        $this->get(route('pengguna.dashboard', ['kategori' => 2]))
            ->assertOk()
            ->assertViewHas('kategori', fn ($kategori) => $kategori->count() === 2)
            ->assertViewHas('postingan', fn ($postingan) => $postingan->pluck('id_unggahan')->sort()->values()->all() === [1, 2]);
    }
}
