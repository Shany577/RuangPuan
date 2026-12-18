<?php

namespace App\Http\Controllers;

use App\Models\Komentar;
use App\Models\LaporanKonten;
use App\Models\Unggahan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

// "Hapus" = status_moderasi 'disembunyikan', supaya bukti laporan tetap ada
class KontenController extends Controller
{
    private function pastikanAdmin()
    {
        abort_unless(Auth::user()?->peran === 'admin', 403);
    }

    // ---------- Pengguna ----------

    public function formLapor(Request $request)
    {
        return view('pengguna.laporan-konten.index', [
            'jenis' => old('jenis', $request->query('jenis', 'postingan')),
            'dipilih' => $request->query('id'),
        ]);
    }
    
    public function detailLaporan($id)
    {
        $this->pastikanAdmin();

        $laporan = LaporanKonten::with([
            'unggahan.pengguna',
            'komentar.pengguna',
            'komentar.unggahan.pengguna',
            'pelapor',
            'peninjau'
        ])->findOrFail($id);

        // Tentukan postingan yang gambarnya akan ditampilkan
        $unggahanId = $laporan->komentar_id_komentar
            ? $laporan->komentar?->unggahan_id_unggahan
            : $laporan->unggahan_id_unggahan;

        // Ambil seluruh gambar postingan
        $gambar = collect();

        if ($unggahanId) {
            $gambar = DB::table('gambar_postingan')
                ->where('unggahan_id', $unggahanId)
                ->get();
        }

        return view('admin.laporan-konten.detail', compact('laporan', 'gambar'));
    }

    public function cariKonten(Request $request)
    {
        $jenis = $request->query('jenis');
        $kataKunci = trim($request->query('q', ''));

        if (!in_array($jenis, ['postingan', 'komentar'])) {
            return response()->json([]);
        }

        if ($jenis === 'postingan') {
            $hasil = Unggahan::with('pengguna')
                ->where('status_moderasi', 'tampil')
                ->where('pengguna_id_pengguna', '!=', Auth::id())
                ->where(function ($query) use ($kataKunci) {
                    $query->where('judul', 'like', "%{$kataKunci}%")
                        ->orWhereHas('pengguna', function ($q) use ($kataKunci) {
                            $q->where('nama', 'like', "%{$kataKunci}%");
                        });
                })
                ->orderByDesc('dibuat_pada')
                ->limit(20)
                ->get()
                ->map(function ($p) {
                    return [
                        'id' => $p->id_unggahan,
                        'judul' => $p->judul,
                        'pemilik' => $p->pengguna->nama ?? 'Anggota',
                        'isi' => Str::limit($p->isi, 120),
                    ];
                });

            return response()->json($hasil);
        }

        $hasil = Komentar::with(['pengguna', 'unggahan'])
            ->where('status_moderasi', 'tampil')
            ->where('pengguna_id_pengguna', '!=', Auth::id())
            ->whereHas('unggahan', function ($q) {
                $q->where('status_moderasi', 'tampil');
            })
            ->where(function ($query) use ($kataKunci) {
                $query->where('isi_komentar', 'like', "%{$kataKunci}%")
                    ->orWhereHas('pengguna', function ($q) use ($kataKunci) {
                        $q->where('nama', 'like', "%{$kataKunci}%");
                    })
                    ->orWhereHas('unggahan', function ($q) use ($kataKunci) {
                        $q->where('judul', 'like', "%{$kataKunci}%");
                    });
            })
            ->orderByDesc('dibuat_pada')
            ->limit(20)
            ->get()
            ->map(function ($k) {
                return [
                    'id' => $k->id_komentar,
                    'judul_postingan' => $k->unggahan->judul ?? 'Postingan tidak ditemukan',
                    'pemilik' => $k->pengguna->nama ?? 'Anggota',
                    'isi' => $k->isi_komentar,
                ];
            });

        return response()->json($hasil);
    }

    public function kirimLaporan(Request $request)
    {
        $data = $request->validate([
            'jenis' => ['required', 'in:postingan,komentar'],
            'unggahan_id' => ['required_if:jenis,postingan', 'nullable', 'integer'],
            'komentar_id' => ['required_if:jenis,komentar', 'nullable', 'integer'],
            'alasan' => ['required', 'string', 'max:100'],
            'keterangan' => ['nullable', 'string', 'max:1000'],
        ], [
            'unggahan_id.required_if' => 'Pilih postingan yang ingin dilaporkan.',
            'komentar_id.required_if' => 'Pilih komentar yang ingin dilaporkan.',
        ]);

        $komentar = null;
        if ($data['jenis'] === 'komentar') {
            $komentar = Komentar::where('status_moderasi', 'tampil')->findOrFail($data['komentar_id']);
        }
        $unggahan = Unggahan::where('status_moderasi', 'tampil')
            ->findOrFail($komentar ? $komentar->unggahan_id_unggahan : $data['unggahan_id']);

        $pemilik = $komentar ? $komentar->pengguna_id_pengguna : $unggahan->pengguna_id_pengguna;
        abort_if((int) $pemilik === (int) Auth::id(), 403);

        $sudahAda = LaporanKonten::where('pengguna_id_pengguna1', Auth::id())
            ->where('unggahan_id_unggahan', $unggahan->id_unggahan)
            ->where('komentar_id_komentar', $komentar?->id_komentar)
            ->where('status_laporan', '!=', 'selesai')
            ->exists();

        if ($sudahAda) {
            return redirect()->route('pengguna.konten')
                ->with('success', 'Konten ini sudah kamu laporkan dan sedang menunggu ditinjau admin.');
        }

        LaporanKonten::create([
            'alasan' => $data['alasan'],
            'keterangan' => $data['keterangan'] ?? null,
            'status_laporan' => 'menunggu',
            'dibuat_pada' => now(),
            'unggahan_id_unggahan' => $unggahan->id_unggahan,
            'unggahan_pengguna_id_pengguna' => $unggahan->pengguna_id_pengguna,
            'komentar_id_komentar' => $komentar?->id_komentar,
            'komentar_unggahan_id_unggahan' => $komentar?->unggahan_id_unggahan,
            'komentar_unggahan_pengguna_id_pengguna' => $komentar?->unggahan_pengguna_id_pengguna,
            'komentar_pengguna_id_pengguna' => $komentar?->pengguna_id_pengguna,
            'pengguna_id_pengguna1' => Auth::id(), // pelapor
        ]);

        return redirect()->route('pengguna.konten')
            ->with('success', 'Laporan terkirim dan akan ditinjau admin.');
    }

    public function hapusPostinganSaya($id)
    {
        $unggahan = Unggahan::findOrFail($id);
        abort_unless((int) $unggahan->pengguna_id_pengguna === (int) Auth::id(), 403);

        $this->sembunyikanPostingan($unggahan);

        return back()->with('success', 'Postingan berhasil dihapus.');
    }

    public function hapusKomentarSaya($id)
    {
        $komentar = Komentar::findOrFail($id);
        abort_unless((int) $komentar->pengguna_id_pengguna === (int) Auth::id(), 403);

        $this->sembunyikanKomentar($komentar);

        return back()->with('success', 'Komentar berhasil dihapus.')
            ->with('komentar_dibuka', $komentar->unggahan_id_unggahan);
    }

    // ---------- Admin ----------

    public function adminHapusPostingan($id)
    {
        $this->pastikanAdmin();

        $unggahan = Unggahan::where('status_moderasi', 'tampil')->findOrFail($id);

        // ambil alasan laporan SEBELUM laporan ditutup
        $alasan = $this->alasanLaporan(
            LaporanKonten::where('unggahan_id_unggahan', $unggahan->id_unggahan)
                ->whereNull('komentar_id_komentar')
        );

        $this->sembunyikanPostingan($unggahan);

        $this->beriTahu(
            $unggahan->pengguna_id_pengguna,
            'Postingan kamu dihapus admin',
            'Postingan "' . Str::limit($unggahan->judul, 50) . '" dihapus karena melanggar aturan komunitas'
                . ($alasan ? ' (alasan laporan: ' . $alasan . ')' : '') . '.'
        );

        return back()->with('success', 'Postingan berhasil dihapus.');
    }

    public function adminHapusKomentar($id)
    {
        $this->pastikanAdmin();

        $komentar = Komentar::where('status_moderasi', 'tampil')->findOrFail($id);

        $alasan = $this->alasanLaporan(
            LaporanKonten::where('komentar_id_komentar', $komentar->id_komentar)
        );

        $this->sembunyikanKomentar($komentar);

        $this->beriTahu(
            $komentar->pengguna_id_pengguna,
            'Komentar kamu dihapus admin',
            'Komentar kamu "' . Str::limit($komentar->isi_komentar, 50) . '" dihapus karena melanggar aturan komunitas'
                . ($alasan ? ' (alasan laporan: ' . $alasan . ')' : '') . '.'
        );

        return back()->with('success', 'Komentar berhasil dihapus.');
    }

    // Laporan ditutup tanpa menghapus konten
    public function abaikanLaporan($id)
    {
        $this->pastikanAdmin();

        $laporan = LaporanKonten::findOrFail($id);

        if ($laporan->status_laporan === 'selesai') {
            return back()->with('success', 'Laporan ini sudah selesai ditinjau.');
        }

        DB::transaction(function () use ($laporan) {
            $laporan->update([
                'status_laporan' => 'selesai',
                'ditinjau_pada' => now(),
                'pengguna_id_pengguna' => Auth::id(),
            ]);

            $this->beriTahu(
                $laporan->pengguna_id_pengguna1,
                'Hasil Peninjauan Laporan Konten',
                'Laporan konten kamu telah ditinjau admin. Setelah pemeriksaan, konten tersebut tidak dihapus karena tidak ditemukan pelanggaran.'
            );
        });

        return back()->with('success', 'Laporan ditutup dan pelapor telah diberi notifikasi.');
    }

    private function alasanLaporan($query): string
    {
        return $query->where('status_laporan', '!=', 'selesai')
            ->pluck('alasan')->filter()->unique()->implode('; ');
    }

    // ---------- Bantuan ----------
    private function beriTahuPelaporLaporan($query, string $pesan): void
    {
        $laporan = $query->where('status_laporan', '!=', 'selesai')->get();

        foreach ($laporan as $item) {
            $this->beriTahu(
                $item->pengguna_id_pengguna1,
                'Hasil Peninjauan Laporan Konten',
                $pesan
            );
        }
    }

    private function sembunyikanPostingan(Unggahan $unggahan): void
    {
        DB::transaction(function () use ($unggahan) {
            $unggahan->update(['status_moderasi' => 'disembunyikan', 'diperbarui_pada' => now()]);

            // supaya "Postingan Saya" tidak lagi menulis "Disetujui"
            DB::table('pengajuan_postingan')
                ->where('pengguna_id', $unggahan->pengguna_id_pengguna)
                ->where('judul', $unggahan->judul)
                ->where('isi', $unggahan->isi)
                ->where('status', 'disetujui')
                ->limit(1)
                ->update(['status' => 'dihapus']);

            $query = LaporanKonten::where(
                'unggahan_id_unggahan',
                $unggahan->id_unggahan
            );

            $this->beriTahuPelaporLaporan(
                $query,
                'Laporan konten kamu telah ditinjau admin. Postingan yang kamu laporkan berhasil dihapus karena melanggar aturan komunitas.'
            );

            $this->tutupLaporan($query);
        });
    }

    private function sembunyikanKomentar(Komentar $komentar): void
    {
        DB::transaction(function () use ($komentar) {
            $komentar->update(['status_moderasi' => 'disembunyikan']);
            $query = LaporanKonten::where(
                'komentar_id_komentar',
                $komentar->id_komentar
            );

            $this->beriTahuPelaporLaporan(
                $query,
                'Laporan konten kamu telah ditinjau admin. Komentar yang kamu laporkan berhasil dihapus karena melanggar aturan komunitas.'
            );

            $this->tutupLaporan($query);
        });
    }

    private function tutupLaporan($query): void
    {
        $isi = ['status_laporan' => 'selesai', 'ditinjau_pada' => now()];
        if (Auth::user()->peran === 'admin') {
            $isi['pengguna_id_pengguna'] = Auth::id(); // peninjau
        }

        $query->where('status_laporan', '!=', 'selesai')->update($isi);
    }

    private function beriTahu($penggunaId, string $judul, string $isi): void
    {
        DB::table('notifikasi')->insert([
            'pengguna_id' => $penggunaId,
            'judul' => $judul,
            'isi' => Str::limit($isi, 250),
            'dibuat_pada' => now(),
        ]);
    }
}