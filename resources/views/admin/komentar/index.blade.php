<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Komentar - RuangPuan</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#F7F4D5] text-[#0A3323] font-sans min-h-screen flex flex-col lg:flex-row">
    <aside class="w-full lg:w-64 shrink-0 bg-[#0A3323] text-white flex flex-col justify-between p-6">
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
                    <a href="{{ route($route) }}" class="block px-4 py-2.5 rounded-xl {{ request()->routeIs($route) ? 'bg-[#839958] text-white font-semibold' : 'hover:bg-[#839958]/30' }}">
                        {{ $label }}
                    </a>
                @endforeach
            </nav>
        </div>
        <form action="{{ route('logout') }}" method="POST" class="mt-8">
            @csrf
            <button type="submit" class="w-full bg-[#D3968C] text-[#0A3323] font-semibold py-2 rounded-xl">Logout</button>
        </form>
    </aside>
    <main class="flex-1 min-w-0 p-8">
        <section class="bg-white rounded-2xl shadow-md p-6">
            <h2 class="text-2xl font-bold mb-2">Daftar Komentar</h2>
            <p class="text-gray-500 text-sm mb-6">Komentar anggota pada postingan komunitas.</p>
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-[#F7F4D5]">
                        <tr>
                            <th class="p-3">Pengguna</th>
                            <th class="p-3">Postingan</th>
                            <th class="p-3">Komentar</th>
                            <th class="p-3">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($komentar as $item)
                            <tr class="border-b border-[#839958]/20">
                                <td class="p-3">{{ $item->pengguna->nama ?? 'Pengguna' }}</td>
                                <td class="p-3">{{ $item->unggahan->judul ?? 'Postingan tidak tersedia' }}</td>
                                <td class="p-3">{{ $item->isi_komentar }}</td>
                                <td class="p-3">{{ $item->status_moderasi ?? '—' }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="p-6 text-center text-gray-500">Belum ada komentar.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </main>
</body>
</html>
