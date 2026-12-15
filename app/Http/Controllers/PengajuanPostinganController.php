<?php

namespace App\Http\Controllers;

use App\Models\Unggahan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class PengajuanPostinganController extends Controller
{
    private function pastikanAdmin()
    {
        abort_unless(Auth::user()?->peran === 'admin', 403);
    }

    public function setujui(Request $request, $id)
    {
        $this->pastikanAdmin();

        $request->validate([
            'kategori_id' => ['required', 'exists:kategori,id_kategori'],
        ], [
            'kategori_id.required' => 'Pilih kategori dulu sebelum menyetujui postingan.',
        ]);

        DB::transaction(function () use ($request, $id) {
            $p = DB::table('pengajuan_postingan')
                ->where('id_pengajuan', $id)->where('status', 'menunggu')
                ->lockForUpdate()->firstOrFail();

            $unggahan = Unggahan::create([
                'judul' => $p->judul,
                'isi' => $p->isi,
                'status_moderasi' => 'tampil',
                'dibuat_pada' => now(),
                'diperbarui_pada' => now(),
                'pengguna_id_pengguna' => $p->pengguna_id,
                'kategori_id_kategori1' => $request->kategori_id,
            ]);

            // gambar milik pengajuan ini ikut menjadi gambar postingan
            DB::table('gambar_postingan')->where('pengajuan_id', $id)
                ->update(['unggahan_id' => $unggahan->getKey()]);

            DB::table('pengajuan_postingan')->where('id_pengajuan', $id)->update([
                'status' => 'disetujui',
                'kategori_id' => $request->kategori_id,
                'ditinjau_pada' => now(),
            ]);

            DB::table('notifikasi')->insert([
                'pengguna_id' => $p->pengguna_id,
                'judul' => 'Postingan disetujui',
                'isi' => 'Postingan "' . $p->judul . '" sudah disetujui admin dan langsung tampil di beranda komunitas.',
                'dibuat_pada' => now(),
            ]);
        });

        return back()->with('success', 'Postingan disetujui dan sudah tampil di beranda.');
    }

    public function tolak(Request $request, $id)
    {
        $this->pastikanAdmin();

        $request->validate(['catatan_admin' => ['nullable', 'string', 'max:255']]);

        DB::transaction(function () use ($request, $id) {
            $p = DB::table('pengajuan_postingan')
                ->where('id_pengajuan', $id)->where('status', 'menunggu')
                ->lockForUpdate()->firstOrFail();

            // postingan ditolak, hapus gambarnya dari penyimpanan
            $gambar = DB::table('gambar_postingan')->where('pengajuan_id', $id)->get();
            foreach ($gambar as $g) {
                Storage::disk('local')->delete($g->path);
            }
            DB::table('gambar_postingan')->where('pengajuan_id', $id)->delete();

            DB::table('pengajuan_postingan')->where('id_pengajuan', $id)->update([
                'status' => 'ditolak',
                'catatan_admin' => $request->catatan_admin,
                'ditinjau_pada' => now(),
            ]);

            DB::table('notifikasi')->insert([
                'pengguna_id' => $p->pengguna_id,
                'judul' => 'Postingan ditolak',
                'isi' => 'Postingan "' . $p->judul . '" belum bisa ditampilkan.'
                    . ($request->catatan_admin ? ' Catatan admin: ' . $request->catatan_admin : ''),
                'dibuat_pada' => now(),
            ]);
        });

        return back()->with('success', 'Postingan ditolak dan pengguna sudah diberi tahu.');
    }
}