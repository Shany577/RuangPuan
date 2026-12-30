<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Laporan Kejadian - RuangPuan</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#F7F4D5] text-[#0A3323] font-sans min-h-screen flex flex-col md:flex-row">
    @include('admin.partials.sidebar')

    <main class="flex-1 min-w-0 p-4 md:p-8">
        <section class="bg-white rounded-2xl shadow-md p-6">
            <h2 class="text-2xl font-bold mb-2">Riwayat Laporan Kejadian</h2>
            <p class="text-gray-500 text-sm mb-6">Daftar laporan kejadian yang sudah selesai.</p>

            @if ($laporan->isEmpty())
                <div class="text-center py-10 text-gray-500">
                    Belum ada laporan kejadian yang selesai.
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
                                <th class="p-4">Dibuat</th>
                                <th class="p-4">Chat</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @foreach ($laporan as $item)
                                <tr class="hover:bg-[#F7F4D5] align-top">
                                    <td class="p-4">{{ $item->jenis_kegiatan ?? 'Belum ditentukan' }}</td>
                                    <td class="p-4">{{ $item->tanggal_kejadian?->format('d-m-Y') ?? 'Belum ditentukan' }}</td>
                                    <td class="p-4">{{ $item->tingkat_urgensi ? ucfirst($item->tingkat_urgensi) : 'Belum ditentukan' }}</td>
                                    <td class="p-4">{{ ucfirst($item->status_laporan) }}</td>
                                    <td class="p-4">{{ $item->pelapor?->nama ?? 'Tidak tersedia' }}</td>
                                    <td class="p-4">{{ $item->peninjau?->nama ?? 'Belum tersedia' }}</td>
                                    <td class="p-4">{{ $item->direktoriBantuan?->nama_lembaga ?? 'Belum tersedia' }}</td>
                                    <td class="p-4">{{ $item->dibuat_pada?->format('d/m/Y H:i') ?? 'Belum ditentukan' }}</td>
                                    <td class="p-4">
                                        <a href="{{ route('chat.show', $item->id_laporan_kejadian) }}" class="font-semibold underline">Buka chat</a>
                                    </td>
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
