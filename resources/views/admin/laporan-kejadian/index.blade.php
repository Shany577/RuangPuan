<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tinjau Laporan Kejadian - RuangPuan</title>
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
                <a href="{{ route('admin.postingan.index') }}"
                    class="block px-4 py-2.5 rounded-xl hover:bg-[#839958]/30 transition">
                    Kelola Postingan
                </a>
                <a href="{{ route('admin.laporan-konten.index') }}"
                    class="block px-4 py-2.5 rounded-xl hover:bg-[#839958]/30 transition">
                    Tinjau Laporan Konten
                </a>
                <a href="{{ route('admin.laporan-kejadian.index') }}"
                    class="block px-4 py-2.5 rounded-xl bg-[#839958] text-white font-semibold">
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

    <div class="flex-1 min-w-0">
        <main class="pt-2 px-8 pb-8">

            <div class="bg-white rounded-2xl shadow-md p-6 mt-5">

                <h2 class="text-2xl font-bold mb-2">
                    Tinjau Laporan Kejadian
                </h2>

                <p class="text-gray-500 text-sm mb-6">
                    Daftar laporan kejadian yang dikirimkan oleh pengguna RuangPuan.
                </p>

                @if ($laporan->isEmpty())
                    <div class="text-center py-10 text-gray-500">
                        Belum ada laporan kejadian.
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left">
                            <thead class="bg-[#0A3323] text-white">
                                <tr>
                                    <th class="p-4">No</th>
                                    <th class="p-4">Pelapor</th>
                                    <th class="p-4">Jenis Kegiatan</th>
                                    <th class="p-4">Kronologi</th>
                                    <th class="p-4">Tanggal Kejadian</th>
                                    <th class="p-4">Tingkat Urgensi</th>
                                    <th class="p-4">Direktori Bantuan</th>
                                    <th class="p-4">Status Laporan</th>
                                    <th class="p-4">Catatan Admin</th>
                                    <th class="p-4">Tanggal Dibuat</th>
                                    <th class="p-4 text-center">Aksi</th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-gray-200">
                                @foreach ($laporan as $item)
                                    <tr class="hover:bg-[#F7F4D5]">
                                        <td class="p-4">{{ $loop->iteration }}</td>

                                        <td class="p-4">
                                            {{ $item->pelapor->nama ?? '-' }}
                                        </td>

                                        <td class="p-4">
                                            {{ $item->jenis_kegiatan }}
                                        </td>

                                        <td class="p-4">
                                            {{ $item->kronologi }}
                                        </td>

                                        <td class="p-4">
                                            {{ $item->tanggal_kejadian?->format('d-m-Y') ?? '-' }}
                                        </td>

                                        <td class="p-4">
                                            {{ $item->tingkat_urgensi ?? '-' }}
                                        </td>

                                        <td class="p-4">
                                            {{ $item->direktoriBantuan->nama_lembaga ?? '-' }}
                                        </td>

                                        <td class="p-4">
                                            {{ $item->status_laporan ?? '-' }}
                                        </td>

                                        <td class="p-4">
                                            {{ $item->catatan_admin ?? '-' }}
                                        </td>

                                        <td class="p-4">
                                            {{ $item->dibuat_pada?->format('d-m-Y H:i') ?? '-' }}
                                        </td>

                                        <td class="p-4 text-center">
                                            <a href="{{ route('chat.show', $item->id_laporan_kejadian) }}"
                                            class="inline-block bg-[#0A3323] text-white px-4 py-2 rounded-lg font-semibold hover:bg-[#839958] whitespace-nowrap">
                                                Buka Chat
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif

            </div>

        </main>
    </div>

</body>
</html>