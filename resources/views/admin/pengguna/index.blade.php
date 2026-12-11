
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Akun Pengguna - RuangPuan</title>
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
                <a href="{{ route('admin.pengguna.index') }}" class="block px-4 py-2.5 rounded-xl bg-[#839958] text-white font-semibold">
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
        <main class="flex-1 pt-2 px-8 pb-8">

            <div class="bg-white rounded-2xl shadow-md p-6 mt-5">

                <h2 class="text-2xl font-bold mb-2">
                    Daftar Akun Pengguna
                </h2>

                <p class="text-gray-500 text-sm mb-6">
                    Lihat dan kelola status akun anggota RuangPuan.
                </p>

                @if (session('success'))
                    <div class="bg-[#839958]/20 border border-[#839958]
                                p-3 rounded-lg mb-4 text-sm">
                        {{ session('success') }}
                    </div>
                @endif

                @if ($pengguna->isEmpty())
                    <div class="text-center py-10 text-gray-500">
                        Belum ada akun pengguna.
                    </div>
                @else

                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left">

                            <thead class="bg-[#0A3323] text-white">
                                <tr>
                                    <th class="p-4">No.</th>
                                    <th class="p-4">Nama</th>
                                    <th class="p-4">Email</th>
                                    <th class="p-4">Status Akun</th>
                                    <th class="p-4">Aksi</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach ($pengguna as $index => $user)
                                    <tr class="border-b hover:bg-[#F7F4D5]">

                                        <td class="p-4">
                                            {{ $index + 1 }}
                                        </td>

                                        <td class="p-4 font-semibold">
                                            {{ $user->nama }}
                                        </td>

                                        <td class="p-4">
                                            {{ $user->email }}
                                        </td>

                                        <td class="p-4">
                                            @if ($user->status_akun === 'aktif')
                                                <span class="bg-[#839958]/20 text-[#0A3323]
                                                            px-3 py-1 rounded-full">
                                                    Aktif
                                                </span>
                                            @elseif ($user->status_akun === 'non aktif')
                                                <span class="bg-[#D3968C]/30 text-[#0A3323]
                                                            px-3 py-1 rounded-full">
                                                    Nonaktif
                                                </span>
                                            @elseif ($user->status_akun === 'menunggu')
                                                <span class="bg-yellow-100 text-yellow-800
                                                            px-3 py-1 rounded-full">
                                                    Menunggu
                                                </span>
                                            @else
                                                <span class="bg-gray-200 text-gray-700
                                                            px-3 py-1 rounded-full">
                                                    Ditolak
                                                </span>
                                            @endif
                                        </td>

                                        <td class="p-4">

                                            @if (in_array($user->status_akun, ['aktif', 'non aktif']))

                                                <form
                                                    action="{{ route('admin.pengguna.status', $user->id_pengguna) }}"
                                                    method="POST">

                                                    @csrf
                                                    @method('PUT')

                                                    @if ($user->status_akun === 'aktif')
                                                        <input type="hidden"
                                                            name="status_akun"
                                                            value="non aktif">

                                                        <button type="submit"
                                                            class="bg-[#D3968C] hover:opacity-80
                                                                px-3 py-2 rounded-lg font-semibold">
                                                            Nonaktifkan
                                                        </button>
                                                    @else
                                                        <input type="hidden"
                                                            name="status_akun"
                                                            value="aktif">

                                                        <button type="submit"
                                                            class="bg-[#839958] hover:opacity-80
                                                                px-3 py-2 rounded-lg text-white font-semibold">
                                                            Aktifkan
                                                        </button>
                                                    @endif

                                                </form>

                                            @else
                                                <span class="text-gray-400">
                                                    Dikelola melalui pendaftaran
                                                </span>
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
    </div>
</body>
</html>
