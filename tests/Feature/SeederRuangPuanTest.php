<?php

namespace Tests\Feature;

use Database\Seeders\DatabaseSeeder;
use Database\Seeders\RuangPuanSeeder;
use Database\Seeders\UserSeeder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class SeederRuangPuanTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config([
            'database.default' => 'seeder_test',
            'database.connections' => [
                'seeder_test' => [
                    'driver' => 'sqlite',
                    'database' => ':memory:',
                    'prefix' => '',
                ],
            ],
            'hashing.bcrypt.rounds' => 4,
        ]);

        $connection = DB::connection();

        if ($connection->getDriverName() !== 'sqlite' || $connection->getDatabaseName() !== ':memory:') {
            throw new \RuntimeException('Pengujian seeder memerlukan SQLite in-memory.');
        }

        $schema = $connection->getSchemaBuilder();

        $schema->create('kategori', function (Blueprint $table): void {
            $table->bigIncrements('id_kategori');
            $table->string('nama_kategori', 50);
            $table->text('deskripsi')->nullable();
        });

        $schema->create('pengguna', function (Blueprint $table): void {
            $table->bigIncrements('id_pengguna');
            $table->string('nama', 50);
            $table->string('email', 50)->unique();
            $table->string('kata_sandi', 255);
            $table->enum('peran', ['pengguna', 'admin', 'pengunjung'])->nullable();
            $table->enum('status_akun', ['aktif', 'non aktif', 'menunggu', 'ditolak'])->nullable();
            $table->dateTime('dibuat_pada')->nullable();
            $table->string('foto', 255)->nullable();
        });
    }

    public function test_database_seeder_membuat_kategori_tanpa_akun_demo(): void
    {
        $this->runSeeder(DatabaseSeeder::class);

        $this->assertDatabaseCount('kategori', 5);
        $this->assertDatabaseCount('pengguna', 0);
    }

    public function test_kategori_lama_mempertahankan_id_nama_dan_deskripsi(): void
    {
        DB::table('kategori')->insert([
            'id_kategori' => 41,
            'nama_kategori' => '  KESEHATAN   MENTAL ',
            'deskripsi' => 'Deskripsi lokal',
        ]);

        $this->runSeeder(RuangPuanSeeder::class);

        $this->assertDatabaseHas('kategori', [
            'id_kategori' => 41,
            'nama_kategori' => '  KESEHATAN   MENTAL ',
            'deskripsi' => 'Deskripsi lokal',
        ]);
        $this->assertDatabaseCount('kategori', 5);
    }

    public function test_kategori_tidak_terduplikasi_setelah_seeder_dijalankan_dua_kali(): void
    {
        $this->runSeeder(RuangPuanSeeder::class);
        $before = DB::table('kategori')->orderBy('id_kategori')->get()->toJson();

        $this->runSeeder(RuangPuanSeeder::class);

        $this->assertDatabaseCount('kategori', 5);
        $this->assertSame($before, DB::table('kategori')->orderBy('id_kategori')->get()->toJson());
    }

    public function test_user_seeder_mempertahankan_akun_dengan_email_yang_sudah_ada(): void
    {
        foreach (['admin@ruangpuan.com', 'pengguna@ruangpuan.com'] as $index => $email) {
            DB::table('pengguna')->insert([
                'id_pengguna' => 41 + $index,
                'nama' => 'Akun lokal uji',
                'email' => $email,
                'kata_sandi' => Hash::make('sandi uji lokal'),
                'peran' => 'pengunjung',
                'status_akun' => 'non aktif',
                'dibuat_pada' => '2025-01-01 10:00:00',
                'foto' => 'foto-uji.jpg',
            ]);
        }

        $before = DB::table('pengguna')->orderBy('id_pengguna')->get()->toJson();
        $this->runSeeder(UserSeeder::class);
        $this->runSeeder(UserSeeder::class);

        $this->assertDatabaseCount('pengguna', 2);
        $this->assertSame($before, DB::table('pengguna')->orderBy('id_pengguna')->get()->toJson());
    }

    /**
     * @param  class-string<\Illuminate\Database\Seeder>  $seederClass
     */
    private function runSeeder(string $seederClass): void
    {
        $seeder = $this->app->make($seederClass)->setContainer($this->app);

        Model::unguarded(fn () => $seeder());
    }
}
