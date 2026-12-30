<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Komentar - RuangPuan</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#F7F4D5] text-[#0A3323] font-sans min-h-screen flex flex-col lg:flex-row">
    @include('admin.partials.sidebar')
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
