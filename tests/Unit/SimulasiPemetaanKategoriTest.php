<?php

namespace Tests\Unit;

use PDO;
use PHPUnit\Framework\TestCase;
use RuntimeException;
use Throwable;

class SimulasiPemetaanKategoriTest extends TestCase
{
    public function test_pemetaan_mempertahankan_unggahan_pengajuan_dan_komentar(): void
    {
        $database = $this->buatDatabase();
        $jumlahAwal = $this->jumlahData($database);
        $pemetaan = [6 => 1, 7 => 2, 8 => 3, 9 => 4, 10 => 5, 11 => 1, 12 => 2, 13 => 3, 14 => 4, 15 => 5];

        $this->simulasikan($database, $pemetaan);

        $this->assertSame($jumlahAwal, $this->jumlahData($database));
        $this->assertSame(5, (int) $database->query('SELECT COUNT(*) FROM kategori')->fetchColumn());
        foreach ([1, 2, 3, 4, 5] as $id) {
            $this->assertSame(3, (int) $database->query("SELECT COUNT(*) FROM unggahan WHERE kategori_id_kategori1 = {$id}")->fetchColumn());
        }
        for ($id = 1; $id <= 15; $id++) {
            $utama = (($id - 1) % 5) + 1;
            $this->assertSame($utama, (int) $database->query("SELECT kategori_id_kategori1 FROM unggahan WHERE id_unggahan = {$id}")->fetchColumn());
            if ($id > 5) {
                $this->assertSame($utama, (int) $database->query("SELECT kategori_id FROM pengajuan_postingan WHERE id_pengajuan = {$id}")->fetchColumn());
            }
        }
        $this->assertSame([6, 15], $database->query('SELECT unggahan_id FROM komentar ORDER BY id_komentar')->fetchAll(PDO::FETCH_COLUMN));
        $this->assertSame([1, 2], $database->query('SELECT komentar_id FROM laporan_konten ORDER BY id_laporan')->fetchAll(PDO::FETCH_COLUMN));
        $this->assertSame(10, (int) $database->query('SELECT COUNT(*) FROM pengajuan_postingan WHERE kategori_id BETWEEN 1 AND 5')->fetchColumn());
        $this->assertSame(1, (int) $database->query('SELECT COUNT(*) FROM pengajuan_postingan WHERE kategori_id IS NULL')->fetchColumn());
        $this->assertSame([], $database->query('PRAGMA foreign_key_check')->fetchAll());
    }

    public function test_pemetaan_berbeda_nama_dibatalkan_seluruhnya(): void
    {
        $database = $this->buatDatabase();
        $jumlahAwal = $this->jumlahData($database);

        try {
            $this->simulasikan($database, [6 => 1, 7 => 1]);
            $this->fail('Pemetaan kategori berbeda nama seharusnya ditolak.');
        } catch (RuntimeException $exception) {
            $this->assertSame('Kategori tujuan tidak sesuai.', $exception->getMessage());
        }

        $this->assertSame($jumlahAwal, $this->jumlahData($database));
        $this->assertSame(15, (int) $database->query('SELECT COUNT(*) FROM kategori')->fetchColumn());
        $this->assertSame(1, (int) $database->query('SELECT COUNT(*) FROM unggahan WHERE kategori_id_kategori1 = 6')->fetchColumn());
        $this->assertSame([], $database->query('PRAGMA foreign_key_check')->fetchAll());
    }

    private function buatDatabase(): PDO
    {
        $database = new PDO('sqlite::memory:', options: [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
        $database->exec('PRAGMA foreign_keys = ON');
        $database->exec('CREATE TABLE kategori (id_kategori INTEGER PRIMARY KEY, nama_kategori TEXT NOT NULL)');
        $database->exec('CREATE TABLE unggahan (id_unggahan INTEGER PRIMARY KEY, kategori_id_kategori1 INTEGER NOT NULL REFERENCES kategori(id_kategori))');
        $database->exec('CREATE TABLE pengajuan_postingan (id_pengajuan INTEGER PRIMARY KEY, kategori_id INTEGER NULL)');
        $database->exec('CREATE TABLE komentar (id_komentar INTEGER PRIMARY KEY, unggahan_id INTEGER NOT NULL REFERENCES unggahan(id_unggahan))');
        $database->exec('CREATE TABLE laporan_konten (id_laporan INTEGER PRIMARY KEY, komentar_id INTEGER NOT NULL REFERENCES komentar(id_komentar))');

        $nama = ['Kesehatan Mental', 'Pendidikan', 'Hukum dan Perlindungan', 'Pemberdayaan Ekonomi', 'Kekerasan terhadap Perempuan'];
        $kategori = $database->prepare('INSERT INTO kategori VALUES (?, ?)');
        $unggahan = $database->prepare('INSERT INTO unggahan VALUES (?, ?)');
        $pengajuan = $database->prepare('INSERT INTO pengajuan_postingan VALUES (?, ?)');
        for ($id = 1; $id <= 15; $id++) {
            $kategori->execute([$id, $nama[($id - 1) % 5]]);
            $unggahan->execute([$id, $id]);
            if ($id > 5) {
                $pengajuan->execute([$id, $id]);
            }
        }
        $pengajuan->execute([16, null]);
        $database->exec('INSERT INTO komentar VALUES (1, 6), (2, 15)');
        $database->exec('INSERT INTO laporan_konten VALUES (1, 1), (2, 2)');

        return $database;
    }

    private function jumlahData(PDO $database): array
    {
        $jumlah = [];
        foreach (['unggahan', 'pengajuan_postingan', 'komentar', 'laporan_konten'] as $tabel) {
            $jumlah[$tabel] = (int) $database->query("SELECT COUNT(*) FROM {$tabel}")->fetchColumn();
        }

        return $jumlah;
    }

    private function simulasikan(PDO $database, array $pemetaan): void
    {
        $database->beginTransaction();
        try {
            $nama = $database->prepare('SELECT nama_kategori FROM kategori WHERE id_kategori = ?');
            $unggahan = $database->prepare('UPDATE unggahan SET kategori_id_kategori1 = ? WHERE kategori_id_kategori1 = ?');
            $pengajuan = $database->prepare('UPDATE pengajuan_postingan SET kategori_id = ? WHERE kategori_id = ?');
            foreach ($pemetaan as $lama => $utama) {
                $nama->execute([$lama]);
                $namaLama = $nama->fetchColumn();
                $nama->execute([$utama]);
                $namaUtama = $nama->fetchColumn();
                if ($lama === $utama || $namaLama === false || $namaLama !== $namaUtama || isset($pemetaan[$utama])) {
                    throw new RuntimeException('Kategori tujuan tidak sesuai.');
                }
                $unggahan->execute([$utama, $lama]);
                $pengajuan->execute([$utama, $lama]);
            }

            $hapus = $database->prepare('DELETE FROM kategori WHERE id_kategori = ? AND NOT EXISTS (SELECT 1 FROM pengajuan_postingan WHERE kategori_id = kategori.id_kategori) AND NOT EXISTS (SELECT 1 FROM unggahan WHERE kategori_id_kategori1 = kategori.id_kategori)');
            foreach (array_keys($pemetaan) as $lama) {
                $hapus->execute([$lama]);
                if ($hapus->rowCount() !== 1) {
                    throw new RuntimeException('Referensi kategori belum selesai dialihkan.');
                }
            }
            $database->commit();
        } catch (Throwable $exception) {
            $database->rollBack();
            throw $exception;
        }
    }
}
