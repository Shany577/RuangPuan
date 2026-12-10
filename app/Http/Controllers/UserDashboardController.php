<?php

namespace App\Http\Controllers;

use App\Models\Unggahan;
use App\Models\Kategori;
use App\Models\Komentar;
use App\Models\DirektoriBantuan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserDashboardController extends Controller
{
    // Menampilkan dashboard dan seluruh postingan
    public function index()
    {
        // Mengambil postingan yang tampil beserta relasinya
        $unggahan = Unggahan::with([
            'pengguna',
            'kategori',
            'komentar.pengguna'
        ])
            ->where('status_moderasi', 'tampil')
            ->orderBy('dibuat_pada', 'desc')
            ->get();

        // Mengubah data postingan menjadi format untuk JavaScript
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

                // Mengambil komentar yang tampil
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

        // Mengambil direktori bantuan yang berstatus aktif
        $direktoriBantuan = DirektoriBantuan::where('status', 'aktif')
            ->orderBy('nama_lembaga', 'asc')
            ->get();

        // Mengirim data ke halaman dashboard pengguna
        return view('pengguna.dashboard', compact(
            'unggahan',
            'kategori',
            'posts',
            'direktoriBantuan'
        ));
    }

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
        // Validasi isi komentar
        $validated = $request->validate([
            'isi_komentar' => 'required|string|max:5000',
        ]);

        // Memastikan postingan tersedia dan berstatus tampil
        $unggahan = Unggahan::where('id_unggahan', $id)
            ->where('status_moderasi', 'tampil')
            ->firstOrFail();

        // Menyimpan komentar ke database
        Komentar::create([
            'isi_komentar' => $validated['isi_komentar'],
            'status_moderasi' => 'tampil',
            'dibuat_pada' => now(),

            // Relasi dengan postingan
            'unggahan_id_unggahan' => $unggahan->id_unggahan,
            'unggahan_pengguna_id_pengguna' => $unggahan->pengguna_id_pengguna,

            // Relasi dengan pengguna yang berkomentar
            'pengguna_id_pengguna' => Auth::id(),
        ]);

        return redirect()
            ->route('pengguna.dashboard')
            ->with('success', 'Komentar berhasil ditambahkan!');
    }
}
