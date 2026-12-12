<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class VisitorController extends Controller
{
    public function index()
    {
        $notifPendaftaran = null;
        $pendaftarId = session('pendaftar_terakhir_id');

        if ($pendaftarId) {
            $pendaftar = User::find($pendaftarId);

            if (! $pendaftar) {
                session()->forget('pendaftar_terakhir_id');
            } else {
                // Tampilkan progres apapun statusnya ('menunggu', 'aktif', atau 'ditolak')
                $notifPendaftaran = $pendaftar;
            }
        }

        return view('visitor.dashboard', compact('notifPendaftaran'));
    }
}