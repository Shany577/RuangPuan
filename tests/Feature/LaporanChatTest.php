<?php

namespace Tests\Feature;

use App\Models\DirektoriBantuan;
use App\Models\LaporanKejadian;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class LaporanChatTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private User $pelapor;

    private User $oranglain;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        Storage::fake('local');

        $this->admin = $this->buatAkun('admin', 'admin@contoh.test');
        $this->pelapor = $this->buatAkun('pengguna', 'pelapor@contoh.test');
        $this->oranglain = $this->buatAkun('pengguna', 'lain@contoh.test');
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

    private function buatLaporan(string $status = 'menunggu'): LaporanKejadian
    {
        return LaporanKejadian::create([
            'jenis_kegiatan' => 'Kejadian uji',
            'kronologi' => 'Kronologi uji',
            'status_laporan' => $status,
            'dibuat_pada' => now(),
            'pengguna_id_pengguna1' => $this->pelapor->getKey(),
        ]);
    }

    private function berkas(string $nama = 'bukti.pdf'): UploadedFile
    {
        return UploadedFile::fake()->create($nama, 20, 'application/pdf');
    }

    private function kirimPesan(LaporanKejadian $laporan, array $data)
    {
        return $this->post(route('chat.kirim', $laporan->getKey()), $data);
    }

    private function ubahStatus(LaporanKejadian $laporan, array $data)
    {
        return $this->put(route('admin.laporan-kejadian.status', $laporan->getKey()), $data);
    }

    // Membuat laporan kejadian

    public function test_pengguna_mengirim_laporan_beserta_lampiran(): void
    {
        $this->actingAs($this->pelapor)->get(route('pengguna.kejadian'))->assertOk();

        $this->post(route('pengguna.laporan-kejadian.store'), [
            'jenis_kegiatan' => 'Perundungan',
            'kronologi' => 'Terjadi di dekat rumah',
            'tingkat_urgensi' => 'tinggi',
            'berkas' => [$this->berkas()],
        ])->assertRedirect();

        $laporan = LaporanKejadian::firstOrFail();
        $this->assertSame('menunggu', $laporan->status_laporan);
        $this->assertEquals($this->pelapor->getKey(), $laporan->pengguna_id_pengguna1);
        Storage::disk('local')->assertExists(DB::table('pesan_laporan')->value('file_path'));
    }

    public function test_laporan_tanpa_kronologi_ditolak(): void
    {
        $this->actingAs($this->pelapor)
            ->post(route('pengguna.laporan-kejadian.store'), ['jenis_kegiatan' => 'Uji'])
            ->assertSessionHasErrors('kronologi');

        $this->assertDatabaseCount('laporan_kejadian', 0);
    }

    public function test_tamu_tidak_bisa_membuka_chat(): void
    {
        $laporan = $this->buatLaporan();

        $this->get(route('chat.show', $laporan->getKey()))->assertRedirect(route('login'));
    }

    // Membuka chat dan hak akses

    public function test_pelapor_melihat_daftar_dan_chat_laporannya(): void
    {
        $laporan = $this->buatLaporan();
        $this->actingAs($this->pelapor);

        $this->get(route('laporan-saya'))->assertOk()->assertSee('Kronologi uji');
        $this->get(route('chat.show', $laporan->getKey()))->assertOk()->assertSee('Laporan diterima');
    }

    public function test_admin_dapat_membuka_chat_laporan(): void
    {
        $laporan = $this->buatLaporan();

        $this->actingAs($this->admin)->get(route('chat.show', $laporan->getKey()))->assertOk();
    }

    public function test_pengguna_lain_ditolak_membuka_dan_mengirim_pesan(): void
    {
        $laporan = $this->buatLaporan();
        $this->actingAs($this->oranglain);

        $this->get(route('chat.show', $laporan->getKey()))->assertForbidden();
        $this->kirimPesan($laporan, ['isi' => 'menyusup'])->assertForbidden();
        $this->assertDatabaseCount('pesan_laporan', 0);
    }

    // Mengirim pesan

    public function test_pelapor_mengirim_pesan(): void
    {
        $laporan = $this->buatLaporan();

        $this->actingAs($this->pelapor);
        $this->kirimPesan($laporan, ['isi' => 'Halo admin'])->assertRedirect();

        $this->assertDatabaseHas('pesan_laporan', ['isi' => 'Halo admin']);
        $this->assertDatabaseCount('notifikasi', 0);
    }

    public function test_balasan_admin_membuat_notifikasi_dengan_tombol_balas(): void
    {
        $laporan = $this->buatLaporan();

        $this->actingAs($this->admin);
        $this->kirimPesan($laporan, ['isi' => 'Kami tinjau']);

        $this->assertSame('ditinjau', $laporan->fresh()->status_laporan);
        $this->assertDatabaseHas('notifikasi', [
            'pengguna_id' => $this->pelapor->getKey(),
            'laporan_id' => $laporan->getKey(),
            'judul' => 'Balasan baru dari admin',
        ]);
        $this->actingAs($this->pelapor)->get('/pengguna/notifikasi')
            ->assertOk()
            ->assertSee(route('chat.show', $laporan->getKey()) . '#bawah', false);
    }

    public function test_pesan_kosong_ditolak(): void
    {
        $laporan = $this->buatLaporan();

        $this->actingAs($this->pelapor);
        $this->kirimPesan($laporan, [])->assertSessionHasErrors('isi');
    }

    public function test_pelapor_tidak_bisa_mengirim_pesan_pada_laporan_selesai(): void
    {
        $laporan = $this->buatLaporan('selesai');

        $this->actingAs($this->pelapor);
        $this->kirimPesan($laporan, ['isi' => 'Masih ada'])->assertForbidden();
    }

    // Lampiran

    public function test_lampiran_hanya_bisa_dibuka_pelapor_dan_admin(): void
    {
        $laporan = $this->buatLaporan();
        $this->actingAs($this->pelapor);
        $this->kirimPesan($laporan, ['berkas' => $this->berkas()]);
        $alamat = route('chat.berkas', DB::table('pesan_laporan')->value('id_pesan'));

        $this->get($alamat)->assertOk();
        $this->get($alamat . '?unduh=1')->assertDownload('bukti.pdf');
        $this->actingAs($this->admin)->get($alamat)->assertOk();
        $this->actingAs($this->oranglain)->get($alamat)->assertForbidden();
    }

    // Mengubah status

    public function test_admin_merujuk_dan_menyelesaikan_laporan(): void
    {
        $laporan = $this->buatLaporan();
        $bantuan = DirektoriBantuan::create(['nama_lembaga' => 'Lembaga Uji', 'status' => 'aktif']);
        $this->actingAs($this->admin);

        $this->ubahStatus($laporan, [
            'status_laporan' => 'dirujuk',
            'catatan_admin' => 'Silakan hubungi lembaga',
            'direktori_bantuan_id_bantuan' => $bantuan->getKey(),
        ])->assertSessionHas('success');

        $this->assertSame('dirujuk', $laporan->fresh()->status_laporan);
        $this->assertEquals($bantuan->getKey(), $laporan->fresh()->direktori_bantuan_id_bantuan);
        $this->assertStringContainsString('Lembaga Uji', DB::table('pesan_laporan')->value('isi'));

        $this->ubahStatus($laporan, ['status_laporan' => 'selesai']);

        $this->assertSame('selesai', $laporan->fresh()->status_laporan);
        $this->assertDatabaseCount('notifikasi', 2);
    }

    public function test_status_tidak_dikenal_ditolak(): void
    {
        $laporan = $this->buatLaporan();

        $this->actingAs($this->admin);
        $this->ubahStatus($laporan, ['status_laporan' => 'sembarang'])->assertSessionHasErrors('status_laporan');
    }

    public function test_pelapor_tidak_bisa_mengubah_status(): void
    {
        $laporan = $this->buatLaporan();

        $this->actingAs($this->pelapor);
        $this->ubahStatus($laporan, ['status_laporan' => 'selesai'])->assertForbidden();
        $this->assertSame('menunggu', $laporan->fresh()->status_laporan);
    }
}
