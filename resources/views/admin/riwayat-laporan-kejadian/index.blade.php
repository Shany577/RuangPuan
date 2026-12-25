<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Laporan Kejadian - RuangPuan</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#F7F4D5] text-[#0A3323] font-sans min-h-screen flex flex-col md:flex-row">
    <aside class="w-full md:w-64 shrink-0 md:sticky md:top-0 md:h-screen md:overflow-y-auto bg-[#0A3323] text-white flex flex-col justify-between p-6">
        <div>
            <h1 class="text-2xl font-bold tracking-wide text-[#F7F4D5] mb-8">RuangPuan Admin</h1>
            <nav class="space-y-2 text-sm">
                @foreach ([
                    'admin.dashboard' => 'Dashboard Utama',
                    'admin.pengguna.index' => 'Kelola Akun Pengguna',
                    'admin.pendaftaran.index' => 'Persetujuan Pendaftaran',
                    'admin.kategori.index' => 'Kelola Kategori',
                    'admin.postingan.index' => 'Kelola Postingan',
                    'admin.komentar.index' => 'Daftar Komentar',
                    'admin.direktori-bantuan.index' => 'Kelola Direktori Bantuan',
                    'admin.laporan-konten.index' => 'Tinjau Laporan Konten',
                    'admin.laporan-kejadian.index' => 'Laporan Kejadian',
                    'admin.riwayat-laporan.index' => 'Riwayat Laporan',
                    'admin.riwayat-laporan-kejadian.index' => 'Riwayat Laporan Kejadian',
                ] as $route => $label)
                    <a href="{{ route($route) }}" @if (request()->routeIs($route)) aria-current="page" @endif
                        class="block px-4 py-2.5 rounded-xl {{ request()->routeIs($route) ? 'bg-[#839958] text-white font-semibold' : 'hover:bg-[#839958]/30 transition' }}">
                        {{ $label }}
                    </a>
                @endforeach
            </nav>
        </div>
        <form action="{{ route('logout') }}" method="POST" class="mt-8">
            @csrf
            <button type="submit" class="w-full bg-[#D3968C] hover:bg-red-500 text-[#0A3323] hover:text-white font-semibold py-2 rounded-xl transition">Logout</button>
        </form>
    </aside>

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
