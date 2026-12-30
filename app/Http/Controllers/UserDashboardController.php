<?php

namespace App\Http\Controllers;

use App\Models\Unggahan;
use App\Models\Kategori;
use App\Models\Komentar;
use App\Models\DirektoriBantuan;
use App\Models\LaporanKejadian;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class UserDashboardController extends Controller
{
    public function direktoriBantuan()
    {
        $layanan = DirektoriBantuan::where('status', 'aktif')
            ->orderBy('nama_lembaga')
            ->get();

        return view('pengguna.direktori-bantuan.index', compact('layanan'));
    }

    // Menyimpan laporan kejadian (bisa langsung beserta berkas bukti)
    public function storeLaporanKejadian(Request $request)
    {
        $validated = $request->validate([
            'jenis_kegiatan' => 'nullable|string|max:100',
            'kronologi' => 'required|string',
            'tanggal_kejadian' => 'nullable|date',
            'tingkat_urgensi' => 'nullable|in:rendah,sedang,tinggi',
            'berkas' => 'nullable|array|max:5',
            'berkas.*' => ChatController::ATURAN_BERKAS,
        ]);

        $laporan = LaporanKejadian::create([
            'jenis_kegiatan' => $validated['jenis_kegiatan'] ?? null,
            'kronologi' => $validated['kronologi'],
            'tanggal_kejadian' => $validated['tanggal_kejadian'] ?? null,
            'tingkat_urgensi' => $validated['tingkat_urgensi'] ?? null,
            'status_laporan' => 'menunggu',
            'dibuat_pada' => now(),

            // ID pengguna sebagai pelapor
            'pengguna_id_pengguna1' => Auth::id(),

            // Belum ditinjau admin
            'pengguna_id_pengguna' => null,
            'direktori_bantuan_id_bantuan' => null,
        ]);

        // Berkas bukti awal masuk ke percakapan sebagai pesan pertama pelapor
        foreach ($request->file('berkas', []) as $berkas) {
            DB::table('pesan_laporan')->insert([
                'id_laporan' => $laporan->id_laporan_kejadian,
                'id_pengirim' => Auth::id(),
                'isi' => null,
                // disimpan di folder privat, tidak bisa dibuka lewat URL langsung
                'file_path' => $berkas->store('bukti', 'local'),
                'file_nama' => $berkas->getClientOriginalName(),
                'dibuat_pada' => now(),
            ]);
        }

        return redirect()
            ->route('chat.show', $laporan->id_laporan_kejadian)
            ->with('success', 'Laporan kejadian berhasil dikirim. Kamu bisa memantau progres dan berkomunikasi dengan admin di sini.');
    }

    // Menampilkan dashboard dan seluruh postingan
    public function index()
    {
        $unggahan = Unggahan::with([
            'pengguna',
            'kategori',
            'komentar.pengguna'
        ])
            ->where('status_moderasi', 'tampil')
            ->orderBy('dibuat_pada', 'desc')
            ->get();

        // Mengubah data postingan menjadi format JavaScript
        $posts = $unggahan->map(function ($item) {
            return [
                'id' => $item->id_unggahan,
                'author' => $item->pengguna->nama ?? 'Pengguna',
                'isMine' => (int) $item->pengguna_id_pengguna === (int) Auth::id(),
                'title' => $item->judul,
                'category' => $item->kategori->nama_kategori ?? 'Tanpa kategori',
                'time' => $item->dibuat_pada
                    ? \Carbon\Carbon::parse($item->dibuat_pada)->diffForHumans()
                    : '',
                'visibility' => 'Publik',
                'content' => $item->isi ?? '',
                'likes' => 0,
                'liked' => false,

                'comments' => $item->komentar
                    ->where('status_moderasi', 'tampil')
                    ->map(function ($komentar) {
                        return ($komentar->pengguna->nama ?? 'Pengguna')
                            . ': ' . ($komentar->isi_komentar ?? '');
                    })
                    ->values(),

                'showComments' => false,
            ];
        })->values();

        // Mengambil seluruh kategori
        $kategori = Kategori::all();

        // Mengambil direktori bantuan aktif
        $direktoriBantuan = DirektoriBantuan::where('status', 'aktif')
            ->orderBy('nama_lembaga', 'asc')
            ->get();

        return view('pengguna.dashboard', compact(
            'unggahan',
            'kategori',
            'posts',
            'direktoriBantuan'
        ));
    }

    // ==========================================
    // FITUR POSTINGAN PENGGUNA
    // ==========================================

    // Menyimpan postingan baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:100',
            'isi' => 'required|string',
            'kategori_id_kategori1' => 'required|exists:kategori,id_kategori',
        ]);

        Unggahan::create([
            'judul' => $validated['judul'],
            'isi' => $validated['isi'],
            'status_moderasi' => 'tampil',
            'dibuat_pada' => now(),
            'diperbarui_pada' => now(),
            'pengguna_id_pengguna' => Auth::id(),
            'kategori_id_kategori1' => $validated['kategori_id_kategori1'],
        ]);

        return redirect()
            ->route('pengguna.dashboard')
            ->with('success', 'Postingan berhasil dibuat!');
    }

    // Menyimpan komentar pada postingan
    public function storeComment(Request $request, $id)
    {
        $validated = $request->validate([
            'isi_komentar' => 'required|string|max:5000',
        ]);

        // Memastikan postingan tersedia dan tampil
        $unggahan = Unggahan::where('id_unggahan', $id)
            ->where('status_moderasi', 'tampil')
            ->firstOrFail();

        $komentar = Komentar::create([
            'isi_komentar' => $validated['isi_komentar'],
            'status_moderasi' => 'tampil',
            'dibuat_pada' => now(),

            'unggahan_id_unggahan' => $unggahan->id_unggahan,
            'unggahan_pengguna_id_pengguna' => $unggahan->pengguna_id_pengguna,
            'pengguna_id_pengguna' => Auth::id(),
        ]);

        if ((int) $unggahan->pengguna_id_pengguna !== (int) Auth::id()) {
            DB::table('notifikasi')->insert([
                'pengguna_id' => $unggahan->pengguna_id_pengguna,
                'judul' => 'Komentar baru',
                'isi' => (Auth::user()->nama ?? 'Seseorang') . ' mengomentari postingan "' . $unggahan->judul . '": '
                    . Str::limit($komentar->isi_komentar, 120),
                'dibuat_pada' => now(),
            ]);
        }

        return redirect(url()->previous() . '#post-' . $unggahan->id_unggahan)
            ->with('success', 'Komentar berhasil ditambahkan!')
            ->with('komentar_dibuka', $unggahan->id_unggahan);
    }
}
