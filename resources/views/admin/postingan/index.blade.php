<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Postingan - RuangPuan</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-[#F7F4D5] text-[#0A3323] font-sans min-h-screen flex">

        <!-- Sidebar Menu Admin (Sesuai Use Case) -->
    <aside class="w-64 shrink-0 sticky top-0 h-screen bg-[#0A3323] text-white flex flex-col justify-between p-6">
        <div>
            <h1 class="text-2xl font-bold tracking-wide text-[#F7F4D5] mb-8">RuangPuan Admin</h1>
            <nav class="space-y-2 text-sm">
                <a href="{{ route('admin.dashboard') }}"
                    class="block px-4 py-2.5 rounded-xl hover:bg-[#839958]/30 transition">
                    Dashboard Utama
                </a>
                <a href="{{ route('admin.pengguna.index') }}"
                        class="block px-4 py-2.5 rounded-xl hover:bg-[#839958]/30 transition">
                        Kelola Akun Pengguna
                </a>
                <a href="{{ route('admin.pendaftaran.index') }}"
                        class="block px-4 py-2.5 rounded-xl hover:bg-[#839958]/30 transition">
                        Persetujuan Pendaftaran
                </a>
                <a href="{{ route('admin.kategori.index') }}" 
                        class="block px-4 py-2.5 rounded-xl hover:bg-[#839958]/30 transition">
                        Kelola Kategori
                </a>
                <a href="{{ route('admin.postingan.index') }}" class="block px-4 py-2.5 rounded-xl bg-[#839958] text-white font-semibold">
                        Kelola Postingan
                </a>
                <a href="{{ route('admin.laporan-konten.index') }}"
                        class="block px-4 py-2.5 rounded-xl hover:bg-[#839958]/30 transition">
                        Tinjau Laporan Konten
                </a>
                <a href="{{ route('admin.laporan-kejadian.index') }}"
                        class="block px-4 py-2.5 rounded-xl hover:bg-[#839958]/30 transition">
                        Tinjau Laporan Kejadian
                </a>
                <a href="{{ route('admin.direktori-bantuan.index') }}"
                        class="block px-4 py-2.5 rounded-xl hover:bg-[#839958]/30 transition">
                        Kelola Direktori Bantuan
                </a>
                <a href="{{ route('admin.riwayat-laporan.index') }}"
                    class="block px-4 py-2.5 rounded-xl hover:bg-[#839958]/30 transition">
                    Riwayat Laporan
                </a>
            </nav>
        </div>

        <form action="{{ route('logout') }}" method="POST" class="mt-8">
            @csrf
            <button type="submit" class="w-full bg-[#D3968C] hover:bg-red-500 text-[#0A3323] hover:text-white font-semibold py-2 rounded-xl transition">
                Logout
            </button>
        </form>
    </aside>

    <main class="flex-1 min-w-0 p-8">

        @if (session('success'))
            <p class="bg-green-100 text-green-800 px-4 py-3 rounded-xl text-sm mb-4">{{ session('success') }}</p>
        @endif
        @if ($errors->any())
            <p class="bg-red-100 text-red-700 px-4 py-3 rounded-xl text-sm mb-4">{{ $errors->first() }}</p>
        @endif

        @php($gambarPengajuan = \Illuminate\Support\Facades\DB::table('gambar_postingan')->whereIn('pengajuan_id', $pengajuan->pluck('id_pengajuan'))->orderBy('urutan')->get()->groupBy('pengajuan_id'))

        <div class="bg-white rounded-2xl shadow-md p-6 mb-6">
            <h2 class="text-2xl font-bold mb-2">Menunggu Persetujuan ({{ $pengajuan->count() }})</h2>
            <p class="text-gray-500 text-sm mb-4">Pilih kategori, lalu setujui agar postingan tampil di beranda. Pengguna otomatis mendapat notifikasi.</p>

            @forelse ($pengajuan as $p)
                <div class="border rounded-xl p-4 mb-3">
                    <p class="font-semibold">{{ $p->judul }}</p>
                    <p class="text-xs text-gray-500">Oleh {{ $p->nama }} &bull; {{ \Illuminate\Support\Carbon::parse($p->dibuat_pada)->format('d/m/Y H:i') }}</p>
                    <p class="text-sm mt-2 whitespace-pre-line">{{ $p->isi }}</p>
                    @include('pengguna.partials.galeri', ['gambar' => $gambarPengajuan[$p->id_pengajuan] ?? collect()])

                    <div class="flex flex-wrap gap-3 mt-3 items-start">
                        <form action="{{ route('admin.pengajuan.setujui', $p->id_pengajuan) }}" method="POST" class="flex gap-2">
                            @csrf @method('PUT')
                            <select name="kategori_id" required class="border rounded-lg px-3 py-2 text-sm">
                                <option value="">Pilih kategori</option>
                                @foreach ($kategori as $k)
                                    <option value="{{ $k->id_kategori }}">{{ $k->nama_kategori }}</option>
                                @endforeach
                            </select>
                            <button class="px-4 py-2 rounded-lg bg-[#839958] text-white text-sm font-semibold">Setujui</button>
                        </form>

                        <form action="{{ route('admin.pengajuan.tolak', $p->id_pengajuan) }}" method="POST" class="flex gap-2">
                            @csrf @method('PUT')
                            <input type="text" name="catatan_admin" maxlength="255" placeholder="Alasan (opsional)" class="border rounded-lg px-3 py-2 text-sm">
                            <button class="px-4 py-2 rounded-lg bg-[#D3968C] text-[#0A3323] text-sm font-semibold">Tolak</button>
                        </form>
                    </div>
                </div>
            @empty
                <p class="text-center text-gray-500 py-6">Tidak ada postingan yang menunggu.</p>
            @endforelse
        </div>

        <div class="bg-white rounded-2xl shadow-md p-6">
            <h2 class="text-2xl font-bold mb-2">
                Daftar Postingan
            </h2>

            <p class="text-gray-500 text-sm mb-6">
                Lihat dan pantau postingan yang dibuat oleh anggota RuangPuan.
            </p>

            @if ($postingan->isEmpty())
                <div class="text-center py-10 text-gray-500">
                    Belum ada postingan.
                </div>
            @else

                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">

                        <thead class="bg-[#0A3323] text-white">
                            <tr>
                                <th class="p-4">No.</th>
                                <th class="p-4">Judul</th>
                                <th class="p-4">Isi Postingan</th>
                                <th class="p-4">Penulis</th>
                                <th class="p-4">Kategori</th>
                                <th class="p-4">Status Moderasi</th>
                                <th class="p-4">Tanggal Dibuat</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($postingan as $index => $post)
                                <tr class="border-b hover:bg-[#F7F4D5]">

                                    <td class="p-4">
                                        {{ $index + 1 }}
                                    </td>

                                    <td class="p-4 font-semibold">
                                        {{ $post->judul }}
                                    </td>

                                    <td class="p-4">
                                        {{ $post->isi }}
                                    </td>

                                    <td class="p-4">
                                        {{ $post->pengguna->nama ?? 'Tidak diketahui' }}
                                    </td>

                                    <td class="p-4">
                                        {{ $post->kategori->nama_kategori ?? 'Tidak ada kategori' }}
                                    </td>

                                    <td class="p-4">
                                        {{ $post->status_moderasi ?? '-' }}
                                    </td>

                                    <td class="p-4">
                                        {{ $post->dibuat_pada ?? '-' }}
                                    </td>

                                </tr>
                            @endforeach
                        </tbody>

                    </table>
                </div>

            @endif

        </div>
    </main>

</body>
</html>