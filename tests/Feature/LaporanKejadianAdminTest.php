<?php

namespace Tests\Feature;

use App\Models\DirektoriBantuan;
use App\Models\LaporanKejadian;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class LaporanKejadianAdminTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config([
            'database.default' => 'kejadian_uji',
            'database.connections.kejadian_uji' => [
                'driver' => 'sqlite',
                'database' => ':memory:',
                'prefix' => '',
                'foreign_key_constraints' => true,
            ],
            'session.driver' => 'array',
            'cache.default' => 'array',
        ]);

        DB::statement('CREATE TABLE pengguna (id_pengguna INTEGER PRIMARY KEY, nama TEXT NOT NULL, peran TEXT)');
        DB::statement('CREATE TABLE direktori_bantuan (id_bantuan INTEGER PRIMARY KEY, nama_lembaga TEXT NOT NULL)');
        DB::statement("CREATE TABLE laporan_kejadian (
            id_laporan_kejadian INTEGER PRIMARY KEY AUTOINCREMENT,
            jenis_kegiatan VARCHAR(100) NULL,
            kronologi TEXT NULL,
            tanggal_kejadian DATE NULL,
            tingkat_urgensi TEXT NULL CHECK (tingkat_urgensi IN ('rendah', 'sedang', 'tinggi')),
            catatan_admin TEXT NULL,
            status_laporan TEXT NULL CHECK (status_laporan IN ('menunggu', 'ditinjau', 'dirujuk', 'selesai')),
            dibuat_pada DATETIME NULL,
            direktori_bantuan_id_bantuan INTEGER NULL REFERENCES direktori_bantuan(id_bantuan),
            pengguna_id_pengguna INTEGER NULL REFERENCES pengguna(id_pengguna),
            pengguna_id_pengguna1 INTEGER NOT NULL REFERENCES pengguna(id_pengguna)
        )");

        DB::table('pengguna')->insert([
            ['id_pengguna' => 1, 'nama' => 'Admin Uji', 'peran' => 'admin'],
            ['id_pengguna' => 2, 'nama' => 'Pelapor Uji', 'peran' => 'pengguna'],
            ['id_pengguna' => 3, 'nama' => 'Peninjau Uji', 'peran' => 'admin'],
        ]);
        DB::table('direktori_bantuan')->insert(['id_bantuan' => 1, 'nama_lembaga' => 'Direktori Uji']);

        $admin = User::findOrFail(1);
        $this->actingAs($admin);
    }

    public function test_model_uses_expected_table_key_and_relationships(): void
    {
        $model = new LaporanKejadian;

        $this->assertSame('laporan_kejadian', $model->getTable());
        $this->assertSame('id_laporan_kejadian', $model->getKeyName());
        $this->assertFalse($model->usesTimestamps());
        $this->assertSame('pengguna_id_pengguna1', $model->pelapor()->getForeignKeyName());
        $this->assertSame('pengguna_id_pengguna', $model->peninjau()->getForeignKeyName());
        $this->assertSame('direktori_bantuan_id_bantuan', $model->direktoriBantuan()->getForeignKeyName());
        $this->assertInstanceOf(User::class, $model->pelapor()->getRelated());
        $this->assertInstanceOf(DirektoriBantuan::class, $model->direktoriBantuan()->getRelated());

        $laporan = LaporanKejadian::create([
            'pengguna_id_pengguna1' => 2,
            'pengguna_id_pengguna' => 3,
            'direktori_bantuan_id_bantuan' => 1,
            'tanggal_kejadian' => '2026-12-01',
            'dibuat_pada' => '2026-12-02 10:00:00',
        ])->fresh();

        $this->assertSame(2, $laporan->pelapor->id_pengguna);
        $this->assertSame(3, $laporan->peninjau->id_pengguna);
        $this->assertSame(1, $laporan->direktoriBantuan->id_bantuan);
        $this->assertSame('2026-12-01', $laporan->tanggal_kejadian->toDateString());
        $this->assertSame('2026-12-02 10:00:00', $laporan->dibuat_pada->toDateTimeString());
    }

    public function test_admin_sees_null_status_and_optional_relations_but_not_completed_reports(): void
    {
        DB::table('laporan_kejadian')->insert([
            ['jenis_kegiatan' => 'Laporan Tanpa Status', 'status_laporan' => null, 'pengguna_id_pengguna1' => 2],
            ['jenis_kegiatan' => 'Laporan Selesai Uji', 'status_laporan' => 'selesai', 'pengguna_id_pengguna1' => 2],
            ['jenis_kegiatan' => 'Laporan Ditinjau Uji', 'status_laporan' => 'ditinjau', 'pengguna_id_pengguna1' => 2],
        ]);

        $this->get(route('admin.laporan-kejadian.index'))
            ->assertOk()
            ->assertViewHas('laporan', fn ($laporan) => $laporan->count() === 2)
            ->assertSee('Laporan Tanpa Status')
            ->assertSee('Laporan Ditinjau Uji')
            ->assertSee('Belum ditentukan')
            ->assertSee('Belum tersedia')
            ->assertSee('Pelapor Uji')
            ->assertDontSee('Laporan Selesai Uji');
    }

    public function test_admin_sees_reviewer_and_directory_when_available(): void
    {
        DB::table('laporan_kejadian')->insert([
            'jenis_kegiatan' => 'Laporan Rujukan Uji',
            'status_laporan' => 'dirujuk',
            'tingkat_urgensi' => 'tinggi',
            'tanggal_kejadian' => '2026-12-01',
            'pengguna_id_pengguna1' => 2,
            'pengguna_id_pengguna' => 3,
            'direktori_bantuan_id_bantuan' => 1,
        ]);

        $this->get(route('admin.laporan-kejadian.index'))
            ->assertOk()
            ->assertSee('Peninjau Uji')
            ->assertSee('Direktori Uji')
            ->assertSee('01-12-2026')
            ->assertSee('Tinggi');
    }

    public function test_admin_sees_empty_state_when_no_reports_are_available(): void
    {
        $this->get(route('admin.laporan-kejadian.index'))
            ->assertOk()
            ->assertSee('Belum ada laporan kejadian.');
    }

    public function test_guests_are_redirected_from_incident_report_pages(): void
    {
        $this->app['auth']->forgetGuards();

        foreach (['admin.laporan-kejadian.index', 'admin.riwayat-laporan-kejadian.index'] as $route) {
            $this->get(route($route))->assertRedirect(route('login'));
        }
    }

    public function test_non_admins_cannot_open_incident_report_pages(): void
    {
        $this->actingAs(User::findOrFail(2));

        foreach (['admin.laporan-kejadian.index', 'admin.riwayat-laporan-kejadian.index'] as $route) {
            $this->get(route($route))->assertForbidden();
        }
    }

    public function test_admin_can_open_incident_report_history(): void
    {
        $this->get(route('admin.riwayat-laporan-kejadian.index'))
            ->assertOk()
            ->assertViewIs('admin.riwayat-laporan-kejadian.index')
            ->assertSee('Riwayat Laporan Kejadian');
    }

    public function test_incident_report_history_only_shows_completed_reports(): void
    {
        DB::table('laporan_kejadian')->insert([
            ['jenis_kegiatan' => 'Kejadian Selesai', 'status_laporan' => 'selesai', 'pengguna_id_pengguna1' => 2],
            ['jenis_kegiatan' => 'Kejadian Ditinjau', 'status_laporan' => 'ditinjau', 'pengguna_id_pengguna1' => 2],
            ['jenis_kegiatan' => 'Kejadian Tanpa Status', 'status_laporan' => null, 'pengguna_id_pengguna1' => 2],
        ]);

        $this->get(route('admin.riwayat-laporan-kejadian.index'))
            ->assertOk()
            ->assertSee('Kejadian Selesai')
            ->assertDontSee('Kejadian Ditinjau')
            ->assertDontSee('Kejadian Tanpa Status')
            ->assertViewHas('laporan', fn ($laporan) => $laporan->count() === 1);
    }

    public function test_incident_report_history_shows_related_names(): void
    {
        DB::table('laporan_kejadian')->insert([
            'jenis_kegiatan' => 'Kejadian Riwayat',
            'status_laporan' => 'selesai',
            'pengguna_id_pengguna1' => 2,
            'pengguna_id_pengguna' => 3,
            'direktori_bantuan_id_bantuan' => 1,
        ]);

        $this->get(route('admin.riwayat-laporan-kejadian.index'))
            ->assertOk()
            ->assertSee('Pelapor Uji')
            ->assertSee('Peninjau Uji')
            ->assertSee('Direktori Uji')
            ->assertViewHas('laporan', fn ($laporan) => $laporan->first()->relationLoaded('pelapor')
                && $laporan->first()->relationLoaded('peninjau')
                && $laporan->first()->relationLoaded('direktoriBantuan')
            );
    }

    public function test_incident_report_history_is_ordered_by_creation_time_descending(): void
    {
        DB::table('laporan_kejadian')->insert([
            ['jenis_kegiatan' => 'Kejadian Lama', 'status_laporan' => 'selesai', 'dibuat_pada' => '2026-12-01 09:00:00', 'pengguna_id_pengguna1' => 2],
            ['jenis_kegiatan' => 'Kejadian Terbaru', 'status_laporan' => 'selesai', 'dibuat_pada' => '2026-12-03 09:00:00', 'pengguna_id_pengguna1' => 2],
            ['jenis_kegiatan' => 'Kejadian Tengah', 'status_laporan' => 'selesai', 'dibuat_pada' => '2026-12-02 09:00:00', 'pengguna_id_pengguna1' => 2],
        ]);

        $this->get(route('admin.riwayat-laporan-kejadian.index'))
            ->assertOk()
            ->assertViewHas('laporan', fn ($laporan) => $laporan->pluck('jenis_kegiatan')->all() === [
                'Kejadian Terbaru',
                'Kejadian Tengah',
                'Kejadian Lama',
            ]);
    }

    public function test_incident_report_history_shows_empty_state_without_completed_reports(): void
    {
        DB::table('laporan_kejadian')->insert([
            'jenis_kegiatan' => 'Kejadian Menunggu',
            'status_laporan' => 'menunggu',
            'pengguna_id_pengguna1' => 2,
        ]);

        $this->get(route('admin.riwayat-laporan-kejadian.index'))
            ->assertOk()
            ->assertSee('Belum ada laporan kejadian yang selesai.')
            ->assertDontSee('Kejadian Menunggu');
    }
}
