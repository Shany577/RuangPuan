<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class GambarController extends Controller
{
    // Gambar hanya bisa dilihat anggota yang sudah login
    public function show($id)
    {
        $g = DB::table('gambar_postingan')->where('id_gambar', $id)->first();
        abort_if(! $g, 404);

        // Gambar dari postingan yang belum disetujui hanya untuk pemilik dan admin
        if (! $g->unggahan_id) {
            $pemilik = DB::table('pengajuan_postingan')->where('id_pengajuan', $g->pengajuan_id)->value('pengguna_id');
            abort_unless(Auth::user()->peran === 'admin' || $pemilik == Auth::id(), 403);
        }

        return Storage::disk('local')->response($g->path, null, [
            'Content-Type' => 'image/jpeg',
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, max-age=86400',
        ]);
    }
}