<?php

namespace App\Http\Controllers;

use App\Models\DirektoriBantuan;
use App\Models\Kategori;
use App\Models\Unggahan;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Models\DukunganUnggahan;

class PostinganController extends Controller
{
    // Beranda: hanya postingan yang sudah disetujui admin
    public function beranda(Request $request)
    {
        $semuaKategori = Kategori::orderBy('nama_kategori')->orderBy('id_kategori')->get();
        $kelompokKategori = $semuaKategori->groupBy(
            fn ($kategori) => Kategori::namaTernormalisasi($kategori->nama_kategori)
        );
        $kategori = $kelompokKategori->map(fn ($kelompok) => $kelompok->first())->values();
        $pilihan = $request->filled('kategori') ? $semuaKategori->firstWhere('id_kategori', $request->query('kategori')) : null;
        $kelompokTerpilih = $pilihan ? $kelompokKategori->get(Kategori::namaTernormalisasi($pilihan->nama_kategori)) : collect();
        $kategoriAktif = $kelompokTerpilih->first()?->id_kategori;

        $postingan = Unggahan::with([
        'pengguna',
        'kategori',
        'komentar' => fn ($q) => $q->where('status_moderasi', 'tampil')->orderBy('dibuat_pada'),
        'komentar.pengguna',
        'dukungan' => fn ($q) => $q->orderByDesc('dibuat_pada'),
        'dukungan.pengguna',
    ])
    ->where('status_moderasi', 'tampil')

            ->where('status_moderasi', 'tampil')
            ->when($request->filled('kategori'), fn ($q) => $q->whereIn('kategori_id_kategori1', $kelompokTerpilih->pluck('id_kategori')))
            ->when($request->q, fn ($q, $kata) => $q->where(function ($w) use ($kata) {
                $w->where('judul', 'like', "%{$kata}%")->orWhere('isi', 'like', "%{$kata}%");
            }))
            ->orderByDesc('dibuat_pada')
            ->get();

        $gambar = DB::table('gambar_postingan')
            ->whereIn('unggahan_id', $postingan->pluck('id_unggahan'))
            ->orderBy('urutan')
            ->get()
            ->groupBy('unggahan_id');

        $disukai = DukunganUnggahan::where('pengguna_id_pengguna', Auth::id())
            ->whereIn('unggahan_id_unggahan', $postingan->pluck('id_unggahan'))
            ->pluck('unggahan_id_unggahan')
            ->all();

        return view('pengguna.dashboard', [
            'postingan' => $postingan,
            'gambar' => $gambar,
            'disukai' => $disukai,
            'kategori' => $kategori,
            'kategoriAktif' => $kategoriAktif,
            'total' => Unggahan::where('status_moderasi', 'tampil')->count(),
            'milik' => Unggahan::where('status_moderasi', 'tampil')->where('pengguna_id_pengguna', Auth::id())->count(),
            'layanan' => DirektoriBantuan::where('status', 'aktif')->count(),
        ]);
    }

    // Halaman formulir buat postingan
    public function buat()
    {
        return view('pengguna.postingan.buat');
    }

    // Halaman buat postingan + status pengajuan milik sendiri
    public function saya()
    {
        $pengajuan = DB::table('pengajuan_postingan')
            ->where('pengguna_id', Auth::id())
            ->orderByDesc('id_pengajuan')
            ->get();

        $gambar = DB::table('gambar_postingan')
            ->whereIn('pengajuan_id', $pengajuan->pluck('id_pengajuan'))
            ->orderBy('urutan')
            ->get()
            ->groupBy('pengajuan_id');

        return view('pengguna.postingan.index', compact('pengajuan', 'gambar'));
    }

    // Postingan dikirim sebagai pengajuan, belum tampil sebelum disetujui
    public function store(Request $request)
    {
        $data = $request->validate([
            'judul' => ['required', 'string', 'max:100'],
            'isi' => ['required', 'string', 'max:5000'],
            'gambar' => ['nullable', 'array', 'max:4'],
            'gambar.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ], [
            'gambar.max' => 'Maksimal 4 gambar per postingan.',
            'gambar.*.max' => 'Ukuran tiap gambar maksimal 4 MB.',
            'gambar.*.image' => 'File harus berupa gambar (JPG, PNG, atau WEBP).',
            'gambar.*.mimes' => 'File harus berupa gambar (JPG, PNG, atau WEBP).',
        ]);

        // Proses semua gambar dulu, supaya kalau ada yang gagal tidak ada data setengah jadi
        $tersimpan = [];
        foreach ($request->file('gambar', []) as $berkas) {
            $path = $this->simpanGambar($berkas);

            if (! $path) {
                foreach ($tersimpan as $p) {
                    Storage::disk('local')->delete($p);
                }
                return back()->withInput()->withErrors(['gambar' => 'Salah satu gambar tidak bisa diproses. Coba gambar lain.']);
            }

            $tersimpan[] = $path;
        }

        DB::transaction(function () use ($data, $tersimpan) {
            $id = DB::table('pengajuan_postingan')->insertGetId([
                'pengguna_id' => Auth::id(),
                'judul' => $data['judul'],
                'isi' => $data['isi'],
                'status' => 'menunggu',
                'dibuat_pada' => now(),
            ], 'id_pengajuan');

            foreach ($tersimpan as $urutan => $path) {
                DB::table('gambar_postingan')->insert([
                    'pengajuan_id' => $id,
                    'path' => $path,
                    'urutan' => $urutan,
                    'dibuat_pada' => now(),
                ]);
            }
        });

        return redirect()->route('pengguna.postingan')
            ->with('success', 'Postingan terkirim dan menunggu persetujuan admin.');
    }

    public function suka($id)
    {
        $unggahan = Unggahan::where('id_unggahan', $id)
            ->where('status_moderasi', 'tampil')
            ->firstOrFail();

        $baruSuka = DB::transaction(function () use ($unggahan) {
            Unggahan::where('id_unggahan', $unggahan->id_unggahan)->lockForUpdate()->first();

            $sudah = DukunganUnggahan::where('unggahan_id_unggahan', $unggahan->id_unggahan)
                ->where('pengguna_id_pengguna', Auth::id());

            if ($sudah->exists()) {
                $sudah->delete();
                return false;
            }

            DukunganUnggahan::create([
                'dibuat_pada' => now(),
                'unggahan_id_unggahan' => $unggahan->id_unggahan,
                'unggahan_pengguna_id_pengguna' => $unggahan->pengguna_id_pengguna,
                'pengguna_id_pengguna' => Auth::id(),
            ]);

            return true;
        });

        if ($baruSuka && (int) $unggahan->pengguna_id_pengguna !== (int) Auth::id()) {
            DB::table('notifikasi')->insert([
                'pengguna_id' => $unggahan->pengguna_id_pengguna,
                'judul' => 'Postingan kamu disukai',
                'isi' => (Auth::user()->nama ?? 'Seseorang') . ' menyukai postingan "' . $unggahan->judul . '".',
                'dibuat_pada' => now(),
            ]);
        }

        return redirect(url()->previous() . '#post-' . $unggahan->id_unggahan);
    }

    // Kecilkan, putar sesuai arah foto, dan simpan ulang sebagai JPEG.
    // Menyimpan ulang otomatis menghapus data tersembunyi foto (EXIF) seperti lokasi GPS.
    private function simpanGambar(UploadedFile $berkas): ?string
    {
        $sumber = @imagecreatefromstring(file_get_contents($berkas->getRealPath()));
        if (! $sumber) {
            return null;
        }

        if (function_exists('exif_read_data') && in_array($berkas->getMimeType(), ['image/jpeg', 'image/jpg'])) {
            $exif = @exif_read_data($berkas->getRealPath());
            $putar = [3 => 180, 6 => -90, 8 => 90][$exif['Orientation'] ?? 1] ?? 0;
            if ($putar) {
                $sumber = imagerotate($sumber, $putar, 0);
            }
        }

        $lebar = imagesx($sumber);
        $tinggi = imagesy($sumber);
        $skala = min(1, 1600 / max($lebar, $tinggi));
        $baru = imagecreatetruecolor((int) ($lebar * $skala), (int) ($tinggi * $skala));
        imagefill($baru, 0, 0, imagecolorallocate($baru, 255, 255, 255));
        imagecopyresampled($baru, $sumber, 0, 0, 0, 0, imagesx($baru), imagesy($baru), $lebar, $tinggi);

        ob_start();
        imagejpeg($baru, null, 85);
        $isi = ob_get_clean();

        $path = 'postingan/' . Str::uuid() . '.jpg';
        Storage::disk('local')->put($path, $isi);

        return $path;
    }

    public function notifikasi()
    {
        $notifikasi = DB::table('notifikasi')
            ->where('pengguna_id', Auth::id())
            ->orderByDesc('id_notifikasi')
            ->get();

        // tandai semua sudah dibaca setelah halaman dibuka
        DB::table('notifikasi')
            ->where('pengguna_id', Auth::id())
            ->update(['sudah_dibaca' => 1]);

        return view('pengguna.notifikasi.index', compact('notifikasi'));
    }
}
