<?php

namespace App\Http\Controllers;

use App\Models\LaporanKejadian;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ChatController extends Controller
{
    // Hanya admin atau pelapor yang boleh membuka laporan ini
    private function ambilLaporan($id)
    {
        $laporan = LaporanKejadian::with('pelapor')->findOrFail($id);

        abort_unless(
            Auth::user()->peran === 'admin' || $laporan->pengguna_id_pengguna1 == Auth::id(),
            403
        );

        return $laporan;
    }

    public function laporanSaya()
    {
        $laporan = LaporanKejadian::where('pengguna_id_pengguna1', Auth::id())
            ->orderByDesc('dibuat_pada')
            ->get();

        return view('chat.laporan-saya', compact('laporan'));
    }

    public function show($id)
    {
        $laporan = $this->ambilLaporan($id);

        $pesan = DB::table('pesan_laporan')
            ->where('id_laporan', $id)
            ->orderBy('id_pesan')
            ->get();

        return view('chat.show', compact('laporan', 'pesan'));
    }

    public function kirim(Request $request, $id)
    {
        $this->ambilLaporan($id);

        $request->validate([
            'isi' => 'nullable|required_without:berkas|string|max:2000',
            'berkas' => 'nullable|file|mimes:jpg,jpeg,png,webp,pdf,doc,docx,mp3,m4a,mp4|max:10240',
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

        return redirect()->route('chat.show', $id);
    }

    public function berkas($idPesan)
    {
        $pesan = DB::table('pesan_laporan')->where('id_pesan', $idPesan)->first();

        abort_if(! $pesan || ! $pesan->file_path, 404);

        $this->ambilLaporan($pesan->id_laporan);

        return Storage::disk('local')->response($pesan->file_path, $pesan->file_nama);
    }
}