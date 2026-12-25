<?php

namespace Tests\Feature;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class UsulanForeignKeyKategoriTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config([
            'database.default' => 'skema_uji',
            'database.connections.skema_uji' => [
                'driver' => 'sqlite',
                'database' => ':memory:',
                'prefix' => '',
                'foreign_key_constraints' => true,
            ],
        ]);

        DB::statement('CREATE TABLE kategori (id_kategori INTEGER PRIMARY KEY)');
        DB::statement('CREATE TABLE unggahan (id_unggahan INTEGER PRIMARY KEY, kategori_id_kategori1 INTEGER NOT NULL)');
    }

    public function test_adding_category_constraint_preserves_rows_and_enforces_reference(): void
    {
        DB::table('kategori')->insert(['id_kategori' => 1]);
        DB::table('unggahan')->insert(['id_unggahan' => 1, 'kategori_id_kategori1' => 1]);

        Schema::table('unggahan', function (Blueprint $table): void {
            $table->foreign('kategori_id_kategori1', 'ruangpuan_unggahan_kategori_fk')
                ->references('id_kategori')->on('kategori')->restrictOnDelete()->restrictOnUpdate();
        });

        $foreignKey = Schema::getForeignKeys('unggahan')[0];
        $this->assertSame(['kategori_id_kategori1'], $foreignKey['columns']);
        $this->assertSame('kategori', $foreignKey['foreign_table']);
        $this->assertSame(['id_kategori'], $foreignKey['foreign_columns']);
        $this->assertDatabaseHas('unggahan', ['id_unggahan' => 1, 'kategori_id_kategori1' => 1]);

        $this->expectException(\Illuminate\Database\QueryException::class);
        DB::table('unggahan')->insert(['id_unggahan' => 2, 'kategori_id_kategori1' => 99]);
    }

    public function test_sqlite_metadata_cannot_identify_constraint_by_proposed_name(): void
    {
        Schema::table('unggahan', function (Blueprint $table): void {
            $table->foreign('kategori_id_kategori1', 'fk_unggahan_kategori_lama')
                ->references('id_kategori')->on('kategori');
        });

        $foreignKey = Schema::getForeignKeys('unggahan')[0];

        $this->assertNull($foreignKey['name']);
        $this->assertSame(['kategori_id_kategori1'], $foreignKey['columns']);
        $this->assertSame('kategori', $foreignKey['foreign_table']);
        $this->assertSame(['id_kategori'], $foreignKey['foreign_columns']);
    }

    public function test_adding_category_constraint_preserves_other_constraints(): void
    {
        DB::statement('CREATE TABLE pengguna (id_pengguna INTEGER PRIMARY KEY)');
        Schema::table('unggahan', function (Blueprint $table): void {
            $table->unsignedBigInteger('pengguna_id')->nullable();
            $table->foreign('pengguna_id')->references('id_pengguna')->on('pengguna');
        });

        Schema::table('unggahan', function (Blueprint $table): void {
            $table->foreign('kategori_id_kategori1', 'ruangpuan_unggahan_kategori_fk')
                ->references('id_kategori')->on('kategori')->restrictOnDelete()->restrictOnUpdate();
        });

        $foreignKeys = collect(Schema::getForeignKeys('unggahan'))->keyBy('foreign_table');
        $this->assertCount(2, $foreignKeys);
        $this->assertSame(['pengguna_id'], $foreignKeys->get('pengguna')['columns']);
        $this->assertSame(['kategori_id_kategori1'], $foreignKeys->get('kategori')['columns']);
    }
}
