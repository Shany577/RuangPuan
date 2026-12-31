<?php

namespace Tests\Feature;

use App\Models\DirektoriBantuan;
use App\Models\Kategori;
use App\Models\LaporanKejadian;
use App\Models\LaporanKonten;
use App\Models\Unggahan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class AdminKelolaTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->admin = $this->buatAkun('admin', 'admin@contoh.test', 'aktif');
        $this->actingAs($this->admin);
    }

    private function buatAkun(string $peran, string $email, string $status): User
    {
        return User::create([
            'nama' => 'Akun ' . $email,
            'email' => $email,
            'kata_sandi' => 'rahasia123',
            'peran' => $peran,
            'status_akun' => $status,
            'dibuat_pada' => now(),
        ]);
    }

    public function test_admin_membuka_halaman_pengelolaan(): void
    {
        foreach (['dashboard', 'pengguna.index', 'pendaftaran.index', 'komentar.index', 'kategori.index', 'direktori-bantuan.index'] as $halaman) {
            $this->get(route("admin.$halaman"))->assertOk();
        }
    }

    public function test_admin_menonaktifkan_akun(): void
    {
        $akun = $this->buatAkun('pengguna', 'anggota@contoh.test', 'aktif');

        $this->put(route('admin.pengguna.status', $akun->getKey()), ['status_akun' => 'non aktif'])
            ->assertSessionHas('success');

        $this->assertDatabaseHas('pengguna', ['email' => 'anggota@contoh.test', 'status_akun' => 'non aktif']);
    }

    public function test_admin_memproses_pendaftaran(): void
    {
        Mail::fake();

        foreach (['aktif' => 'a@contoh.test', 'ditolak' => 'b@contoh.test'] as $status => $email) {
            $akun = $this->buatAkun('pengguna', $email, 'menunggu');
            $this->put(route('admin.pendaftaran.status', $akun->getKey()), ['status_akun' => $status])
                ->assertSessionHas('success');
            $this->assertDatabaseHas('pengguna', ['email' => $email, 'status_akun' => $status]);
        }
    }

    public function test_admin_mengelola_kategori(): void
    {
        $this->post(route('admin.kategori.store'), ['nama_kategori' => 'Karier'])->assertSessionHas('success');
        $kategori = Kategori::where('nama_kategori', 'Karier')->firstOrFail();

        $this->put(route('admin.kategori.update', $kategori->getKey()), ['nama_kategori' => 'Kerja'])
            ->assertSessionHas('success');
        $this->assertDatabaseHas('kategori', ['nama_kategori' => 'Kerja']);

        $this->delete(route('admin.kategori.destroy', $kategori->getKey()))->assertSessionHas('success');
        $this->assertDatabaseMissing('kategori', ['nama_kategori' => 'Kerja']);
    }

    private function buatPostingan(Kategori $kategori): Unggahan
    {
        return Unggahan::create([
            'judul' => 'Judul uji',
            'isi' => 'Isi uji',
            'status_moderasi' => 'tampil',
            'dibuat_pada' => now(),
            'pengguna_id_pengguna' => $this->admin->getKey(),
            'kategori_id_kategori1' => $kategori->getKey(),
        ]);
    }

    public function test_kategori_yang_masih_dipakai_tidak_bisa_dihapus(): void
    {
        $kategori = Kategori::create(['nama_kategori' => 'Dipakai']);
        $this->buatPostingan($kategori);

        $this->delete(route('admin.kategori.destroy', $kategori->getKey()))
            ->assertSessionHasErrors('kategori');

        $this->assertDatabaseHas('kategori', ['nama_kategori' => 'Dipakai']);
    }

    public function test_dashboard_hanya_menghitung_laporan_yang_belum_selesai(): void
    {
        $postingan = $this->buatPostingan(Kategori::create(['nama_kategori' => 'Cerita']));

        foreach (['menunggu', 'selesai'] as $status) {
            LaporanKonten::create([
                'alasan' => 'Spam',
                'status_laporan' => $status,
                'dibuat_pada' => now(),
                'unggahan_id_unggahan' => $postingan->getKey(),
                'unggahan_pengguna_id_pengguna' => $this->admin->getKey(),
                'pengguna_id_pengguna1' => $this->admin->getKey(),
            ]);
            LaporanKejadian::create([
                'kronologi' => 'Data karangan',
                'status_laporan' => $status,
                'dibuat_pada' => now(),
                'pengguna_id_pengguna1' => $this->admin->getKey(),
            ]);
        }

        $this->get(route('admin.dashboard'))->assertOk()
            ->assertViewHas('jumlahLaporanKonten', 1)
            ->assertViewHas('jumlahLaporanKejadian', 1);
    }

    public function test_admin_mengubah_dan_menghapus_direktori_bantuan(): void
    {
        $this->post(route('admin.direktori-bantuan.store'), ['nama_lembaga' => 'Lembaga Uji', 'status' => 'aktif'])
            ->assertRedirect(route('admin.direktori-bantuan.index'));
        $id = DirektoriBantuan::firstOrFail()->getKey();

        $this->get(route('admin.direktori-bantuan.edit', $id))->assertOk()->assertSee('Lembaga Uji');
        $this->delete(route('admin.direktori-bantuan.destroy', $id))
            ->assertRedirect(route('admin.direktori-bantuan.index'));
        $this->assertDatabaseCount('direktori_bantuan', 0);
    }

    public function test_pengguna_biasa_tidak_bisa_membuka_halaman_admin(): void
    {
        $this->actingAs($this->buatAkun('pengguna', 'biasa@contoh.test', 'aktif'));

        $this->get(route('admin.pengguna.index'))->assertForbidden();
        $this->get(route('admin.kategori.index'))->assertForbidden();
    }
}
