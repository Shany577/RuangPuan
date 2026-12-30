<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Persetujuan Pendaftaran - RuangPuan</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#F7F4D5] text-[#0A3323] font-sans min-h-screen flex flex-col md:flex-row">

    <!-- Sidebar Menu Admin (Sesuai Use Case) -->
    @include('admin.partials.sidebar')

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