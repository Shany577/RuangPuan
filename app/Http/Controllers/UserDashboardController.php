<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\LaporanKejadian;

class UserDashboardController extends Controller
{
    public function index()
    {
        return view('pengguna.dashboard');
    }

    // Menyimpan laporan kejadian dari pengguna
    public function store(Request $request)
    {
        $validated = $request->validate([
            'jenis_kegiatan' => 'nullable|string|max:100',
            'kronologi' => 'required|string',
            'tanggal_kejadian' => 'nullable|date',
            'tingkat_urgensi' => 'nullable|in:rendah,sedang,tinggi',
        ]);

        LaporanKejadian::create([
            'jenis_kegiatan' => $validated['jenis_kegiatan'] ?? null,
            'kronologi' => $validated['kronologi'],
            'tanggal_kejadian' => $validated['tanggal_kejadian'] ?? null,
            'tingkat_urgensi' => $validated['tingkat_urgensi'] ?? null,
            'status_laporan' => 'menunggu',
            'dibuat_pada' => now(),

            // ID pengguna yang sedang login sebagai pelapor
            'pengguna_id_pengguna1' => Auth::id(),

            // Belum ditinjau admin dan belum terkait direktori bantuan
            'pengguna_id_pengguna' => null,
            'direktori_bantuan_id_bantuan' => null,
        ]);

        return redirect()
            ->route('pengguna.dashboard')
            ->with('success', 'Laporan kejadian berhasil dikirim.');
    }
}
