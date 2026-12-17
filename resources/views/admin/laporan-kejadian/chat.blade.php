<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chat Laporan - RuangPuan Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-[#F7F4D5] text-[#0A3323] font-sans min-h-screen flex">

    <aside class="hidden">
        <div>
            <h1 class="text-2xl font-bold text-[#F7F4D5] mb-8">
                RuangPuan Admin
            </h1>

            <nav class="space-y-3 text-sm">
                <a href="{{ route('admin.dashboard') }}" class="block px-4 py-3 rounded-xl hover:bg-[#839958]">
                    Dashboard Utama
                </a>

                <a href="{{ route('admin.laporan-kejadian.index') }}"
                   class="block px-4 py-3 rounded-xl bg-[#839958] font-semibold">
                    Tinjau Laporan Kejadian
                </a>

                <a href="{{ route('admin.riwayat-laporan.index') }}"
                   class="block px-4 py-3 rounded-xl hover:bg-[#839958]">
                    Riwayat Laporan
                </a>
            </nav>
        </div>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button class="w-full bg-[#D3968C] text-[#0A3323] font-semibold py-3 rounded-xl">
                Logout
            </button>
        </form>
    </aside>

    <main class="flex-1 min-w-0 p-6 md:p-8">

        <div class="max-w-5xl mx-auto space-y-5">

            <div class="flex justify-between items-center">
                <div>
                    <h2 class="text-2xl font-bold">
                        Chat Laporan Kejadian
                    </h2>
                    <p class="text-sm text-gray-500 mt-1">
                        Komunikasi dengan pengguna yang melaporkan kejadian.
                    </p>
                </div>

                <a href="{{ route('admin.laporan-kejadian.index') }}"
                   class="text-sm font-semibold text-green-800">
                    Kembali
                </a>
            </div>

            @if(session('success'))
                <div class="bg-green-100 text-green-800 p-4 rounded-xl text-sm">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="bg-red-100 text-red-700 p-4 rounded-xl text-sm">
                    @foreach($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <!-- INFORMASI LAPORAN -->
            <section class="bg-white rounded-2xl shadow-sm p-6 space-y-3">

                <h3 class="text-lg font-bold">
                    Informasi Pelaporan
                </h3>

                <div class="grid md:grid-cols-2 gap-4 text-sm">

                    <div>
                        <p class="text-gray-500">Nama Pelapor</p>
                        <p class="font-semibold">
                            {{ $laporan->pelapor->nama ?? '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-gray-500">Jenis Kejadian</p>
                        <p class="font-semibold">
                            {{ $laporan->jenis_kegiatan }}
                        </p>
                    </div>

                    <div>
                        <p class="text-gray-500">Tanggal Kejadian</p>
                        <p class="font-semibold">
                            {{ $laporan->tanggal_kejadian?->format('d-m-Y') ?? '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-gray-500">Tingkat Urgensi</p>
                        <p class="font-semibold">
                            {{ ucfirst($laporan->tingkat_urgensi ?? '-') }}
                        </p>
                    </div>

                </div>

                <div class="border-t pt-3">
                    <p class="text-sm text-gray-500 mb-1">
                        Kronologi Kejadian
                    </p>

                    <p class="text-sm whitespace-pre-line">
                        {{ $laporan->kronologi }}
                    </p>
                </div>

            </section>

            <!-- UPDATE STATUS -->
            <section class="bg-white rounded-2xl shadow-sm p-6 space-y-4">

                <h3 class="text-lg font-bold">
                    Update Progres Laporan
                </h3>

                <form action="{{ route('admin.laporan-kejadian.status', $laporan->id_laporan_kejadian) }}"
                      method="POST"
                      class="space-y-4">

                    @csrf
                    @method('PUT')

                    <div>
                        <label class="block text-sm font-semibold mb-2">
                            Status Laporan
                        </label>

                        <select name="status_laporan"
                                required
                                class="w-full border rounded-xl p-3 text-sm">

                            <option value="menunggu"
                                @selected(old('status_laporan', $laporan->status_laporan) == 'menunggu')>
                                Laporan diterima
                            </option>

                            <option value="ditinjau"
                                @selected(old('status_laporan', $laporan->status_laporan) == 'ditinjau')>
                                Sedang ditinjau admin
                            </option>

                            <option value="dirujuk"
                                @selected(old('status_laporan', $laporan->status_laporan) == 'dirujuk')>
                                Dirujuk ke lembaga bantuan
                            </option>

                            <option value="selesai"
                                @selected(old('status_laporan', $laporan->status_laporan) == 'selesai')>
                                Selesai
                            </option>

                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold mb-2">
                            Direktori Bantuan
                        </label>

                        <select name="direktori_bantuan_id_bantuan"
                                class="w-full border rounded-xl p-3 text-sm">

                            <option value="">
                                Tidak ada rujukan
                            </option>

                            @foreach($bantuan as $item)
                                <option value="{{ $item->id_bantuan }}"
                                    @selected(old('direktori_bantuan_id_bantuan', $laporan->direktori_bantuan_id_bantuan) == $item->id_bantuan)>
                                    {{ $item->nama_lembaga }}
                                </option>
                            @endforeach

                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold mb-2">
                            Catatan Admin untuk Pengguna
                        </label>

                        <textarea name="catatan_admin"
                                  rows="4"
                                  maxlength="2000"
                                  placeholder="Tuliskan perkembangan penanganan laporan..."
                                  class="w-full border rounded-xl p-3 text-sm">{{ old('catatan_admin', $laporan->catatan_admin) }}</textarea>
                    </div>

                    <div class="flex justify-end">
                        <button type="submit"
                                class="bg-[#0A3323] text-white px-6 py-3 rounded-xl font-semibold">
                            Simpan Update Laporan
                        </button>
                    </div>

                </form>

            </section>

            <!-- RIWAYAT CHAT -->
            <section class="bg-white rounded-2xl shadow-sm p-6 space-y-5">

                <div>
                    <h3 class="text-lg font-bold">
                        Percakapan dengan Pengguna
                    </h3>

                    <p class="text-sm text-gray-500">
                        Pesan antara admin dan pelapor.
                    </p>
                </div>

                <div class="space-y-4 min-h-40">

                    @forelse($pesan as $item)

                        <div class="flex {{ $item->id_pengirim == auth()->id() ? 'justify-end' : 'justify-start' }}">

                            <div class="max-w-xl w-full rounded-2xl p-4
                                {{ $item->id_pengirim == auth()->id()
                                    ? 'bg-[#E5EDD9]'
                                    : 'bg-gray-100' }}">

                                <p class="text-xs font-bold mb-2">
                                    {{ $item->nama_pengirim }}
                                    ({{ $item->peran_pengirim }})
                                </p>

                                @if($item->isi)
                                    <p class="text-sm whitespace-pre-line">
                                        {{ $item->isi }}
                                    </p>
                                @endif

                                @if($item->file_path)
                                    <a href="{{ route('chat.berkas', $item->id_pesan) }}"
                                       target="_blank"
                                       class="text-sm text-blue-700 underline block mt-2">
                                        Lihat Lampiran: {{ $item->file_nama }}
                                    </a>
                                @endif

                                <p class="text-xs text-gray-400 mt-3">
                                    {{ $item->dibuat_pada }}
                                </p>

                            </div>

                        </div>

                    @empty

                        <p class="text-center text-sm text-gray-500 py-8">
                            Belum ada percakapan dengan pengguna.
                        </p>

                    @endforelse

                </div>

                <!-- FORM KIRIM PESAN -->
                <div id="bawah" class="border-t pt-5">

                    <form action="{{ route('chat.kirim', $laporan->id_laporan_kejadian) }}"
                          method="POST"
                          enctype="multipart/form-data"
                          class="space-y-3">

                        @csrf

                        <textarea name="isi"
                                  rows="3"
                                  placeholder="Tulis balasan kepada pengguna..."
                                  class="w-full border rounded-xl p-3 text-sm"></textarea>

                        <div>
                            <label class="block text-sm font-semibold mb-2">
                                Lampiran (opsional)
                            </label>

                            <input type="file"
                                   name="berkas"
                                   accept=".jpg,.jpeg,.png,.webp,.pdf,.doc,.docx,.mp3,.m4a,.mp4"
                                   class="text-sm">
                        </div>

                        <div class="flex justify-end">
                            <button type="submit"
                                    class="bg-[#0A3323] text-white px-6 py-3 rounded-xl font-semibold">
                                Kirim Pesan
                            </button>
                        </div>

                    </form>

                </div>

            </section>

        </div>

    </main>

</body>
</html>
