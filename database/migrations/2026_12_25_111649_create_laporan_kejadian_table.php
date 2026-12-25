<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private const REFERENCES = [
        'direktori_bantuan_id_bantuan' => ['direktori_bantuan', 'id_bantuan', true],
        'pengguna_id_pengguna' => ['pengguna', 'id_pengguna', true],
        'pengguna_id_pengguna1' => ['pengguna', 'id_pengguna', false],
    ];

    public function up(): void
    {
        $driver = DB::connection()->getDriverName();

        if (! in_array($driver, ['mysql', 'mariadb', 'sqlite'], true)) {
            throw new RuntimeException('Migration laporan_kejadian hanya mendukung MySQL, MariaDB, dan SQLite.');
        }

        $referenceTypes = [];

        foreach (self::REFERENCES as $column => [$table, $key]) {
            $referenceTypes[$column] = $this->parentKeyIsUnsigned($table, $key, $driver);
        }

        if (Schema::hasTable('laporan_kejadian')) {
            $this->validateExistingTable($referenceTypes, $driver);

            return;
        }

        Schema::create('laporan_kejadian', function (Blueprint $table) use ($referenceTypes): void {
            $table->id('id_laporan_kejadian');
            $table->string('jenis_kegiatan', 100)->nullable();
            $table->text('kronologi')->nullable();
            $table->date('tanggal_kejadian')->nullable();
            $table->enum('tingkat_urgensi', ['rendah', 'sedang', 'tinggi'])->nullable();
            $table->text('catatan_admin')->nullable();
            $table->enum('status_laporan', ['menunggu', 'ditinjau', 'dirujuk', 'selesai'])->nullable();
            $table->dateTime('dibuat_pada')->nullable();

            foreach (self::REFERENCES as $column => [$parent, $key, $nullable]) {
                $definition = $referenceTypes[$column]
                    ? $table->unsignedBigInteger($column)
                    : $table->bigInteger($column);

                if ($nullable) {
                    $definition->nullable();
                }

                $table->foreign($column)->references($key)->on($parent)
                    ->restrictOnDelete()->restrictOnUpdate();
            }
        });
    }

    public function down(): void
    {
        // Tabel mungkin sudah ada sebelum migration ini dijalankan.
    }

    private function parentKeyIsUnsigned(string $table, string $key, string $driver): bool
    {
        if (! Schema::hasTable($table)) {
            throw new RuntimeException("Tabel induk {$table} tidak ditemukan.");
        }

        $columns = collect(Schema::getColumns($table))->keyBy('name');
        $column = $columns->get($key);
        $primary = collect(Schema::getIndexes($table))->firstWhere('primary', true);

        if (! $column || ! $primary || $primary['columns'] !== [$key]) {
            throw new RuntimeException("Primary key {$table}.{$key} tidak sesuai.");
        }

        $type = strtolower($column['type']);

        if ($driver === 'sqlite') {
            if (! in_array($column['type_name'], ['integer', 'bigint'], true)) {
                throw new RuntimeException("Tipe primary key {$table}.{$key} tidak didukung.");
            }

            return false;
        }

        if (! preg_match('/^bigint(?:\(\d+\))?( unsigned)?$/', $type, $matches)) {
            throw new RuntimeException("Tipe primary key {$table}.{$key} harus BIGINT signed atau unsigned.");
        }

        return isset($matches[1]) && $matches[1] === ' unsigned';
    }

    /** @param array<string, bool> $referenceTypes */
    private function validateExistingTable(array $referenceTypes, string $driver): void
    {
        $columns = collect(Schema::getColumns('laporan_kejadian'))->keyBy('name');
        $expected = [
            'id_laporan_kejadian' => ['integer', false],
            'jenis_kegiatan' => ['varchar', true],
            'kronologi' => ['text', true],
            'tanggal_kejadian' => ['date', true],
            'tingkat_urgensi' => ['enum', true],
            'catatan_admin' => ['text', true],
            'status_laporan' => ['enum', true],
            'dibuat_pada' => ['datetime', true],
        ];

        foreach (self::REFERENCES as $column => [, , $nullable]) {
            $expected[$column] = ['integer', $nullable];
        }

        foreach ($expected as $name => [$type, $nullable]) {
            $column = $columns->get($name);
            $allowedTypes = match (true) {
                $type === 'integer' && $driver === 'sqlite' => ['integer', 'bigint'],
                $type === 'integer' => ['bigint'],
                $type === 'enum' && $driver === 'sqlite' => ['varchar', 'text'],
                default => [$type],
            };

            if (! $column || ! in_array($column['type_name'], $allowedTypes, true)
                || ($name !== 'id_laporan_kejadian' && $column['nullable'] !== $nullable)) {
                throw new RuntimeException("Struktur laporan_kejadian tidak sesuai pada kolom {$name}.");
            }

            if ($driver !== 'sqlite' && isset($referenceTypes[$name])) {
                $unsigned = str_contains(strtolower($column['type']), 'unsigned');

                if ($unsigned !== $referenceTypes[$name]) {
                    throw new RuntimeException("Tipe foreign key laporan_kejadian.{$name} tidak sesuai tabel induk.");
                }
            }
        }

        if ($driver !== 'sqlite' && strtolower($columns->get('jenis_kegiatan')['type']) !== 'varchar(100)') {
            throw new RuntimeException('Panjang jenis_kegiatan pada laporan_kejadian tidak sesuai.');
        }

        $enumValues = [
            'tingkat_urgensi' => ['rendah', 'sedang', 'tinggi'],
            'status_laporan' => ['menunggu', 'ditinjau', 'dirujuk', 'selesai'],
        ];

        $sqliteDefinition = $driver === 'sqlite'
            ? str_replace('"', '', (string) DB::scalar(
                "SELECT sql FROM sqlite_master WHERE type = 'table' AND name = ?",
                [DB::connection()->getTablePrefix().'laporan_kejadian']
            ))
            : null;

        foreach ($enumValues as $name => $values) {
            if ($driver === 'sqlite') {
                $pattern = "/check\s*\(\s*{$name}\s+in\s*\(([^)]*)\)\s*\)/i";
                $valid = preg_match($pattern, $sqliteDefinition, $matches) === 1
                    && str_getcsv($matches[1], ',', "'", '\\') === $values;
            } else {
                $expectedType = "enum('".implode("','", $values)."')";
                $valid = strtolower($columns->get($name)['type']) === $expectedType;
            }

            if (! $valid) {
                throw new RuntimeException("Pilihan enum laporan_kejadian.{$name} tidak sesuai.");
            }
        }

        $primary = collect(Schema::getIndexes('laporan_kejadian'))->firstWhere('primary', true);

        if (! $primary || $primary['columns'] !== ['id_laporan_kejadian']
            || ! $columns->get('id_laporan_kejadian')['auto_increment']) {
            throw new RuntimeException('Primary key laporan_kejadian tidak sesuai.');
        }

        $foreignKeys = collect(Schema::getForeignKeys('laporan_kejadian'));

        foreach (self::REFERENCES as $column => [$parent, $key]) {
            $matchingKeys = $foreignKeys->filter(fn (array $foreignKey): bool => $foreignKey['columns'] === [$column]);
            $matches = $matchingKeys->count() === 1 && $matchingKeys->contains(fn (array $foreignKey): bool => ($driver === 'sqlite' || $foreignKey['foreign_schema'] === DB::connection()->getDatabaseName())
                && $foreignKey['foreign_table'] === $parent
                && $foreignKey['foreign_columns'] === [$key]
                && in_array($foreignKey['on_delete'], ['no action', 'restrict'], true)
                && in_array($foreignKey['on_update'], ['no action', 'restrict'], true)
            );

            if (! $matches) {
                throw new RuntimeException("Foreign key laporan_kejadian.{$column} tidak sesuai.");
            }
        }
    }
};
