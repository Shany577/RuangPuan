<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - RuangPuan</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#F7F4D5] text-[#0A3323] font-sans min-h-screen flex flex-col md:flex-row">

    <!-- Sidebar Menu Admin (Sesuai Use Case) -->
    @include('admin.partials.sidebar')

    <!-- Konten Utama Admin -->
    <main class="flex-1 p-8">
        <div class="bg-white p-6 rounded-2xl shadow-md border-l-4 border-[#839958] mb-6">
            <h2 class="text-2xl font-bold">Selamat Datang, Admin!</h2>
            <p class="text-gray-600 text-sm mt-1">Gunakan panel di samping untuk mengelola komunitas, moderasi laporan, dan direktori bantuan RuangPuan.</p>
        </div>

        <!-- Ringkasan Kartu Moderasi -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-white p-6 rounded-2xl shadow-sm border-t-4 border-[#0A3323]">
                <h3 class="text-sm font-semibold text-gray-500">Persetujuan Pendaftaran</h3>
                <p class="text-3xl font-bold mt-2 text-[#0A3323]">{{ $jumlahPendaftaran ?? 0 }}</p>
                <p class="text-xs text-gray-400 mt-1">Menunggu verifikasi admin</p>
            </div>

            <div class="bg-white p-6 rounded-2xl shadow-sm border-t-4 border-[#D3968C]">
                <h3 class="text-sm font-semibold text-gray-500">Laporan Konten</h3>
                <p class="text-3xl font-bold mt-2 text-[#0A3323]">{{ $jumlahLaporanKonten ?? 0 }}</p>
                <p class="text-xs text-gray-400 mt-1">Perlu ditinjau</p>
            </div>

            <div class="bg-white p-6 rounded-2xl shadow-sm border-t-4 border-[#839958]">
                <h3 class="text-sm font-semibold text-gray-500">Laporan Kejadian</h3>
                <p class="text-3xl font-bold mt-2 text-[#0A3323]">{{ $jumlahLaporanKejadian ?? 0 }}</p>
                <p class="text-xs text-gray-400 mt-1">Laporan masuk</p>
            </div>
        </div>
    </main>

</body>
</html>
