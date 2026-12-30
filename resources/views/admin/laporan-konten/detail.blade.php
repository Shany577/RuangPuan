
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Laporan Konten - RuangPuan</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-[#F7F4D5] text-[#0A3323] font-sans min-h-screen flex flex-col md:flex-row">

    @include('admin.partials.sidebar')

    <main class="flex-1 min-w-0 p-8 space-y-5">

        <div class="bg-white rounded-2xl shadow-md p-6">
            <h2 class="text-2xl font-bold">Detail Laporan Konten</h2>
            <p class="text-sm text-gray-500 mt-1">
                Informasi lengkap konten yang dilaporkan oleh anggota.
            </p>
        </div>

        <div class="bg-white rounded-2xl shadow-md p-6 space-y-4">
            <h3 class="font-bold text-lg">Informasi Laporan</h3>

            <div>
                <p class="text-sm text-gray-500">Pelapor</p>
                <p class="font-semibold">{{ $laporan->pelapor->nama ?? 'Tidak diketahui' }}</p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Alasan</p>
                <p>{{ $laporan->alasan }}</p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Catatan Tambahan</p>
                <p>{{ $laporan->keterangan ?: '-' }}</p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Status</p>
                <p class="font-semibold">{{ ucfirst($laporan->status_laporan) }}</p>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-md p-6 space-y-4">
            <h3 class="font-bold text-lg">Konten yang Dilaporkan</h3>

            @if ($laporan->komentar_id_komentar)
                <div class="p-4 rounded-xl bg-[#F7F4D5]">
                    <p class="text-sm text-gray-500">Komentar oleh</p>
                    <p class="font-semibold">
                        {{ $laporan->komentar->pengguna->nama ?? 'Tidak diketahui' }}
                    </p>

                    <p class="text-sm text-gray-500 mt-4">Isi Komentar</p>
                    <p class="whitespace-pre-line">
                        {{ $laporan->komentar->isi_komentar ?? 'Komentar tidak ditemukan atau sudah dihapus.' }}
                    </p>
                    @include('pengguna.partials.galeri', ['gambar' => $gambar])
                </div>

                <div class="p-4 border rounded-xl">
                    <p class="text-sm text-gray-500">Komentar pada Postingan</p>
                    <p class="font-semibold">
                        {{ $laporan->komentar->unggahan->judul ?? 'Postingan tidak ditemukan' }}
                    </p>

                    <p class="text-sm text-gray-500 mt-3">Pemilik Postingan</p>
                    <p>
                        {{ $laporan->komentar->unggahan->pengguna->nama ?? 'Tidak diketahui' }}
                    </p>

                    <p class="text-sm text-gray-500 mt-3">Isi Postingan</p>
                    <p class="whitespace-pre-line">
                        {{ $laporan->komentar->unggahan->isi ?? '-' }}
                    </p>
                </div>
            @else
                <div class="p-4 rounded-xl bg-[#F7F4D5]">
                    <p class="text-sm text-gray-500">Judul Postingan</p>
                    <p class="font-bold">
                        {{ $laporan->unggahan->judul ?? 'Postingan tidak ditemukan' }}
                    </p>

                    <p class="text-sm text-gray-500 mt-4">Pemilik Postingan</p>
                    <p>{{ $laporan->unggahan->pengguna->nama ?? 'Tidak diketahui' }}</p>

                    <p class="text-sm text-gray-500 mt-4">Isi Postingan</p>
                    <p class="whitespace-pre-line">
                        {{ $laporan->unggahan->isi ?? 'Postingan tidak ditemukan atau sudah dihapus.' }}
                    </p>
                    @include('pengguna.partials.galeri', ['gambar' => $gambar])
                </div>
            @endif
        </div>

        <div>
            <a href="{{ route('admin.laporan-konten.index') }}"
                class="inline-block px-5 py-2 rounded-xl bg-gray-200 text-gray-700 font-semibold hover:bg-gray-300">
                Kembali
            </a>
        </div>

    </main>
</body>
</html>
