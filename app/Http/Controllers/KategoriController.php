<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kategori;
use App\Models\Unggahan;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class KategoriController extends Controller
{
    private function pastikanAdmin()
    {
        abort_unless(auth()->user()?->peran === 'admin', 403);
    }

    // Menampilkan daftar kategori
    public function index()
    {
        $this->pastikanAdmin();

        $kategori = Kategori::orderBy('id_kategori', 'desc')->get();

        return view('admin.kategori.index', compact('kategori'));
    }

    // Menambahkan kategori
    public function store(Request $request)
    {
        $this->pastikanAdmin();

        Kategori::create($this->validasiKategori($request));

        return back()->with('success', 'Kategori berhasil ditambahkan.');
    }

    // Mengedit kategori
    public function update(Request $request, $id)
    {
        $this->pastikanAdmin();

        $kategori = Kategori::findOrFail($id);
        $kategori->update($this->validasiKategori($request, $kategori));

        return back()->with('success', 'Kategori berhasil diperbarui.');
    }

    // Menghapus kategori
    public function destroy($id)
    {
        $this->pastikanAdmin();

        $kategori = Kategori::findOrFail($id);

        if (Unggahan::where('kategori_id_kategori1', $kategori->getKey())->exists()) {
            return back()->withErrors([
                'kategori' => 'Kategori tidak bisa dihapus karena masih dipakai oleh postingan.',
            ]);
        }

        $kategori->delete();

        return back()->with('success', 'Kategori berhasil dihapus.');
    }

    private function validasiKategori(Request $request, ?Kategori $kategori = null): array
    {
        if (is_string($request->input('nama_kategori'))) {
            $request->merge(['nama_kategori' => Str::squish($request->input('nama_kategori'))]);
        }

        $data = $request->validate([
            'nama_kategori' => 'required|string|max:50',
            'deskripsi' => 'nullable|string',
        ]);

        $nama = Kategori::namaTernormalisasi($data['nama_kategori']);
        $namaLama = $kategori ? Kategori::namaTernormalisasi($kategori->nama_kategori) : null;

        if ($nama !== $namaLama) {
            $duplikat = Kategori::query()
                ->when($kategori, fn ($query) => $query->where('id_kategori', '!=', $kategori->id_kategori))
                ->pluck('nama_kategori')
                ->contains(fn ($namaLain) => Kategori::namaTernormalisasi($namaLain) === $nama);

            if ($duplikat) {
                throw ValidationException::withMessages([
                    'nama_kategori' => 'Nama kategori sudah digunakan.',
                ]);
            }
        }

        return $data;
    }
}
