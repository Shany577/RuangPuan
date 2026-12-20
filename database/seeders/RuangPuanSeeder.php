<?php

namespace Database\Seeders;

use App\Models\Kategori;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RuangPuanSeeder extends Seeder
{
    public function run(): void
    {
        $kategori = [
            [
                'nama_kategori' => 'Kesehatan Mental',
                'deskripsi' => 'Informasi dan dukungan seputar kesehatan mental perempuan.',
            ],
            [
                'nama_kategori' => 'Pendidikan',
                'deskripsi' => 'Informasi mengenai pendidikan dan pengembangan diri.',
            ],
            [
                'nama_kategori' => 'Hukum dan Perlindungan',
                'deskripsi' => 'Informasi mengenai hak, hukum, dan perlindungan perempuan.',
            ],
            [
                'nama_kategori' => 'Pemberdayaan Ekonomi',
                'deskripsi' => 'Informasi mengenai peluang usaha dan kemandirian ekonomi.',
            ],
            [
                'nama_kategori' => 'Kekerasan terhadap Perempuan',
                'deskripsi' => 'Informasi dan dukungan terkait pencegahan serta penanganan kekerasan.',
            ],
        ];

        $kategoriYangAda = Kategori::orderBy('id_kategori')->get();

        foreach ($kategori as $item) {
            $nama = Kategori::namaTernormalisasi($item['nama_kategori']);
            $yangAda = $kategoriYangAda->first(
                fn ($kategori) => Kategori::namaTernormalisasi($kategori->nama_kategori) === $nama
            );

            if ($yangAda) {
                DB::table('kategori')->where('id_kategori', $yangAda->id_kategori)
                    ->update(['deskripsi' => $item['deskripsi']]);
            } else {
                Kategori::create($item);
            }
        }
    }
}
