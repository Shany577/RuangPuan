<?php

namespace App\Http\Controllers;

use App\Models\DirektoriBantuan;
use App\Models\LaporanKejadian;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ChatController extends Controller
{
    // Urutan tahapan progres laporan (dipakai untuk tampilan progres)
    public const TAHAPAN = [
        'menunggu' => 'Laporan diterima',
        'ditinjau' => 'Sedang ditinjau admin',
        'dirujuk'  => 'Dirujuk ke lembaga bantuan',
        'selesai'  => 'Selesai',
    ];

    // Aturan validasi berkas (dipakai juga oleh form laporan awal)
    public const ATURAN_BERKAS = 'file|mimes:jpg,jpeg,png,webp,pdf,doc,docx,mp3,m4a,mp4|max:10240';

    private function adalahAdmin(): bool
    {
        return Auth::user()->peran === 'admin';
    }

    // Hanya admin atau pelapor yang boleh membuka laporan ini
    private function ambilLaporan($id)
    {
        $laporan = LaporanKejadian::with(['pelapor', 'direktoriBantuan'])->findOrFail($id);

        abort_unless(
            $this->adalahAdmin() || $laporan->pengguna_id_pengguna1 == Auth::id(),
            403
        );

        return $laporan;
    }

    private function kirimNotifikasi($penggunaId, string $judul, string $isi, $laporanId): void
    {
        DB::table('notifikasi')->insert([
            'pengguna_id' => $penggunaId,
            'laporan_id' => $laporanId,
            'judul' => $judul,
            'isi' => Str::limit($isi, 250),
            'dibuat_pada' => now(),
        ]);
    }

    // Daftar laporan milik pengguna beserta progresnya
    public function laporanSaya()
    {
        $laporan = LaporanKejadian::where('pengguna_id_pengguna1', Auth::id())
            ->orderByDesc('dibuat_pada')
            ->get();

        $jumlahPesan = DB::table('pesan_laporan')
            ->whereIn('id_laporan', $laporan->pluck('id_laporan_kejadian'))
            ->selectRaw('id_laporan, COUNT(*) as total')
            ->groupBy('id_laporan')
            ->pluck('total', 'id_laporan');

        return view('chat.laporan-saya', [
            'laporan' => $laporan,
            'jumlahPesan' => $jumlahPesan,
            'tahapan' => self::TAHAPAN,
        ]);
    }

    public function show($id)
    {
        $laporan = $this->ambilLaporan($id);

        $pesan = DB::table('pesan_laporan')
            ->join('pengguna', 'pengguna.id_pengguna', '=', 'pesan_laporan.id_pengirim')
            ->where('pesan_laporan.id_laporan', $id)
            ->orderBy('pesan_laporan.id_pesan')
            ->select('pesan_laporan.*', 'pengguna.nama as nama_pengirim', 'pengguna.peran as peran_pengirim')
            ->get();

        $data = [
            'laporan' => $laporan,
            'pesan' => $pesan,
            'tahapan' => self::TAHAPAN,
            'bolehKirim' => $this->adalahAdmin() || $laporan->status_laporan !== 'selesai',
        ];

        if ($this->adalahAdmin()) {
            $data['bantuan'] = DirektoriBantuan::orderBy('nama_lembaga')->get();

            return view('admin.laporan-kejadian.chat', $data);
        }

        return view('chat.show', $data);
    }

    public function kirim(Request $request, $id)
    {
        $laporan = $this->ambilLaporan($id);

        // Laporan yang sudah selesai hanya bisa dibuka kembali oleh admin
        abort_if(
            ! $this->adalahAdmin() && $laporan->status_laporan === 'selesai',
            403,
            'Laporan ini sudah selesai.'
        );

        $request->validate([
            'isi' => 'nullable|required_without:berkas|string|max:2000',
            'berkas' => 'nullable|' . self::ATURAN_BERKAS,
        ]);

        $berkas = $request->file('berkas');

        DB::table('pesan_laporan')->insert([
            'id_laporan' => $id,
            'id_pengirim' => Auth::id(),
            'isi' => $request->isi,
            // disimpan di folder privat, tidak bisa dibuka lewat URL langsung
            'file_path' => $berkas?->store('bukti', 'local'),
            'file_nama' => $berkas?->getClientOriginalName(),
            'dibuat_pada' => now(),
        ]);

        if ($this->adalahAdmin()) {
            $this->tandaiPeninjau($laporan);

            $this->kirimNotifikasi(
                $laporan->pengguna_id_pengguna1,
                'Balasan baru dari admin',
                'Admin membalas laporan kejadian "' . $laporan->jenis_kegiatan . '"'
                    . ($request->isi ? ': ' . $request->isi : '.'),
                $id
            );
        }

        return redirect()->to(route('chat.show', $id) . '#bawah');
    }

    // Admin mengubah status, catatan, dan rujukan laporan
    public function ubahStatus(Request $request, $id)
    {
        abort_unless($this->adalahAdmin(), 403);

        $laporan = $this->ambilLaporan($id);

        $data = $request->validate([
            'status_laporan' => 'required|in:' . implode(',', array_keys(self::TAHAPAN)),
            'catatan_admin' => 'nullable|string|max:2000',
            'direktori_bantuan_id_bantuan' => 'nullable|exists:direktori_bantuan,id_bantuan',
        ]);

        $statusLama = $laporan->status_laporan;
        $catatanLama = $laporan->catatan_admin;
        $bantuanLama = $laporan->direktori_bantuan_id_bantuan;

        $laporan->update([
            'status_laporan' => $data['status_laporan'],
            'catatan_admin' => $data['catatan_admin'] ?? null,
            'direktori_bantuan_id_bantuan' => $data['direktori_bantuan_id_bantuan'] ?? null,
            'pengguna_id_pengguna' => $laporan->pengguna_id_pengguna ?? Auth::id(),
        ]);

        $pesanUpdate = [];

        // Perubahan status
        if ($statusLama !== $data['status_laporan']) {
            $pesanUpdate[] = 'Status laporan diperbarui: '
                . self::TAHAPAN[$data['status_laporan']] . '.';
        }

        // Perubahan catatan admin
        if ($catatanLama !== ($data['catatan_admin'] ?? null)
            && !empty($data['catatan_admin'])) {

            $pesanUpdate[] = 'Catatan admin: '
                . $data['catatan_admin'];
        }

        // Perubahan direktori bantuan
        if ($bantuanLama != ($data['direktori_bantuan_id_bantuan'] ?? null)) {

            $namaBantuan = !empty($data['direktori_bantuan_id_bantuan'])
                ? DirektoriBantuan::find($data['direktori_bantuan_id_bantuan'])?->nama_lembaga
                : null;

            $pesanUpdate[] = $namaBantuan
                ? 'Laporan dirujuk ke: ' . $namaBantuan . '.'
                : 'Rujukan lembaga bantuan diperbarui.';
        }

        // Simpan perubahan ke percakapan dan kirim notifikasi
        if (!empty($pesanUpdate)) {

            $isiPesan = implode("\n\n", $pesanUpdate);

            DB::table('pesan_laporan')->insert([
                'id_laporan' => $id,
                'id_pengirim' => Auth::id(),
                'isi' => $isiPesan,
                'dibuat_pada' => now(),
            ]);

            $this->kirimNotifikasi(
                $laporan->pengguna_id_pengguna1,
                'Progres laporan diperbarui',
                'Laporan "' . $laporan->jenis_kegiatan . '": ' . $isiPesan,
                $id
            );
        }

        return redirect()
            ->to(route('chat.show', $id) . '#bawah')
            ->with('success', 'Update laporan berhasil disimpan dan pengguna telah diberi notifikasi.');
    }


    // Mengisi peninjau saat admin pertama kali menanggapi, dan memindahkan status dari "menunggu"
    private function tandaiPeninjau(LaporanKejadian $laporan): void
    {
        $perubahan = [];

        if (! $laporan->pengguna_id_pengguna) {
            $perubahan['pengguna_id_pengguna'] = Auth::id();
        }

        if ($laporan->status_laporan === 'menunggu') {
            $perubahan['status_laporan'] = 'ditinjau';
        }

        if ($perubahan) {
            $laporan->update($perubahan);
        }
    }

    // Menampilkan / mengunduh berkas lampiran (hanya admin dan pelapor)
    public function berkas(Request $request, $idPesan)
    {
        $pesan = DB::table('pesan_laporan')->where('id_pesan', $idPesan)->first();

        abort_if(! $pesan || ! $pesan->file_path, 404);

        $this->ambilLaporan($pesan->id_laporan);

        abort_unless(Storage::disk('local')->exists($pesan->file_path), 404);

        if ($request->boolean('unduh')) {
            return Storage::disk('local')->download($pesan->file_path, $pesan->file_nama);
        }

        return Storage::disk('local')->response($pesan->file_path, $pesan->file_nama, [
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, max-age=3600',
        ]);
    }
}