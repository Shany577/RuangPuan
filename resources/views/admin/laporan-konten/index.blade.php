
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tinjau Laporan Konten - RuangPuan</title>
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
                <a href="{{ route('admin.laporan-konten.index') }}" class="block px-4 py-2.5 rounded-xl bg-[#839958] text-white font-semibold">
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
                Daftar Laporan Konten
            </h2>

            <p class="text-gray-500 text-sm mb-6">
                Tinjau laporan postingan dan komentar yang dikirim oleh anggota RuangPuan.
            </p>

            @if ($laporan->isEmpty())
                <div class="text-center py-10 text-gray-500">
                    Belum ada laporan konten.
                </div>
            @else

                
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-[#0A3323] text-white">
                        <tr>
                            <th class="p-4">No.</th>
                            <th class="p-4">Jenis</th>
                            <th class="p-4">Konten Dilaporkan</th>
                            <th class="p-4">Pemilik Konten</th>
                            <th class="p-4">Pelapor</th>
                            <th class="p-4">Alasan</th>
                            <th class="p-4">Keterangan</th>
                            <th class="p-4">Status</th>
                            <th class="p-4">Tanggal</th>
                            <th class="p-4">Peninjau</th>
                            <th class="p-4">Tindakan</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($laporan as $index => $item)
                            <tr class="border-b hover:bg-[#F7F4D5] align-top">
                                <td class="p-4">{{ $index + 1 }}</td>

                                <td class="p-4 font-semibold">
                                    @if ($item->komentar_id_komentar)
                                        Komentar
                                    @elseif ($item->unggahan_id_unggahan)
                                        Postingan
                                    @else
                                        Tidak diketahui
                                    @endif
                                </td>

                                <td class="p-4 min-w-64">
                                    @if ($item->komentar_id_komentar)
                                        <p class="font-semibold">Postingan asal:</p>
                                        <p>{{ $item->komentar->unggahan->judul ?? 'Postingan tidak ditemukan' }}</p>

                                        <p class="font-semibold mt-3">Isi komentar:</p>
                                        <p>{{ $item->komentar->isi_komentar ?? 'Komentar tidak ditemukan' }}</p>
                                    @else
                                        <p class="font-semibold">
                                            {{ $item->unggahan->judul ?? 'Postingan tidak ditemukan' }}
                                        </p>
                                        <p class="text-gray-600 mt-1">
                                            {{ \Illuminate\Support\Str::limit($item->unggahan->isi ?? '', 150) }}
                                        </p>
                                    @endif
                                </td>

                                <td class="p-4">
                                    @if ($item->komentar_id_komentar)
                                        {{ $item->komentar->pengguna->nama ?? 'Tidak diketahui' }}
                                    @else
                                        {{ $item->unggahan->pengguna->nama ?? 'Tidak diketahui' }}
                                    @endif
                                </td>

                                <td class="p-4">
                                    {{ $item->pelapor->nama ?? 'Tidak diketahui' }}
                                </td>

                                <td class="p-4">{{ $item->alasan }}</td>

                                <td class="p-4">{{ $item->keterangan ?: '-' }}</td>

                                <td class="p-4">
                                    {{ ucfirst($item->status_laporan) }}
                                </td>

                                <td class="p-4 whitespace-nowrap">
                                    {{ $item->dibuat_pada }}
                                </td>

                                <td class="p-4">
                                    {{ $item->peninjau->nama ?? 'Belum ditinjau' }}
                                </td>

                                <td class="p-4 min-w-40">
                                    @if ($item->status_laporan !== 'selesai')
                                        @if ($item->komentar_id_komentar)
                                            <form method="POST"
                                                action="{{ route('admin.komentar.destroy', $item->komentar_id_komentar) }}"
                                                onsubmit="return confirm('Yakin ingin menghapus komentar ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    class="w-full px-3 py-2 mb-2 rounded-lg bg-red-600 text-white hover:bg-red-700">
                                                    Hapus Komentar
                                                </button>
                                            </form>
                                        @else
                                            <form method="POST"
                                                action="{{ route('admin.postingan.destroy', $item->unggahan_id_unggahan) }}"
                                                onsubmit="return confirm('Yakin ingin menghapus postingan ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    class="w-full px-3 py-2 mb-2 rounded-lg bg-red-600 text-white hover:bg-red-700">
                                                    Hapus Postingan
                                                </button>
                                            </form>
                                        @endif

                                        <a href="{{ route('admin.laporan-konten.show', $item->id_laporan_konten) }}"
                                            class="block text-center px-3 py-2 mb-2 rounded-lg bg-blue-600 text-white hover:bg-blue-700">
                                                Lihat Detail
                                        </a>

                                        <form method="POST"
                                            action="{{ route('admin.laporan-konten.abaikan', $item->id_laporan_konten) }}"
                                            onsubmit="return confirm('Abaikan laporan ini? Konten akan tetap tampil.')">
                                            @csrf
                                            @method('PUT')
                                            <button type="submit"
                                                class="w-full px-3 py-2 rounded-lg bg-[#839958] text-white hover:opacity-90">
                                                Abaikan Laporan
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-gray-500">Sudah selesai ditinjau</span>
                                    @endif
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
