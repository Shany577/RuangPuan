<?php

namespace Tests\Feature;

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use RuntimeException;
use Tests\TestCase;

class LaporanKejadianMigrationTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config([
            'database.default' => 'migration_test',
            'database.connections.migration_test' => [
                'driver' => 'sqlite',
                'database' => ':memory:',
                'prefix' => '',
                'foreign_key_constraints' => true,
            ],
        ]);

        if (DB::connection()->getDriverName() !== 'sqlite' || DB::connection()->getDatabaseName() !== ':memory:') {
            throw new RuntimeException('Pengujian migration memerlukan SQLite in-memory.');
        }

        DB::statement('CREATE TABLE pengguna (id_pengguna INTEGER PRIMARY KEY)');
        DB::statement('CREATE TABLE direktori_bantuan (id_bantuan INTEGER PRIMARY KEY)');
    }

    public function test_creates_table_with_references_and_preserves_it_on_repeat_and_down(): void
    {
        $migration = $this->migration();
        $migration->up();

        DB::table('pengguna')->insert(['id_pengguna' => 1]);
        DB::table('laporan_kejadian')->insert([
            'id_laporan_kejadian' => 1,
            'pengguna_id_pengguna1' => 1,
            'jenis_kegiatan' => 'Kejadian Uji',
        ]);

        $foreignKeys = collect(Schema::getForeignKeys('laporan_kejadian'))->keyBy(fn (array $key) => $key['columns'][0]);
        $this->assertCount(3, $foreignKeys);
        $this->assertSame('pengguna', $foreignKeys['pengguna_id_pengguna1']['foreign_table']);
        $this->assertSame('pengguna', $foreignKeys['pengguna_id_pengguna']['foreign_table']);
        $this->assertSame('direktori_bantuan', $foreignKeys['direktori_bantuan_id_bantuan']['foreign_table']);

        $migration->up();
        $migration->down();

        $this->assertTrue(Schema::hasTable('laporan_kejadian'));
        $this->assertDatabaseHas('laporan_kejadian', ['id_laporan_kejadian' => 1, 'jenis_kegiatan' => 'Kejadian Uji']);
    }

    public function test_existing_incompatible_table_is_preserved_and_rejected(): void
    {
        DB::statement('CREATE TABLE laporan_kejadian (id_laporan_kejadian INTEGER PRIMARY KEY, catatan TEXT)');
        DB::table('laporan_kejadian')->insert(['id_laporan_kejadian' => 1, 'catatan' => 'Data lama']);

        try {
            $this->migration()->up();
            $this->fail('Tabel yang tidak sesuai seharusnya ditolak.');
        } catch (RuntimeException $exception) {
            $this->assertStringContainsString('Struktur laporan_kejadian tidak sesuai', $exception->getMessage());
        }

        $this->assertDatabaseHas('laporan_kejadian', ['id_laporan_kejadian' => 1, 'catatan' => 'Data lama']);
    }

    private function migration(): Migration
    {
        return require database_path('migrations/2026_12_25_111649_create_laporan_kejadian_table.php');
    }
}
