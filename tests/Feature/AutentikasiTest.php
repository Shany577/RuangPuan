<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class AutentikasiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    private function buatAkun(string $peran = 'pengguna', ?string $status = 'aktif', string $email = 'uji@contoh.test'): User
    {
        return User::create([
            'nama' => 'Akun Uji',
            'email' => $email,
            'kata_sandi' => 'rahasia123',
            'peran' => $peran,
            'status_akun' => $status,
            'dibuat_pada' => now(),
        ]);
    }

    private function dataDaftar(array $ubah = []): array
    {
        return array_merge([
            'nama' => 'Pendaftar Uji',
            'email' => 'baru@contoh.test',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ], $ubah);
    }

    private function masuk(string $email = 'uji@contoh.test', string $sandi = 'rahasia123')
    {
        return $this->from(route('login'))->post(route('login.post'), ['email' => $email, 'password' => $sandi]);
    }

    private function emailTerkirim()
    {
        return Mail::mailer()->getSymfonyTransport()->messages();
    }

    // Registrasi

    public function test_halaman_daftar_dan_login_dapat_dibuka(): void
    {
        $this->get(route('register'))->assertOk();
        $this->get(route('login'))->assertOk();
    }

    public function test_registrasi_valid_membuat_akun_berstatus_menunggu(): void
    {
        $this->post(route('register.post'), $this->dataDaftar())
            ->assertRedirect(route('register'))
            ->assertSessionHas('success');

        $akun = User::where('email', 'baru@contoh.test')->firstOrFail();
        $this->assertSame('menunggu', $akun->status_akun);
        $this->assertSame('pengguna', $akun->peran);
        $this->assertTrue(Hash::check('rahasia123', $akun->kata_sandi));
    }

    public function test_registrasi_menolak_email_yang_sudah_terdaftar(): void
    {
        $this->buatAkun(email: 'baru@contoh.test');

        $this->post(route('register.post'), $this->dataDaftar())->assertSessionHasErrors('email');
        $this->assertDatabaseCount('pengguna', 1);
    }

    public function test_registrasi_menolak_kata_sandi_pendek_atau_tidak_sama(): void
    {
        $this->post(route('register.post'), $this->dataDaftar(['password' => '123', 'password_confirmation' => '123']))
            ->assertSessionHasErrors('password');
        $this->post(route('register.post'), $this->dataDaftar(['password_confirmation' => 'berbeda123']))
            ->assertSessionHasErrors('password');
        $this->assertDatabaseCount('pengguna', 0);
    }

    // Login dan logout

    public function test_admin_diarahkan_ke_dashboard_admin(): void
    {
        $this->buatAkun('admin');

        $this->masuk()->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticated();
    }

    public function test_pengguna_aktif_diarahkan_ke_dashboard_pengguna(): void
    {
        $this->buatAkun();

        $this->masuk()->assertRedirect(route('pengguna.dashboard'));
        $this->assertAuthenticated();
    }

    public function test_akun_menunggu_tidak_bisa_login(): void
    {
        $this->buatAkun(status: 'menunggu');

        $this->masuk()->assertSessionHasErrors(['email' => 'Pendaftaran Anda masih menunggu persetujuan admin.']);
        $this->assertGuest();
    }

    public function test_akun_ditolak_tidak_bisa_login(): void
    {
        $this->buatAkun(status: 'ditolak');

        $this->masuk()->assertSessionHasErrors(['email' => 'Pendaftaran akun Anda ditolak oleh admin.']);
        $this->assertGuest();
    }

    public function test_akun_non_aktif_tidak_bisa_login(): void
    {
        $this->buatAkun(status: 'non aktif');

        $this->masuk()->assertSessionHasErrors(['email' => 'Status akun tidak valid. Silakan hubungi admin.']);
        $this->assertGuest();
    }

    public function test_kata_sandi_salah_ditolak(): void
    {
        $this->buatAkun();

        $this->masuk(sandi: 'salah12345')
            ->assertSessionHasErrors(['email' => 'Email atau kata sandi yang dimasukkan salah.']);
        $this->assertGuest();
    }

    public function test_logout_mengakhiri_sesi(): void
    {
        $this->actingAs($this->buatAkun());

        $this->post(route('logout'))->assertRedirect(route('home'));
        $this->assertGuest();
    }

    // Persetujuan akun

    private function ubahStatus(User $pendaftar, string $status)
    {
        return $this->put(route('admin.pendaftaran.status', $pendaftar->getKey()), ['status_akun' => $status]);
    }

    private function siapkanPersetujuan(): User
    {
        $this->actingAs($this->buatAkun('admin', email: 'admin@contoh.test'));

        return $this->buatAkun(status: 'menunggu');
    }

    public function test_admin_menyetujui_akun_dan_email_terkirim(): void
    {
        $pendaftar = $this->siapkanPersetujuan();
        $this->get(route('admin.pendaftaran.index'))->assertOk();

        $this->ubahStatus($pendaftar, 'aktif')->assertSessionHas('success');

        $this->assertSame('aktif', $pendaftar->fresh()->status_akun);
        $this->assertCount(1, $this->emailTerkirim());
        $pesan = $this->emailTerkirim()->first()->getOriginalMessage();
        $this->assertSame('uji@contoh.test', $pesan->getTo()[0]->getAddress());
        $this->assertSame('Akun RuangPuan kamu sudah aktif', $pesan->getSubject());
    }

    public function test_admin_menolak_akun_dan_email_terkirim(): void
    {
        $pendaftar = $this->siapkanPersetujuan();

        $this->ubahStatus($pendaftar, 'ditolak');

        $this->assertSame('ditolak', $pendaftar->fresh()->status_akun);
        $this->assertSame(
            'Pendaftaran akun RuangPuan ditolak',
            $this->emailTerkirim()->first()->getOriginalMessage()->getSubject()
        );
    }

    public function test_status_tetap_tersimpan_saat_email_gagal(): void
    {
        $pendaftar = $this->siapkanPersetujuan();
        Mail::shouldReceive('raw')->once()->andThrow(new \RuntimeException('SMTP gagal'));

        $this->ubahStatus($pendaftar, 'aktif')
            ->assertSessionHas('success', 'Status pendaftaran berhasil diperbarui, tetapi email ke pendaftar gagal dikirim.');

        $this->assertSame('aktif', $pendaftar->fresh()->status_akun);
    }

    public function test_pengguna_biasa_tidak_bisa_menyetujui_akun(): void
    {
        $pendaftar = $this->buatAkun(status: 'menunggu', email: 'menunggu@contoh.test');
        $this->actingAs($this->buatAkun());

        $this->ubahStatus($pendaftar, 'aktif')->assertForbidden();
        $this->assertSame('menunggu', $pendaftar->fresh()->status_akun);
    }

    public function test_status_tidak_dikenal_dan_akun_yang_sudah_diproses_ditolak(): void
    {
        $pendaftar = $this->siapkanPersetujuan();

        $this->ubahStatus($pendaftar, 'sembarang')->assertSessionHasErrors('status_akun');
        $this->ubahStatus($pendaftar, 'aktif');
        $this->ubahStatus($pendaftar, 'ditolak')->assertNotFound();
    }
}
