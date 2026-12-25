<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Kejadian - RuangPuan</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#F7F4D5] text-[#0A3323] font-sans min-h-screen flex flex-col md:flex-row">
    <aside class="w-full md:w-64 shrink-0 md:sticky md:top-0 md:h-screen md:overflow-y-auto bg-[#0A3323] text-white flex flex-col justify-between p-6">
        <div>
            <h1 class="text-2xl font-bold tracking-wide text-[#F7F4D5] mb-8">RuangPuan Admin</h1>
            <nav class="space-y-2 text-sm">
                <a href="{{ route('admin.dashboard') }}" class="block px-4 py-2.5 rounded-xl hover:bg-[#839958]/30 transition">Dashboard Utama</a>
                <a href="{{ route('admin.pengguna.index') }}" class="block px-4 py-2.5 rounded-xl hover:bg-[#839958]/30 transition">Kelola Akun Pengguna</a>
                <a href="{{ route('admin.pendaftaran.index') }}" class="block px-4 py-2.5 rounded-xl hover:bg-[#839958]/30 transition">Persetujuan Pendaftaran</a>
                <a href="{{ route('admin.kategori.index') }}" class="block px-4 py-2.5 rounded-xl hover:bg-[#839958]/30 transition">Kelola Kategori</a>
                <a href="{{ route('admin.postingan.index') }}" class="block px-4 py-2.5 rounded-xl hover:bg-[#839958]/30 transition">Kelola Postingan</a>
                <a href="{{ route('admin.komentar.index') }}" class="block px-4 py-2.5 rounded-xl hover:bg-[#839958]/30 transition">Daftar Komentar</a>
                <a href="{{ route('admin.direktori-bantuan.index') }}" class="block px-4 py-2.5 rounded-xl hover:bg-[#839958]/30 transition">Kelola Direktori Bantuan</a>
                <a href="{{ route('admin.laporan-konten.index') }}" class="block px-4 py-2.5 rounded-xl hover:bg-[#839958]/30 transition">Tinjau Laporan Konten</a>
                <a href="{{ route('admin.laporan-kejadian.index') }}" aria-current="page" class="block px-4 py-2.5 rounded-xl bg-[#839958] text-white font-semibold">Laporan Kejadian</a>
                <a href="{{ route('admin.riwayat-laporan.index') }}" class="block px-4 py-2.5 rounded-xl hover:bg-[#839958]/30 transition">Riwayat Laporan</a>
                <a href="{{ route('admin.riwayat-laporan-kejadian.index') }}" class="block px-4 py-2.5 rounded-xl hover:bg-[#839958]/30 transition">Riwayat Laporan Kejadian</a>
            </nav>
        </div>
        <form action="{{ route('logout') }}" method="POST" class="mt-8">
            @csrf
            <button type="submit" class="w-full bg-[#D3968C] hover:bg-red-500 text-[#0A3323] hover:text-white font-semibold py-2 rounded-xl transition">Logout</button>
        </form>
    </aside>

    <main class="flex-1 min-w-0 p-4 md:p-8">
        <section class="bg-white rounded-2xl shadow-md p-6">
            <h2 class="text-2xl font-bold mb-2">Daftar Laporan Kejadian</h2>
            <p class="text-gray-500 text-sm mb-6">Daftar laporan kejadian yang belum selesai.</p>

            @if ($laporan->isEmpty())
                <div class="text-center py-10 text-gray-500">
                    Belum ada laporan kejadian.
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead class="bg-[#0A3323] text-white">
                            <tr>
                                <th class="p-4">Jenis Kegiatan</th>
                                <th class="p-4">Tanggal Kejadian</th>
                                <th class="p-4">Urgensi</th>
                                <th class="p-4">Status</th>
                                <th class="p-4">Pelapor</th>
                                <th class="p-4">Peninjau</th>
                                <th class="p-4">Direktori Bantuan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($laporan as $item)
                                <tr class="border-b hover:bg-[#F7F4D5] align-top">
                                    <td class="p-4">{{ $item->jenis_kegiatan ?? 'Belum ditentukan' }}</td>
                                    <td class="p-4">{{ $item->tanggal_kejadian?->format('d-m-Y') ?? 'Belum ditentukan' }}</td>
                                    <td class="p-4">{{ $item->tingkat_urgensi ? ucfirst($item->tingkat_urgensi) : 'Belum ditentukan' }}</td>
                                    <td class="p-4">{{ $item->status_laporan ? ucfirst($item->status_laporan) : 'Belum ditentukan' }}</td>
                                    <td class="p-4">{{ $item->pelapor?->nama ?? 'Tidak tersedia' }}</td>
                                    <td class="p-4">{{ $item->peninjau?->nama ?? 'Belum tersedia' }}</td>
                                    <td class="p-4">{{ $item->direktoriBantuan?->nama_lembaga ?? 'Belum tersedia' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>
    </main>
</body>
</html>
