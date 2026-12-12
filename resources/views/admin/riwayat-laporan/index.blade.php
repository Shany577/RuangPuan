<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Direktori Bantuan - RuangPuan</title>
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
                    class="block px-4 py-2.5 rounded-xl hover:bg-[#839958]/30 transition">
                    Tinjau Laporan Kejadian
                </a>
                <a href="{{ route('admin.direktori-bantuan.index') }}"
                    class="block px-4 py-2.5 rounded-xl hover:bg-[#839958]/30 transition">
                    Kelola Direktori Bantuan
                </a>
                <a href="{{ route('admin.riwayat-laporan.index') }}"
                    class="block px-4 py-2.5 rounded-xl bg-[#839958] text-white font-semibold">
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

    <main class="flex-1 min-w-0 p-8 space-y-6">
    <h2 class="text-2xl font-bold">Riwayat Laporan</h2>

    <section class="bg-white rounded-xl shadow-md p-6 overflow-x-auto">
        <h3 class="text-lg font-bold mb-4">Laporan Kejadian ({{ $kejadian->count() }})</h3>
        <table class="w-full text-sm text-left">
            <thead class="bg-[#0A3323] text-white">
                <tr>
                    <th class="p-4">No</th>
                    <th class="p-4">Pelapor</th>
                    <th class="p-4">Jenis Kejadian</th>
                    <th class="p-4">Kronologi</th>
                    <th class="p-4">Tanggal Kejadian</th>
                    <th class="p-4">Dilaporkan</th>
                    <th class="p-4">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse ($kejadian as $item)
                    <tr class="hover:bg-[#F7F4D5] align-top">
                        <td class="p-4">{{ $loop->iteration }}</td>
                        <td class="p-4 font-semibold">{{ $item->pelapor->nama ?? 'Tidak diketahui' }}</td>
                        <td class="p-4">{{ $item->jenis_kegiatan ?? '-' }}</td>
                        <td class="p-4">{{ $item->kronologi ?? '-' }}</td>
                        <td class="p-4">{{ $item->tanggal_kejadian?->format('d/m/Y') ?? '-' }}</td>
                        <td class="p-4">{{ $item->dibuat_pada?->format('d/m/Y H:i') ?? '-' }}</td>
                        <td class="p-4">{{ ucfirst($item->status_laporan ?? '-') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="p-8 text-center text-gray-500">Belum ada laporan kejadian.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </section>

    <section class="bg-white rounded-xl shadow-md p-6 overflow-x-auto">
        <h3 class="text-lg font-bold mb-4">Laporan Postingan &amp; Komentar ({{ $konten->count() }})</h3>
        <table class="w-full text-sm text-left">
            <thead class="bg-[#0A3323] text-white">
                <tr>
                    <th class="p-4">No</th>
                    <th class="p-4">Pelapor</th>
                    <th class="p-4">Konten Dilaporkan</th>
                    <th class="p-4">Alasan</th>
                    <th class="p-4">Keterangan</th>
                    <th class="p-4">Dilaporkan</th>
                    <th class="p-4">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse ($konten as $item)
                    <tr class="hover:bg-[#F7F4D5] align-top">
                        <td class="p-4">{{ $loop->iteration }}</td>
                        <td class="p-4 font-semibold">{{ $item->pelapor->nama ?? 'Tidak diketahui' }}</td>
                        <td class="p-4">{{ $item->komentar->isi_komentar ?? $item->unggahan->judul ?? 'Konten tidak ditemukan' }}</td>
                        <td class="p-4">{{ $item->alasan ?? '-' }}</td>
                        <td class="p-4">{{ $item->keterangan ?? '-' }}</td>
                        <td class="p-4">{{ $item->dibuat_pada ? \Illuminate\Support\Carbon::parse($item->dibuat_pada)->format('d/m/Y H:i') : '-' }}</td>
                        <td class="p-4">{{ ucfirst($item->status_laporan ?? '-') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="p-8 text-center text-gray-500">Belum ada laporan postingan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </section>
</main>

</body>
</html>
