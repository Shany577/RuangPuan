<?php

namespace Tests\Feature;

use App\Models\Kategori;
use App\Models\Komentar;
use App\Models\LaporanKonten;
use App\Models\Unggahan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LaporanKontenTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private User $penulis;

    private User $pelapor;

    private Unggahan $unggahan;

    private Komentar $komentar;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();

        $this->admin = $this->buatAkun('admin', 'admin@contoh.test');
        $this->penulis = $this->buatAkun('pengguna', 'penulis@contoh.test');
        $this->pelapor = $this->buatAkun('pengguna', 'pelapor@contoh.test');

        $this->unggahan = Unggahan::create([
            'judul' => 'Judul dilaporkan',
            'isi' => 'Isi uji',
            'status_moderasi' => 'tampil',
            'dibuat_pada' => now(),
            'pengguna_id_pengguna' => $this->penulis->getKey(),
            'kategori_id_kategori1' => Kategori::create(['nama_kategori' => 'Cerita'])->getKey(),
        ]);
        $this->komentar = Komentar::create([
            'isi_komentar' => 'Komentar dilaporkan',
            'status_moderasi' => 'tampil',
            'dibuat_pada' => now(),
            'unggahan_id_unggahan' => $this->unggahan->getKey(),
            'unggahan_pengguna_id_pengguna' => $this->penulis->getKey(),
            'pengguna_id_pengguna' => $this->penulis->getKey(),
        ]);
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

    private function lapor(string $jenis = 'postingan'): LaporanKonten
    {
        $data = ['jenis' => $jenis, 'alasan' => 'Spam'];
        $data += $jenis === 'postingan'
            ? ['unggahan_id' => $this->unggahan->getKey()]
            : ['komentar_id' => $this->komentar->getKey()];

        $this->actingAs($this->pelapor)->post(route('pengguna.konten.store'), $data)
            ->assertRedirect(route('pengguna.konten'));

        return LaporanKonten::latest('id_laporan_konten')->firstOrFail();
    }

    // Pengguna melapor

    public function test_tombol_lapor_langsung_menampilkan_konten(): void
    {
        $this->actingAs($this->pelapor);

        $this->get(route('pengguna.konten', ['jenis' => 'postingan', 'id' => $this->unggahan->getKey()]))
            ->assertOk()->assertSee('Judul dilaporkan')->assertDontSee('Cari Konten');
        $this->get(route('pengguna.konten', ['jenis' => 'komentar', 'id' => $this->komentar->getKey()]))
            ->assertOk()->assertSee('Komentar dilaporkan');
    }

    public function test_tanpa_konten_pengguna_diarahkan_ke_beranda(): void
    {
        $this->actingAs($this->pelapor)->get(route('pengguna.konten'))
            ->assertOk()->assertSee('Beranda Komunitas')->assertDontSee('Kirim Laporan');

        $this->actingAs($this->penulis)
            ->get(route('pengguna.konten', ['jenis' => 'postingan', 'id' => $this->unggahan->getKey()]))
            ->assertOk()->assertDontSee('Kirim Laporan');
    }

    public function test_laporan_yang_sama_tidak_tersimpan_dua_kali(): void
    {
        $this->lapor();
        $this->lapor();

        $this->assertDatabaseCount('laporan_konten', 1);
    }

    public function test_pengguna_tidak_bisa_melaporkan_miliknya_sendiri(): void
    {
        $this->actingAs($this->penulis)
            ->post(route('pengguna.konten.store'), ['jenis' => 'postingan', 'unggahan_id' => $this->unggahan->getKey(), 'alasan' => 'Spam'])
            ->assertForbidden();
    }

    public function test_laporan_tanpa_alasan_ditolak(): void
    {
        $this->actingAs($this->pelapor)->post(route('pengguna.konten.store'), ['jenis' => 'komentar'])
            ->assertSessionHasErrors(['komentar_id', 'alasan']);
    }

    // Admin meninjau

    public function test_admin_melihat_daftar_dan_detail_laporan(): void
    {
        $laporan = $this->lapor('komentar');
        $this->actingAs($this->admin);

        $this->get(route('admin.laporan-konten.index'))->assertOk()->assertSee('Spam');
        $this->get(route('admin.laporan-konten.show', $laporan->getKey()))->assertOk()->assertSee('Komentar dilaporkan');
    }

    public function test_admin_mengabaikan_laporan(): void
    {
        $laporan = $this->lapor();
        $this->actingAs($this->admin);

        $this->put(route('admin.laporan-konten.abaikan', $laporan->getKey()))->assertSessionHas('success');
        $this->put(route('admin.laporan-konten.abaikan', $laporan->getKey()))->assertSessionHas('success');

        $this->assertDatabaseHas('laporan_konten', ['status_laporan' => 'selesai']);
        $this->assertDatabaseCount('notifikasi', 1);
        $this->get(route('admin.riwayat-laporan.index'))->assertOk()->assertSee('Spam');
    }

    public function test_admin_menghapus_postingan_yang_dilaporkan(): void
    {
        $this->lapor();

        $this->actingAs($this->admin)->delete(route('admin.postingan.destroy', $this->unggahan->getKey()))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('unggahan', ['status_moderasi' => 'disembunyikan']);
        $this->assertDatabaseHas('laporan_konten', ['status_laporan' => 'selesai']);
        $this->assertDatabaseHas('notifikasi', ['judul' => 'Postingan kamu dihapus admin']);
    }

    public function test_admin_menghapus_komentar_yang_dilaporkan(): void
    {
        $this->lapor('komentar');

        $this->actingAs($this->admin)->delete(route('admin.komentar.destroy', $this->komentar->getKey()))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('komentar', ['status_moderasi' => 'disembunyikan']);
        $this->assertDatabaseHas('notifikasi', ['judul' => 'Komentar kamu dihapus admin']);
    }

    // Hapus milik sendiri dan hak akses

    public function test_pemilik_menghapus_komentar_dan_postingannya(): void
    {
        $this->actingAs($this->penulis);

        $this->delete(route('pengguna.komentar.destroy', $this->komentar->getKey()))->assertSessionHas('success');
        $this->delete(route('pengguna.postingan.destroy', $this->unggahan->getKey()))->assertSessionHas('success');

        $this->assertDatabaseHas('komentar', ['status_moderasi' => 'disembunyikan']);
        $this->assertDatabaseHas('unggahan', ['status_moderasi' => 'disembunyikan']);
    }

    public function test_pengguna_lain_tidak_bisa_menghapus_atau_meninjau(): void
    {
        $laporan = $this->lapor();

        $this->delete(route('pengguna.postingan.destroy', $this->unggahan->getKey()))->assertForbidden();
        $this->delete(route('pengguna.komentar.destroy', $this->komentar->getKey()))->assertForbidden();
        $this->delete(route('admin.postingan.destroy', $this->unggahan->getKey()))->assertForbidden();
        $this->put(route('admin.laporan-konten.abaikan', $laporan->getKey()))->assertForbidden();
    }
}
