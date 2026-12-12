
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
