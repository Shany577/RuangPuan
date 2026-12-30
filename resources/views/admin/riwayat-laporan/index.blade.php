<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Laporan - RuangPuan</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#F7F4D5] text-[#0A3323] font-sans min-h-screen flex flex-col md:flex-row">

    <!-- Sidebar Menu Admin (Sesuai Use Case) -->
    @include('admin.partials.sidebar')

    <main class="flex-1 min-w-0 p-8 space-y-6">
    <h2 class="text-2xl font-bold">Riwayat Laporan</h2>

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
