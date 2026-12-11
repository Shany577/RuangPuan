<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Persetujuan Pendaftaran - RuangPuan</title>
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
                    class="block px-4 py-2.5 rounded-xl bg-[#839958] text-white font-semibold">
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
            @if (session('success'))
                <div class="bg-green-100 text-green-800 p-4 rounded-xl mb-5">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white rounded-2xl shadow-md p-6 mt-5">
                <h2 class="text-2xl font-bold mb-2">
                    Persetujuan Pendaftaran
                </h2>

                <p class="text-gray-500 text-sm mb-6">
                    Periksa dan kelola pendaftaran pengguna RuangPuan.
                </p>

                @if ($pendaftaran->isEmpty())
                    <p class="text-gray-600 text-center py-8">
                        Belum ada pendaftaran yang menunggu persetujuan.
                    </p>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left">
                            <thead class="bg-[#0A3323] text-white">
                                <tr>
                                    <th class="p-4">No</th>
                                    <th class="p-4">Nama</th>
                                    <th class="p-4">Email</th>
                                    <th class="p-4">Tanggal Daftar</th>
                                    <th class="p-4">Aksi</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach ($pendaftaran as $index => $user)
                                    <tr class="border-b hover:bg-[#F7F4D5]">
                                        <td class="p-4">{{ $index + 1 }}</td>
                                        <td class="p-4 font-semibold">{{ $user->nama }}</td>
                                        <td class="p-4">{{ $user->email }}</td>
                                        <td class="p-4">
                                            {{ $user->dibuat_pada ?? '-' }}
                                        </td>
                                        <td class="p-4">
                                            <div class="flex gap-2">
                                                <form
                                                    action="{{ route('admin.pendaftaran.status', $user->id_pengguna) }}"
                                                    method="POST">
                                                    @csrf
                                                    @method('PUT')
                                                    <input type="hidden"
                                                        name="status_akun"
                                                        value="aktif">

                                                    <button type="submit"
                                                        class="bg-[#839958] text-white px-3 py-2 rounded-lg">
                                                        Setujui
                                                    </button>
                                                </form>

                                                <form
                                                    action="{{ route('admin.pendaftaran.status', $user->id_pengguna) }}"
                                                    method="POST">
                                                    @csrf
                                                    @method('PUT')
                                                    <input type="hidden"
                                                        name="status_akun"
                                                        value="ditolak">

                                                    <button type="submit"
                                                        class="bg-[#D3968C] text-white px-3 py-2 rounded-lg">
                                                        Tolak
                                                    </button>
                                                </form>
                                            </div>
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