<?php

namespace Tests\Feature;

use App\Models\Kategori;
use App\Models\Unggahan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PostinganTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private User $penulis;

    private User $pembaca;

    private Kategori $kategori;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        Storage::fake('local');

        $this->admin = $this->buatAkun('admin', 'admin@contoh.test');
        $this->penulis = $this->buatAkun('pengguna', 'penulis@contoh.test');
        $this->pembaca = $this->buatAkun('pengguna', 'pembaca@contoh.test');
        $this->kategori = Kategori::create(['nama_kategori' => 'Cerita']);
    }

    private function buatAkun(string $peran, string $email): User
    {
        return User::create([
            'nama' => 'Akun Uji',
            'email' => $email,
            'kata_sandi' => 'rahasia123',
            'peran' => $peran,
            'status_akun' => 'aktif',
            'dibuat_pada' => now(),
        ]);
    }

    private function buatUnggahan(): Unggahan
    {
        return Unggahan::create([
            'judul' => 'Judul uji',
            'isi' => 'Isi uji',
            'status_moderasi' => 'tampil',
            'dibuat_pada' => now(),
            'pengguna_id_pengguna' => $this->penulis->getKey(),
            'kategori_id_kategori1' => $this->kategori->getKey(),
        ]);
    }

    private function ajukan(array $gambar = []): int
    {
        $this->actingAs($this->penulis)
            ->post(route('pengguna.postingan.store'), ['judul' => 'Pengajuan uji', 'isi' => 'Isi pengajuan', 'gambar' => $gambar])
            ->assertRedirect(route('pengguna.postingan'));

        return (int) DB::table('pengajuan_postingan')->value('id_pengajuan');
    }

    private function butuhGd(): void
    {
        if (! extension_loaded('gd')) {
            $this->markTestSkipped('Ekstensi GD belum aktif.');
        }
    }

    // Membuat postingan

    public function test_postingan_baru_menunggu_persetujuan(): void
    {
        $this->actingAs($this->penulis)->get(route('pengguna.postingan.buat'))->assertOk();
        $this->ajukan();

        $this->assertDatabaseHas('pengajuan_postingan', ['judul' => 'Pengajuan uji', 'status' => 'menunggu']);
        $this->assertDatabaseCount('unggahan', 0);
        $this->get(route('pengguna.postingan'))->assertOk()->assertSee('Pengajuan uji');
    }

    public function test_postingan_tanpa_judul_dan_lebih_dari_empat_gambar_ditolak(): void
    {
        $gambar = array_map(fn ($i) => UploadedFile::fake()->create("g$i.jpg", 10, 'image/jpeg'), range(1, 5));

        $this->actingAs($this->penulis)
            ->post(route('pengguna.postingan.store'), ['isi' => 'Isi', 'gambar' => $gambar])
            ->assertSessionHasErrors(['judul', 'gambar']);
        $this->assertDatabaseCount('pengajuan_postingan', 0);
    }

    public function test_gambar_postingan_disimpan_dan_dibatasi_aksesnya(): void
    {
        $this->butuhGd();
        $this->ajukan([UploadedFile::fake()->image('foto.png', 40, 40)]);
        $gambar = DB::table('gambar_postingan')->first();
        Storage::disk('local')->assertExists($gambar->path);

        $this->get(route('gambar', $gambar->id_gambar))->assertOk();
        $this->actingAs($this->admin)->get(route('gambar', $gambar->id_gambar))->assertOk();
        $this->actingAs($this->pembaca)->get(route('gambar', $gambar->id_gambar))->assertForbidden();
        $this->get(route('gambar', 999))->assertNotFound();
    }

    // Persetujuan oleh admin

    public function test_admin_menyetujui_postingan(): void
    {
        $id = $this->ajukan();
        $this->actingAs($this->admin)->get(route('admin.postingan.index'))->assertOk()->assertSee('Pengajuan uji');

        $this->put(route('admin.pengajuan.setujui', $id), ['kategori_id' => $this->kategori->getKey()])
            ->assertSessionHas('success');

        $this->assertDatabaseHas('unggahan', ['judul' => 'Pengajuan uji', 'status_moderasi' => 'tampil']);
        $this->assertDatabaseHas('notifikasi', ['judul' => 'Postingan disetujui']);
    }

    public function test_persetujuan_tanpa_kategori_ditolak(): void
    {
        $id = $this->ajukan();

        $this->actingAs($this->admin)->put(route('admin.pengajuan.setujui', $id))
            ->assertSessionHasErrors('kategori_id');
        $this->assertDatabaseCount('unggahan', 0);
    }

    public function test_admin_menolak_postingan(): void
    {
        $id = $this->ajukan();

        $this->actingAs($this->admin)
            ->put(route('admin.pengajuan.tolak', $id), ['catatan_admin' => 'Belum sesuai'])
            ->assertSessionHas('success');

        $this->assertDatabaseHas('pengajuan_postingan', ['status' => 'ditolak', 'catatan_admin' => 'Belum sesuai']);
        $this->assertDatabaseHas('notifikasi', ['judul' => 'Postingan ditolak']);
    }

    public function test_pengguna_biasa_tidak_bisa_menyetujui_postingan(): void
    {
        $id = $this->ajukan();

        $this->put(route('admin.pengajuan.setujui', $id), ['kategori_id' => $this->kategori->getKey()])
            ->assertForbidden();
        $this->put(route('admin.pengajuan.tolak', $id))->assertForbidden();
    }

    // Beranda, suka, dan komentar

    public function test_beranda_menampilkan_postingan_dan_pencarian(): void
    {
        $this->buatUnggahan();
        $this->actingAs($this->pembaca);

        $this->get(route('pengguna.dashboard'))->assertOk()->assertSee('Judul uji');
        $this->get(route('pengguna.dashboard', ['q' => 'Judul', 'kategori' => $this->kategori->getKey()]))
            ->assertOk()->assertSee('Judul uji');
    }

    public function test_suka_ditambahkan_lalu_dibatalkan(): void
    {
        $unggahan = $this->buatUnggahan();
        $this->actingAs($this->pembaca);

        $this->post(route('pengguna.suka', $unggahan->getKey()))->assertRedirect();
        $this->assertDatabaseCount('dukungan_unggahan', 1);
        $this->assertDatabaseHas('notifikasi', ['judul' => 'Postingan kamu disukai']);

        $this->post(route('pengguna.suka', $unggahan->getKey()));
        $this->assertDatabaseCount('dukungan_unggahan', 0);
    }

    public function test_komentar_tersimpan_dan_penulis_diberi_notifikasi(): void
    {
        $unggahan = $this->buatUnggahan();
        $this->actingAs($this->pembaca);

        $this->post(route('pengguna.komentar.store', $unggahan->getKey()), ['isi_komentar' => 'Semangat'])
            ->assertSessionHas('success');

        $this->assertDatabaseHas('komentar', ['isi_komentar' => 'Semangat']);
        $this->assertDatabaseHas('notifikasi', ['judul' => 'Komentar baru']);
        $this->get(route('pengguna.dashboard'))->assertSee('Semangat');
    }

    public function test_komentar_kosong_ditolak(): void
    {
        $unggahan = $this->buatUnggahan();

        $this->actingAs($this->pembaca)
            ->post(route('pengguna.komentar.store', $unggahan->getKey()), [])
            ->assertSessionHasErrors('isi_komentar');
    }
}
