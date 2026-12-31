<?php

namespace App\Http\Controllers;

use App\Models\DirektoriBantuan;
use App\Models\Kategori;
use App\Models\Komentar;
use App\Models\LaporanKejadian;
use App\Models\LaporanKonten;
use App\Models\Unggahan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;

class AdminController extends Controller
{
    // Memastikan hanya admin yang bisa mengakses
    private function pastikanAdmin()
    {
        abort_unless(auth()->user()?->peran === 'admin', 403);
    }

    // Menampilkan daftar akun pengguna
    public function pengguna()
    {
        $this->pastikanAdmin();

        $pengguna = User::where('peran', 'pengguna')
            ->orderBy('dibuat_pada', 'desc')
            ->get();

        return view('admin.pengguna.index', compact('pengguna'));
    }

    // Mengubah status akun pengguna
    public function ubahStatusPengguna(Request $request, $id)
    {
        $this->pastikanAdmin();

        $request->validate([
            'status_akun' => [
                'required',
                Rule::in(['aktif', 'non aktif']),
            ],
        ]);

        $pengguna = User::where('peran', 'pengguna')
            ->findOrFail($id);

        $pengguna->status_akun = $request->status_akun;
        $pengguna->save();

        return back()->with(
            'success',
            'Status akun berhasil diperbarui.'
        );
    }

    public function pendaftaran()
    {
        $this->pastikanAdmin();

        $pendaftaran = User::where('peran', 'pengguna')
            ->where('status_akun', 'menunggu')
            ->orderBy('dibuat_pada', 'desc')
            ->get();

        return view('admin.pendaftaran.index', compact('pendaftaran'));
    }

    public function ubahStatusPendaftaran(Request $request, $id)
    {
        $this->pastikanAdmin();

        $request->validate([
            'status_akun' => [
                'required',
                Rule::in(['aktif', 'ditolak']),
            ],
        ]);

        $pengguna = User::where('peran', 'pengguna')
            ->where('status_akun', 'menunggu')
            ->findOrFail($id);

        $pengguna->status_akun = $request->status_akun;
        $pengguna->save();

        if (! $this->kirimEmailPendaftaran($pengguna)) {
            return back()->with('success', 'Status pendaftaran berhasil diperbarui, tetapi email ke pendaftar gagal dikirim.');
        }

        return back()->with('success', 'Status pendaftaran berhasil diperbarui dan email sudah dikirim ke pendaftar.');
    }

    private function kirimEmailPendaftaran(User $pengguna): bool
    {
        $diterima = $pengguna->status_akun === 'aktif';

        $subjek = $diterima
            ? 'Akun RuangPuan kamu sudah aktif'
            : 'Pendaftaran akun RuangPuan ditolak';

        $isi = "Halo {$pengguna->nama},\n\n" . ($diterima
            ? 'Pendaftaran akunmu sudah disetujui admin. Silakan login di ' . route('login') . '.'
            : 'Mohon maaf, pendaftaran akunmu ditolak oleh admin.')
            . "\n\nSalam,\nTim RuangPuan";

        try {
            Mail::raw($isi, fn ($pesan) => $pesan->to($pengguna->email)->subject($subjek));
        } catch (\Throwable $e) {
            report($e);

            return false;
        }

        return true;
    }

    // Menampilkan daftar postingan
    public function postingan()
    {
        $this->pastikanAdmin();

        $postingan = Unggahan::with(['pengguna', 'kategori'])
            ->orderBy('dibuat_pada', 'desc')
            ->get();

        $pengajuan = DB::table('pengajuan_postingan')
            ->join('pengguna', 'pengguna.id_pengguna', '=', 'pengajuan_postingan.pengguna_id')
            ->where('pengajuan_postingan.status', 'menunggu')
            ->select('pengajuan_postingan.*', 'pengguna.nama')
            ->orderBy('pengajuan_postingan.dibuat_pada')
            ->get();

        $kategori = Kategori::orderBy('nama_kategori')->get();

        return view('admin.postingan.index', compact('postingan', 'pengajuan', 'kategori'));
    }

    public function komentar()
    {
        $this->pastikanAdmin();

        $komentar = Komentar::with(['pengguna', 'unggahan'])
            ->orderByDesc('dibuat_pada')
            ->get();

        return view('admin.komentar.index', compact('komentar'));
    }

    // Menampilkan daftar laporan konten
    public function laporanKonten()
    {
        $this->pastikanAdmin();

        $laporan = LaporanKonten::with([
            'unggahan.pengguna',
            'komentar.pengguna',
            'komentar.unggahan',
            'pelapor',
            'peninjau',
        ])
            ->where('status_laporan', '!=', 'selesai')
            ->orderBy('dibuat_pada', 'desc')
            ->get();

        return view('admin.laporan-konten.index', compact('laporan'));
    }

    // Menampilkan daftar laporan kejadian
    public function laporanKejadian()
    {
        $this->pastikanAdmin();

        $laporan = LaporanKejadian::with([
            'pelapor',
            'peninjau',
            'direktoriBantuan',
        ])
            ->where(function ($query) {
                $query->whereNull('status_laporan')->orWhere('status_laporan', '!=', 'selesai');
            })
            ->orderBy('dibuat_pada', 'desc')
            ->get();

        return view('admin.laporan-kejadian.index', compact('laporan'));
    }

    // Menampilkan riwayat semua laporan
    public function riwayatLaporan()
    {
        $this->pastikanAdmin();

        $konten = LaporanKonten::with([
            'unggahan.pengguna',
            'komentar.pengguna',
            'komentar.unggahan',
            'pelapor',
            'peninjau',
        ])
            ->where('status_laporan', 'selesai')
            ->orderBy('ditinjau_pada', 'desc')
            ->get();

        return view('admin.riwayat-laporan.index', compact('konten'));
    }

    public function riwayatLaporanKejadian()
    {
        $this->pastikanAdmin();

        $laporan = LaporanKejadian::with([
            'pelapor',
            'peninjau',
            'direktoriBantuan',
        ])
            ->where('status_laporan', 'selesai')
            ->orderByDesc('dibuat_pada')
            ->get();

        return view('admin.riwayat-laporan-kejadian.index', compact('laporan'));
    }

    // Menampilkan daftar direktori bantuan
    public function direktoriBantuan()
    {
        $this->pastikanAdmin();

        $bantuan = DirektoriBantuan::orderBy('nama_lembaga', 'asc')->get();

        return view('admin.direktori-bantuan.index', compact('bantuan'));
    }

    // Menambahkan data direktori bantuan
    public function tambahDirektoriBantuan(Request $request)
    {
        $this->pastikanAdmin();

        DirektoriBantuan::create($this->validasiDirektoriBantuan($request));

        return redirect()
            ->route('admin.direktori-bantuan.index')
            ->with('success', 'Data direktori bantuan berhasil ditambahkan.');
    }

    // Menampilkan halaman edit direktori bantuan
    public function editDirektoriBantuan($id)
    {
        $this->pastikanAdmin();

        $bantuan = DirektoriBantuan::findOrFail($id);

        return view('admin.direktori-bantuan.edit', compact('bantuan'));
    }

    // Memperbarui data direktori bantuan
    public function updateDirektoriBantuan(Request $request, $id)
    {
        $this->pastikanAdmin();

        $bantuan = DirektoriBantuan::findOrFail($id);
        $bantuan->update($this->validasiDirektoriBantuan($request));

        return redirect()
            ->route('admin.direktori-bantuan.index')
            ->with('success', 'Data direktori bantuan berhasil diperbarui.');
    }

    // Menghapus data direktori bantuan
    public function hapusDirektoriBantuan($id)
    {
        $this->pastikanAdmin();

        $bantuan = DirektoriBantuan::findOrFail($id);
        $bantuan->delete();

        return redirect()->route('admin.direktori-bantuan.index')
            ->with('success', 'Data direktori bantuan berhasil dihapus.');
    }

    private function validasiDirektoriBantuan(Request $request): array
    {
        return $request->validate([
            'nama_lembaga' => ['required', 'string', 'max:100'],
            'deskripsi' => ['nullable', 'string'],
            'kontak' => ['nullable', 'string', 'max:20'],
            'alamat' => ['nullable', 'string'],
            'tautan' => ['nullable', 'url', 'max:255'],
            'status' => ['required', Rule::in(['aktif', 'non aktif'])],
        ]);
    }

    // Dashboard utama admin
    public function index()
    {
        $this->pastikanAdmin();

        $jumlahPendaftaran = User::where('peran', 'pengguna')
            ->where('status_akun', 'menunggu')
            ->count();

        $jumlahLaporanKonten = LaporanKonten::where('status_laporan', '!=', 'selesai')->count();

        $jumlahLaporanKejadian = LaporanKejadian::where('status_laporan', '!=', 'selesai')->count();

        return view('admin.dashboard', compact(
            'jumlahPendaftaran',
            'jumlahLaporanKonten',
            'jumlahLaporanKejadian'
        ));
    }
}
