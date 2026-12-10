<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Dashboard Pengguna - RuangPuan</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-[#F7F4D5] text-[#0A3323] font-sans min-h-screen flex flex-col lg:flex-row">

    <!-- SIDEBAR -->
    <aside class="w-full lg:w-64 bg-[#0A3323] text-white flex flex-col justify-between p-6 lg:min-h-screen shrink-0">
        <div>
            <div class="flex items-center justify-between mb-8">
                <div>
                    <h1 class="text-2xl font-bold tracking-wide text-[#F7F4D5]">RuangPuan</h1>
                    <p class="text-xs text-[#F7F4D5]/75 mt-0.5">Ruang Aman & Komunitas</p>
                </div>
                <span class="text-[11px] bg-[#839958]/30 text-[#F7F4D5] px-2.5 py-1 rounded-full">
                    Anggota
                </span>
            </div>

            <nav class="space-y-2 text-sm" id="sidebar-nav">

                <button type="button" onclick="switchSection('beranda')"
                    data-nav="beranda"
                    class="nav-item w-full text-left px-4 py-2.5 rounded-xl bg-[#839958] text-white font-semibold transition">
                    Beranda Komunitas
                </button>

                <button type="button" onclick="openModal('modal-postingan')"
                    class="nav-item w-full text-left px-4 py-2.5 rounded-xl hover:bg-[#839958]/30 transition">
                    + Buat Postingan
                </button>

                <button type="button" onclick="switchSection('postingan-saya')"
                    data-nav="postingan-saya"
                    class="nav-item w-full text-left px-4 py-2.5 rounded-xl hover:bg-[#839958]/30 transition">
                    Postingan Saya
                </button>

                <button type="button" onclick="switchSection('bantuan')"
                    data-nav="bantuan"
                    class="nav-item w-full text-left px-4 py-2.5 rounded-xl hover:bg-[#839958]/30 transition">
                    Direktori Bantuan
                </button>

                <button type="button" onclick="openModal('modal-lapor-konten')"
                    class="nav-item w-full text-left px-4 py-2.5 rounded-xl hover:bg-[#839958]/30 transition">
                    Laporkan Konten
                </button>

                <button type="button" onclick="openModal('modal-lapor-kejadian')"
                    class="nav-item w-full text-left px-4 py-2.5 rounded-xl hover:bg-[#839958]/30 transition">
                    Laporkan Kejadian
                </button>

            </nav>
        </div>

        <div class="pt-6 mt-8 border-t border-white/10 space-y-3">
            <div class="bg-white/10 rounded-xl p-3 text-xs">
                <p class="text-[#F7F4D5]/70">Masuk sebagai</p>
                <p class="font-semibold text-white truncate">
                    {{ Auth::user()->nama ?? 'Pengguna RuangPuan' }}
                </p>
            </div>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit"
                    class="w-full bg-[#D3968C] hover:bg-red-500 text-[#0A3323] hover:text-white font-semibold py-2 rounded-xl text-sm transition">
                    Logout
                </button>
            </form>
        </div>
    </aside>


    <!-- KONTEN UTAMA -->
    <main class="flex-1 p-5 md:p-8 space-y-6 max-w-6xl w-full mx-auto">

        <!-- NOTIFIKASI -->
        <div id="toast-banner"
            class="{{ session('success') || $errors->any() ? '' : 'hidden' }} bg-[#0A3323] text-[#F7F4D5] px-4 py-3 rounded-xl shadow-md text-sm flex items-center justify-between">

            <span id="toast-message">
                @if(session('success'))
                    {{ session('success') }}
                @elseif($errors->any())
                    {{ $errors->first() }}
                @endif
            </span>

            <button type="button" onclick="hideToast()"
                class="text-xs underline ml-4">
                Tutup
            </button>
        </div>


        <!-- HEADER -->
        <div class="bg-white p-6 rounded-2xl shadow-md border-l-4 border-[#839958] flex flex-col md:flex-row md:items-center md:justify-between gap-4">

            <div>
                <p class="text-xs uppercase tracking-wider font-semibold text-[#839958]">
                    Dashboard Pengguna
                </p>

                <h2 class="text-2xl font-bold text-[#0A3323] mt-0.5">
                    Halo, {{ Auth::user()->nama ?? 'Pengguna' }}!
                </h2>

                <p class="text-gray-600 text-sm mt-1">
                    Selamat datang di beranda komunitas RuangPuan.
                    Bagikan cerita, beri dukungan, atau akses bantuan dengan aman.
                </p>
            </div>

            <div class="flex flex-wrap gap-3">

                <button type="button" onclick="openModal('modal-postingan')"
                    class="bg-[#839958] hover:bg-[#0A3323] text-white font-semibold px-4 py-2.5 rounded-xl text-sm transition shadow-sm">
                    + Buat Postingan
                </button>

                <button type="button" onclick="openModal('modal-lapor-kejadian')"
                    class="bg-[#D3968C] hover:bg-[#0A3323] text-[#0A3323] hover:text-white font-semibold px-4 py-2.5 rounded-xl text-sm transition shadow-sm">
                    Lapor Kejadian
                </button>

            </div>
        </div>


        <!-- STATISTIK -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">

            <div class="bg-white p-4 rounded-2xl shadow-sm border border-[#839958]/20">
                <p class="text-xs text-gray-500">Total Postingan Komunitas</p>
                <p id="stat-total-post" class="text-2xl font-bold text-[#0A3323] mt-1">0</p>
            </div>

            <div class="bg-white p-4 rounded-2xl shadow-sm border border-[#839958]/20">
                <p class="text-xs text-gray-500">Postingan Saya</p>
                <p id="stat-my-post" class="text-2xl font-bold text-[#839958] mt-1">0</p>
            </div>

            <div class="bg-white p-4 rounded-2xl shadow-sm border border-[#839958]/20">
                <p class="text-xs text-gray-500">Kategori Layanan Bantuan</p>
                <p class="text-2xl font-bold text-[#0A3323] mt-1">3</p>
            </div>

        </div>


        <!-- ================================= -->
        <!-- BERANDA KOMUNITAS -->
        <!-- ================================= -->

        <section id="section-beranda" class="space-y-4">

            <!-- FILTER DAN PENCARIAN -->
            <div class="bg-white p-4 rounded-2xl shadow-sm flex flex-col md:flex-row md:items-center md:justify-between gap-3">

                <div class="flex flex-wrap gap-2" id="category-filters">

                    <button type="button" onclick="setCategory('Semua')"
                        data-cat="Semua"
                        class="cat-btn px-3.5 py-1.5 rounded-full text-xs font-semibold bg-[#0A3323] text-white transition">
                        Semua
                    </button>

                    @foreach ($kategori->unique('nama_kategori') as $item)

                        <button type="button"
                            onclick="setCategory(@js($item->nama_kategori))"
                            data-cat="{{ $item->nama_kategori }}"
                            class="cat-btn px-3.5 py-1.5 rounded-full text-xs font-semibold bg-[#F7F4D5] text-[#0A3323] hover:bg-[#839958]/30 transition">

                            {{ $item->nama_kategori }}

                        </button>

                    @endforeach

                </div>

                <input type="text" id="search-input"
                    oninput="renderPosts()"
                    placeholder="Cari topik atau kata kunci..."
                    class="w-full md:w-64 px-3.5 py-2 text-xs rounded-xl border border-gray-200 focus:outline-none focus:border-[#839958]">

            </div>


            <div class="flex items-center justify-between">
                <h3 id="feed-heading" class="text-xl font-bold text-[#0A3323]">
                    Beranda Komunitas
                </h3>

                <span id="feed-count" class="text-xs text-gray-500"></span>
            </div>

            <div id="posts-container" class="space-y-4"></div>

        </section>


        <!-- ================================= -->
        <!-- DIREKTORI BANTUAN -->
        <!-- ================================= -->

        <section id="section-bantuan"
            class="hidden bg-white rounded-3xl shadow-lg border-2 border-[#839958]/40 overflow-hidden">

            <!-- HEADER DIREKTORI -->
            <div class="bg-[#0A3323] text-white p-7 md:p-9">

                <span class="inline-block bg-[#839958] text-white text-xs font-semibold px-3 py-1.5 rounded-full mb-3">
                    PUSAT INFORMASI BANTUAN
                </span>

                <h3 class="text-2xl md:text-3xl font-bold text-[#F7F4D5]">
                    Direktori Bantuan RuangPuan
                </h3>

                <p class="text-sm text-white/80 mt-2 max-w-2xl leading-relaxed">
                    Temukan informasi layanan konseling, pendampingan hukum,
                    dan bantuan darurat. Kamu tidak harus menghadapi masalah sendirian.
                </p>

                <div class="mt-5 flex flex-wrap gap-3">

                    <span class="text-xs bg-white/10 px-3 py-2 rounded-lg">
                        3 Kategori Layanan
                    </span>

                    <span class="text-xs bg-white/10 px-3 py-2 rounded-lg">
                        Informasi Lembaga
                    </span>

                    <span class="text-xs bg-white/10 px-3 py-2 rounded-lg">
                        Akses Bantuan
                    </span>

                </div>
            </div>


            <div class="p-6 md:p-8 space-y-7">

                <div>
                    <h4 class="text-xl font-bold text-[#0A3323]">
                        Temukan Layanan yang Kamu Butuhkan
                    </h4>

                    <p class="text-sm text-gray-500 mt-1">
                        Pilih kategori untuk mengetahui fungsi layanan,
                        langkah mendapatkan bantuan, dan informasi lebih lanjut.
                    </p>
                </div>


                <!-- TIGA KATEGORI LAYANAN -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-5">


                    <!-- KATEGORI 1: KONSELING -->
                    <div class="p-5 rounded-2xl bg-[#F7F4D5] border border-[#839958]/40 hover:shadow-lg hover:-translate-y-1 transition space-y-4 flex flex-col">

                        <div class="flex items-center justify-between">

                            <span class="text-xs font-bold bg-[#839958] text-white px-3 py-1.5 rounded-full">
                                KONSELING
                            </span>

                            <span class="text-3xl">💚</span>

                        </div>

                        <h4 class="font-bold text-lg text-[#0A3323]">
                            Layanan Konseling Sebaya
                        </h4>

                        <p class="text-sm text-gray-600 leading-relaxed flex-1">
                            Ruang berbagi cerita dan mendapatkan dukungan
                            emosional melalui pendekatan empatik dan saling menghargai.
                        </p>

                        <div class="text-xs text-[#0A3323] bg-white/70 p-3 rounded-xl">
                            <strong>Fokus layanan:</strong>
                            <p class="mt-1">Dukungan emosional dan tempat bercerita.</p>
                        </div>

                        <button type="button"
                            onclick="showServiceDetail('konseling')"
                            class="w-full bg-[#839958] hover:bg-[#0A3323] text-white font-semibold py-3 rounded-xl text-sm transition">

                            Lihat Detail Layanan →

                        </button>

                    </div>


                    <!-- KATEGORI 2: HUKUM -->
                    <div class="p-5 rounded-2xl bg-[#F7F4D5] border border-[#839958]/40 hover:shadow-lg hover:-translate-y-1 transition space-y-4 flex flex-col">

                        <div class="flex items-center justify-between">

                            <span class="text-xs font-bold bg-[#0A3323] text-white px-3 py-1.5 rounded-full">
                                PENDAMPINGAN
                            </span>

                            <span class="text-3xl">⚖️</span>

                        </div>

                        <h4 class="font-bold text-lg text-[#0A3323]">
                            Bantuan Hukum & Advokasi
                        </h4>

                        <p class="text-sm text-gray-600 leading-relaxed flex-1">
                            Informasi awal mengenai hak, perlindungan diri,
                            serta rujukan untuk mendapatkan pendampingan hukum.
                        </p>

                        <div class="text-xs text-[#0A3323] bg-white/70 p-3 rounded-xl">
                            <strong>Fokus layanan:</strong>
                            <p class="mt-1">Informasi hak dan rujukan hukum.</p>
                        </div>

                        <button type="button"
                            onclick="showServiceDetail('hukum')"
                            class="w-full bg-[#0A3323] hover:bg-[#839958] text-white font-semibold py-3 rounded-xl text-sm transition">

                            Lihat Detail Layanan →

                        </button>

                    </div>


                    <!-- KATEGORI 3: DARURAT -->
                    <div class="p-5 rounded-2xl bg-[#FDF0ED] border border-[#D3968C] hover:shadow-lg hover:-translate-y-1 transition space-y-4 flex flex-col">

                        <div class="flex items-center justify-between">

                            <span class="text-xs font-bold bg-[#D3968C] text-[#0A3323] px-3 py-1.5 rounded-full">
                                DARURAT
                            </span>

                            <span class="text-3xl">🆘</span>

                        </div>

                        <h4 class="font-bold text-lg text-[#0A3323]">
                            Saluran Respons Cepat
                        </h4>

                        <p class="text-sm text-gray-600 leading-relaxed flex-1">
                            Sarana pelaporan kejadian yang membutuhkan perhatian
                            agar informasi dapat diteruskan melalui mekanisme yang tersedia.
                        </p>

                        <div class="text-xs text-[#0A3323] bg-white/70 p-3 rounded-xl">
                            <strong>Fokus layanan:</strong>
                            <p class="mt-1">Pelaporan kejadian dan informasi situasi.</p>
                        </div>

                        <button type="button"
                            onclick="showServiceDetail('darurat')"
                            class="w-full bg-[#D3968C] hover:bg-[#0A3323] text-[#0A3323] hover:text-white font-semibold py-3 rounded-xl text-sm transition">

                            Lihat Detail Layanan →

                        </button>

                    </div>

                </div>


                <!-- INFORMASI LEMBAGA -->
                <div id="info-lembaga"
                    class="pt-7 border-t border-[#839958]/30 space-y-4">

                    <div>
                        <span class="text-xs font-bold text-[#839958] uppercase tracking-wider">
                            Direktori Mitra
                        </span>

                        <h4 class="text-xl font-bold text-[#0A3323] mt-1">
                            Informasi Lembaga Bantuan
                        </h4>

                        <p class="text-sm text-gray-500 mt-1">
                            Informasi lembaga, kontak, alamat, dan tautan layanan
                            yang tersedia dalam database RuangPuan.
                        </p>
                    </div>


                    @if(isset($direktoriBantuan) && $direktoriBantuan->count() > 0)

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                            @foreach($direktoriBantuan as $bantuan)

                                <div class="p-5 bg-[#F7F4D5]/70 border border-[#839958]/30 rounded-2xl space-y-3">

                                    <div class="flex items-start justify-between gap-3">

                                        <h5 class="font-bold text-[#0A3323] text-base">
                                            {{ $bantuan->nama_lembaga }}
                                        </h5>

                                        <span class="text-xl">🏢</span>

                                    </div>

                                    <p class="text-sm text-gray-600 leading-relaxed">
                                        {{ $bantuan->deskripsi ?: 'Informasi layanan belum tersedia.' }}
                                    </p>

                                    @if($bantuan->kontak)
                                        <div class="text-sm text-gray-700">
                                            <strong>Kontak:</strong>
                                            <p>{{ $bantuan->kontak }}</p>
                                        </div>
                                    @endif

                                    @if($bantuan->alamat)
                                        <div class="text-sm text-gray-700">
                                            <strong>Alamat:</strong>
                                            <p>{{ $bantuan->alamat }}</p>
                                        </div>
                                    @endif

                                    @if($bantuan->tautan)
                                        <a href="{{ $bantuan->tautan }}"
                                            target="_blank"
                                            rel="noopener noreferrer"
                                            class="inline-flex items-center justify-center w-full text-center bg-[#0A3323] hover:bg-[#839958] text-white font-semibold text-sm py-2.5 px-4 rounded-xl transition">

                                            Kunjungi Layanan →

                                        </a>
                                    @endif

                                </div>

                            @endforeach

                        </div>

                    @else

                        <div class="bg-[#F7F4D5]/60 border border-dashed border-[#839958] p-5 rounded-xl text-sm text-gray-600">

                            <p class="font-semibold text-[#0A3323]">
                                Belum ada informasi lembaga tambahan.
                            </p>

                            <p class="mt-1">
                                Informasi lembaga bantuan belum tersedia di database.
                                Silakan gunakan informasi tiga kategori layanan di atas.
                            </p>

                        </div>

                    @endif

                </div>


                <!-- INFORMASI KEAMANAN -->
                <div class="bg-[#0A3323] text-white p-5 rounded-2xl">

                    <div class="flex gap-3 items-start">

                        <span class="text-2xl">🔒</span>

                        <div>
                            <h4 class="font-bold text-[#F7F4D5]">
                                Utamakan Keamanan Dirimu
                            </h4>

                            <p class="text-sm text-white/80 mt-1 leading-relaxed">
                                Bagikan informasi pribadi seperlunya.
                                Jika berada dalam bahaya langsung, prioritaskan
                                keselamatan dan hubungi layanan darurat setempat.
                                Formulir RuangPuan bukan pengganti layanan darurat.
                            </p>
                        </div>

                    </div>

                </div>

            </div>

        </section>

    </main>



    <!-- ================================= -->
    <!-- MODAL DETAIL LAYANAN -->
    <!-- ================================= -->

    <div id="modal-detail-layanan"
        class="fixed inset-0 bg-black/60 hidden items-center justify-center p-4 z-50"
        role="dialog"
        aria-modal="true"
        aria-labelledby="detail-title"
        onclick="if(event.target === this) closeModal('modal-detail-layanan')">

        <div class="bg-white rounded-3xl max-w-xl w-full max-h-[90vh] overflow-y-auto shadow-2xl">

            <!-- HEADER MODAL -->
            <div class="bg-[#0A3323] text-white p-6 rounded-t-3xl">

                <div class="flex items-start justify-between gap-3">

                    <div>
                        <span id="detail-category"
                            class="inline-block text-xs font-bold bg-[#839958] px-3 py-1.5 rounded-full mb-3">
                            KATEGORI LAYANAN
                        </span>

                        <h3 id="detail-title"
                            class="text-xl md:text-2xl font-bold text-[#F7F4D5]">
                            Detail Layanan
                        </h3>
                    </div>

                    <button type="button"
                        onclick="closeModal('modal-detail-layanan')"
                        aria-label="Tutup detail"
                        class="text-white/80 hover:text-white text-3xl leading-none">
                        &times;
                    </button>

                </div>

                <p id="detail-description"
                    class="text-sm text-white/80 mt-3 leading-relaxed">
                </p>

            </div>


            <!-- ISI MODAL -->
            <div class="p-6 space-y-5">

                <!-- TUJUAN -->
                <div>
                    <h4 class="font-bold text-[#0A3323] flex items-center gap-2">
                        <span>🎯</span> Tujuan Layanan
                    </h4>

                    <p id="detail-purpose"
                        class="text-sm text-gray-600 mt-2 leading-relaxed">
                    </p>
                </div>


                <div class="border-t border-gray-100"></div>


                <!-- BENTUK BANTUAN -->
                <div>
                    <h4 class="font-bold text-[#0A3323] flex items-center gap-2">
                        <span>🤝</span> Bentuk Bantuan
                    </h4>

                    <ul id="detail-benefits"
                        class="mt-3 space-y-2 text-sm text-gray-600 list-disc pl-5">
                    </ul>
                </div>


                <div class="border-t border-gray-100"></div>


                <!-- CARA MENDAPATKAN BANTUAN -->
                <div>
                    <h4 class="font-bold text-[#0A3323] flex items-center gap-2">
                        <span>📋</span> Cara Mendapatkan Bantuan
                    </h4>

                    <ol id="detail-steps"
                        class="mt-3 space-y-2 text-sm text-gray-600 list-decimal pl-5">
                    </ol>
                </div>


                <div class="border-t border-gray-100"></div>


                <!-- CATATAN -->
                <div class="bg-[#F7F4D5] p-4 rounded-xl">

                    <h4 class="font-bold text-sm text-[#0A3323]">
                        ℹ️ Informasi Penting
                    </h4>

                    <p id="detail-note"
                        class="text-xs text-gray-600 mt-2 leading-relaxed">
                    </p>

                </div>


                <!-- TOMBOL AKSI -->
                <div class="space-y-2">

                    <button type="button"
                        id="detail-primary-action"
                        class="w-full bg-[#839958] hover:bg-[#0A3323] text-white font-semibold py-3 rounded-xl text-sm transition">
                        Lihat Informasi Lembaga →
                    </button>

                    <button type="button"
                        onclick="closeModal('modal-detail-layanan')"
                        class="w-full border border-gray-200 hover:bg-gray-50 text-gray-600 font-semibold py-3 rounded-xl text-sm transition">
                        Tutup Detail
                    </button>

                </div>

            </div>

        </div>

    </div>



    <!-- ================================= -->
    <!-- MODAL BUAT POSTINGAN -->
    <!-- ================================= -->

    <div id="modal-postingan"
        class="fixed inset-0 bg-black/50 hidden items-center justify-center p-4 z-50"
        onclick="if(event.target === this) closeModal('modal-postingan')">

        <div class="bg-white rounded-2xl max-w-lg w-full p-6 space-y-4 shadow-xl">

            <div class="flex items-center justify-between">

                <h3 class="text-lg font-bold text-[#0A3323]">
                    Buat Postingan Baru
                </h3>

                <button type="button"
                    onclick="closeModal('modal-postingan')"
                    class="text-gray-400 text-xl">
                    &times;
                </button>

            </div>

            <form action="{{ route('pengguna.postingan.store') }}"
                method="POST"
                class="space-y-3 text-sm">

                @csrf

                <div>
                    <label class="block font-medium mb-1">
                        Judul Postingan
                    </label>

                    <input type="text"
                        name="judul"
                        maxlength="100"
                        required
                        value="{{ old('judul') }}"
                        placeholder="Contoh: Tips menjaga batas aman saat beraktivitas"
                        class="w-full px-3.5 py-2 rounded-xl border border-gray-200 focus:border-[#839958] focus:outline-none">
                </div>


                <div>
                    <label class="block font-medium mb-1">
                        Kategori
                    </label>

                    <select name="kategori_id_kategori1"
                        required
                        class="w-full px-3.5 py-2 rounded-xl border border-gray-200">

                        @foreach ($kategori->unique('nama_kategori') as $item)

                            <option value="{{ $item->id_kategori }}"
                                {{ old('kategori_id_kategori1') == $item->id_kategori ? 'selected' : '' }}>

                                {{ $item->nama_kategori }}

                            </option>

                        @endforeach

                    </select>
                </div>


                <div>
                    <label class="block font-medium mb-1">
                        Isi Cerita / Informasi
                    </label>

                    <textarea name="isi"
                        rows="4"
                        required
                        placeholder="Tuliskan cerita atau pengalamanmu..."
                        class="w-full px-3.5 py-2 rounded-xl border border-gray-200 focus:border-[#839958] focus:outline-none">{{ old('isi') }}</textarea>
                </div>


                <div class="flex justify-end gap-2">

                    <button type="button"
                        onclick="closeModal('modal-postingan')"
                        class="px-4 py-2 border rounded-xl">
                        Batal
                    </button>

                    <button type="submit"
                        class="px-4 py-2 rounded-xl bg-[#839958] hover:bg-[#0A3323] text-white font-semibold">
                        Publikasikan
                    </button>

                </div>

            </form>

        </div>

    </div>



    <!-- ================================= -->
    <!-- MODAL LAPOR KONTEN -->
    <!-- ================================= -->

    <div id="modal-lapor-konten"
        class="fixed inset-0 bg-black/50 hidden items-center justify-center p-4 z-50"
        onclick="if(event.target === this) closeModal('modal-lapor-konten')">

        <div class="bg-white rounded-2xl max-w-md w-full p-6 space-y-4">

            <div class="flex justify-between items-center">

                <h3 class="font-bold text-lg">
                    Laporkan Konten
                </h3>

                <button type="button"
                    onclick="closeModal('modal-lapor-konten')"
                    class="text-xl">
                    &times;
                </button>

            </div>

            <form onsubmit="handleReport(event, 'modal-lapor-konten')"
                class="space-y-3 text-sm">

                <div>
                    <label class="block mb-1 font-medium">
                        Alasan Pelaporan
                    </label>

                    <select id="report-reason"
                        required
                        class="w-full p-2 border rounded-xl">

                        <option value="Konten tidak pantas atau melanggar aturan komunitas">
                            Konten tidak pantas atau melanggar aturan komunitas
                        </option>

                        <option value="Informasi menyesatkan">
                            Informasi menyesatkan
                        </option>

                        <option value="Spam atau promosi tidak relevan">
                            Spam atau promosi tidak relevan
                        </option>

                    </select>
                </div>


                <div>
                    <label class="block mb-1 font-medium">
                        Catatan Tambahan
                    </label>

                    <textarea id="report-note"
                        rows="3"
                        class="w-full p-2 border rounded-xl"
                        placeholder="Jelaskan alasan pelaporan jika diperlukan..."></textarea>
                </div>


                <p class="text-xs text-gray-500">
                    Formulir ini belum terhubung ke penyimpanan laporan.
                    Pengiriman belum dilakukan.
                </p>


                <div class="flex justify-end gap-2">

                    <button type="button"
                        onclick="closeModal('modal-lapor-konten')"
                        class="px-4 py-2 border rounded-xl">
                        Batal
                    </button>

                    <button type="submit"
                        class="px-4 py-2 bg-[#D3968C] rounded-xl font-semibold">
                        Proses Laporan
                    </button>

                </div>

            </form>

        </div>

    </div>



    <!-- ================================= -->
    <!-- MODAL LAPOR KEJADIAN -->
    <!-- ================================= -->

    <div id="modal-lapor-kejadian"
        class="fixed inset-0 bg-black/50 hidden items-center justify-center p-4 z-50"
        onclick="if(event.target === this) closeModal('modal-lapor-kejadian')">

        <div class="bg-white rounded-2xl max-w-md w-full p-6 space-y-4">

            <div class="flex justify-between items-center">

                <h3 class="font-bold text-lg">
                    Laporkan Kejadian
                </h3>

                <button type="button"
                    onclick="closeModal('modal-lapor-kejadian')"
                    class="text-xl">
                    &times;
                </button>

            </div>

            <form onsubmit="handleReport(event, 'modal-lapor-kejadian')"
                class="space-y-3 text-sm">

                <div>
                    <label class="block mb-1 font-medium">
                        Waktu / Lokasi Kejadian
                    </label>

                    <input type="text"
                        id="incident-location"
                        required
                        placeholder="Contoh: Hari ini, area kampus / transportasi umum"
                        class="w-full p-2 border rounded-xl">
                </div>


                <div>
                    <label class="block mb-1 font-medium">
                        Kronologi Singkat
                    </label>

                    <textarea id="incident-story"
                        rows="4"
                        required
                        placeholder="Ceritakan kejadian secara singkat..."
                        class="w-full p-2 border rounded-xl"></textarea>
                </div>


                <p class="text-xs text-gray-500">
                    Formulir ini belum terhubung ke database laporan.
                    Laporan belum dikirim atau disimpan.
                </p>


                <div class="flex justify-end gap-2">

                    <button type="button"
                        onclick="closeModal('modal-lapor-kejadian')"
                        class="px-4 py-2 border rounded-xl">
                        Batal
                    </button>

                    <button type="submit"
                        class="px-4 py-2 bg-[#0A3323] text-white rounded-xl font-semibold">
                        Proses Laporan
                    </button>

                </div>

            </form>

        </div>

    </div>



    <!-- ================================= -->
    <!-- JAVASCRIPT -->
    <!-- ================================= -->

    <script>

        const csrfToken = @json(csrf_token());

        const commentRouteTemplate = @json(
            route('pengguna.komentar.store', ['id' => 'POST_ID_PLACEHOLDER'])
        );

        let posts = @json($posts);

        let activeCategory = 'Semua';
        let onlyMyPosts = false;


        // =================================
        // DATA DETAIL TIGA LAYANAN
        // =================================

        const services = {

            konseling: {

                category: 'KONSELING',

                title: 'Layanan Konseling Sebaya',

                description:
                    'Layanan pendampingan empatik yang menyediakan ruang aman untuk berbagi cerita, menyampaikan perasaan, dan memperoleh dukungan emosional.',

                purpose:
                    'Membantu pengguna mendapatkan dukungan emosional, merasa didengarkan, dan memperoleh ruang untuk menceritakan permasalahan tanpa takut dihakimi.',

                benefits: [
                    'Ruang untuk berbagi cerita dan pengalaman.',
                    'Dukungan emosional melalui komunikasi yang empatik.',
                    'Tempat untuk menyampaikan perasaan dan keresahan.',
                    'Informasi rujukan bantuan lanjutan apabila diperlukan.'
                ],

                steps: [
                    'Baca informasi lembaga bantuan yang tersedia di direktori RuangPuan.',
                    'Pilih lembaga atau layanan yang sesuai dengan kebutuhanmu.',
                    'Hubungi kontak atau kunjungi tautan lembaga jika tersedia.',
                    'Sampaikan kebutuhan bantuan sesuai kenyamananmu.'
                ],

                note:
                    'Konseling sebaya merupakan dukungan awal, bukan pengganti diagnosis atau penanganan profesional. Ketersediaan jadwal dan tenaga pendamping mengikuti informasi masing-masing lembaga.',

                actionText: 'Lihat Informasi Lembaga →',

                action: 'directory'

            },


            hukum: {

                category: 'PENDAMPINGAN',

                title: 'Bantuan Hukum & Advokasi',

                description:
                    'Layanan informasi awal dan rujukan untuk membantu pengguna memahami hak, perlindungan diri, serta pilihan pendampingan hukum.',

                purpose:
                    'Memberikan akses informasi mengenai hak dan perlindungan serta membantu pengguna menemukan lembaga yang dapat memberikan pendampingan sesuai permasalahan.',

                benefits: [
                    'Informasi awal mengenai hak dan perlindungan hukum.',
                    'Informasi mengenai pilihan pendampingan hukum.',
                    'Rujukan menuju lembaga atau layanan yang relevan.',
                    'Informasi kontak lembaga bantuan yang tersedia.'
                ],

                steps: [
                    'Identifikasi kebutuhan informasi atau pendampingan yang diperlukan.',
                    'Periksa daftar lembaga bantuan pada direktori RuangPuan.',
                    'Pilih lembaga yang sesuai dan periksa informasi kontaknya.',
                    'Hubungi lembaga untuk menanyakan prosedur dan ketersediaan pendampingan.'
                ],

                note:
                    'Informasi pada direktori merupakan informasi awal. Prosedur, persyaratan, dan ketersediaan pendampingan mengikuti ketentuan masing-masing lembaga.',

                actionText: 'Lihat Informasi Lembaga →',

                action: 'directory'

            },


            darurat: {

                category: 'DARURAT',

                title: 'Saluran Respons Cepat',

                description:
                    'Sarana untuk menyampaikan informasi kejadian atau situasi yang membutuhkan perhatian dan tindak lanjut melalui fitur pelaporan RuangPuan.',

                purpose:
                    'Membantu pengguna menyampaikan informasi kejadian agar dapat ditindaklanjuti sesuai mekanisme pengelolaan laporan yang tersedia.',

                benefits: [
                    'Sarana menyampaikan informasi kejadian.',
                    'Pencatatan kronologi singkat melalui formulir pelaporan.',
                    'Penyampaian informasi lokasi atau waktu kejadian.',
                    'Mendukung pengelolaan laporan oleh pengelola platform apabila fitur backend telah dihubungkan.'
                ],

                steps: [
                    'Pastikan keselamatan diri dan orang yang membutuhkan pertolongan.',
                    'Buka formulir Laporkan Kejadian.',
                    'Isi informasi waktu atau lokasi kejadian.',
                    'Tuliskan kronologi secara singkat dan jelas.',
                    'Gunakan layanan darurat resmi setempat jika membutuhkan pertolongan segera.'
                ],

                note:
                    'Fitur formulir pada tampilan ini belum terhubung ke database. Mengisi formulir belum berarti laporan telah diterima. RuangPuan bukan pengganti layanan darurat resmi.',

                actionText: 'Buka Formulir Laporan →',

                action: 'report'

            }

        };


        // =================================
        // FUNGSI KEAMANAN HTML
        // =================================

        function escapeHtml(value) {

            return String(value ?? '').replace(/[&<>"']/g, character => ({

                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'

            })[character]);

        }


        // =================================
        // NAVIGASI HALAMAN
        // =================================

        function switchSection(mode) {

            onlyMyPosts = mode === 'postingan-saya';

            const beranda = document.getElementById('section-beranda');

            const bantuan = document.getElementById('section-bantuan');

            const showBantuan = mode === 'bantuan';

            beranda.classList.toggle('hidden', showBantuan);

            bantuan.classList.toggle('hidden', !showBantuan);


            document.getElementById('feed-heading').textContent =
                onlyMyPosts ? 'Postingan Saya' : 'Beranda Komunitas';


            document.querySelectorAll('.nav-item').forEach(button => {

                const selected = button.dataset.nav === mode;

                button.classList.toggle('bg-[#839958]', selected);

                button.classList.toggle('text-white', selected);

                button.classList.toggle('font-semibold', selected);

            });


            if (showBantuan) {

                bantuan.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });

            } else {

                renderPosts();

                beranda.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });

            }

        }


        // =================================
        // FILTER KATEGORI
        // =================================

        function setCategory(category) {

            activeCategory = category;

            document.querySelectorAll('.cat-btn').forEach(button => {

                const selected = button.dataset.cat === category;

                button.classList.toggle('bg-[#0A3323]', selected);

                button.classList.toggle('text-white', selected);

                button.classList.toggle('bg-[#F7F4D5]', !selected);

                button.classList.toggle('text-[#0A3323]', !selected);

            });

            renderPosts();

        }


        // =================================
        // MENAMPILKAN DETAIL LAYANAN
        // =================================

        function showServiceDetail(type) {

            const service = services[type];

            if (!service) return;


            document.getElementById('detail-category').textContent =
                service.category;

            document.getElementById('detail-title').textContent =
                service.title;

            document.getElementById('detail-description').textContent =
                service.description;

            document.getElementById('detail-purpose').textContent =
                service.purpose;

            document.getElementById('detail-note').textContent =
                service.note;


            // DAFTAR BENTUK BANTUAN

            document.getElementById('detail-benefits').innerHTML =

                service.benefits.map(item => `

                    <li>${escapeHtml(item)}</li>

                `).join('');


            // LANGKAH MENDAPATKAN BANTUAN

            document.getElementById('detail-steps').innerHTML =

                service.steps.map(item => `

                    <li>${escapeHtml(item)}</li>

                `).join('');


            // TOMBOL AKSI

            const actionButton =
                document.getElementById('detail-primary-action');

            actionButton.textContent = service.actionText;

            actionButton.onclick = function() {

                closeModal('modal-detail-layanan');

                if (service.action === 'directory') {

                    setTimeout(() => {

                        document.getElementById('info-lembaga')
                            .scrollIntoView({
                                behavior: 'smooth',
                                block: 'start'
                            });

                    }, 200);

                }

                if (service.action === 'report') {

                    setTimeout(() => {

                        openModal('modal-lapor-kejadian');

                    }, 200);

                }

            };


            openModal('modal-detail-layanan');

        }


        // =================================
        // LIKE POSTINGAN
        // =================================

        function toggleLike(id) {

            const post = posts.find(
                item => Number(item.id) === Number(id)
            );

            if (!post) return;


            post.liked = !post.liked;

            post.likes = Math.max(
                0,
                Number(post.likes || 0) + (post.liked ? 1 : -1)
            );

            renderPosts();

            showToast(
                'Like ini masih sementara dan belum disimpan ke database.'
            );

        }


        // =================================
        // KOMENTAR
        // =================================

        function toggleComments(id) {

            const post = posts.find(
                item => Number(item.id) === Number(id)
            );

            if (!post) return;

            post.showComments = !post.showComments;

            renderPosts();

        }


        // =================================
        // HAPUS POSTINGAN DARI TAMPILAN
        // =================================

        function deletePost(id) {

            if (!confirm(
                'Yakin ingin menyembunyikan postingan ini dari tampilan?'
            )) return;


            posts = posts.filter(
                item => Number(item.id) !== Number(id)
            );

            renderPosts();

            showToast(
                'Postingan disembunyikan sementara. Belum dihapus dari database.'
            );

        }


        // =================================
        // LAPORAN
        // =================================

        function handleReport(event, modalId) {

            event.preventDefault();

            showToast(
                'Formulir laporan belum terhubung ke database. Laporan belum dikirim.'
            );

            // Data formulir tidak dihapus agar pengguna
            // tidak kehilangan informasi yang sudah diisi.

            closeModal(modalId);

        }


        // =================================
        // MODAL
        // =================================

        function openModal(id) {

            const element = document.getElementById(id);

            if (!element) return;

            element.classList.remove('hidden');

            element.classList.add('flex');

            document.body.classList.add('overflow-hidden');

        }


        function closeModal(id) {

            const element = document.getElementById(id);

            if (!element) return;

            element.classList.add('hidden');

            element.classList.remove('flex');


            const anyOpen = document.querySelector(
                '[id^="modal-"].flex'
            );

            if (!anyOpen) {

                document.body.classList.remove('overflow-hidden');

            }

        }


        // Tutup modal menggunakan tombol Escape

        document.addEventListener('keydown', function(event) {

            if (event.key === 'Escape') {

                document.querySelectorAll('[id^="modal-"].flex')
                    .forEach(modal => closeModal(modal.id));

            }

        });


        // =================================
        // NOTIFIKASI
        // =================================

        function showToast(message) {

            const banner = document.getElementById('toast-banner');

            document.getElementById('toast-message').textContent = message;

            banner.classList.remove('hidden');

        }


        function hideToast() {

            document.getElementById('toast-banner')
                .classList.add('hidden');

        }


        // =================================
        // STATISTIK
        // =================================

        function updateStats() {

            document.getElementById('stat-total-post').textContent =
                posts.length;

            document.getElementById('stat-my-post').textContent =

                posts.filter(post => post.isMine).length;

        }


        // =================================
        // MENAMPILKAN POSTINGAN
        // =================================

        function renderPosts() {

            const searchInput =
                document.getElementById('search-input');

            const query =
                searchInput.value.toLowerCase().trim();


            const filteredPosts = posts.filter(post => {

                const matchMine =
                    !onlyMyPosts || post.isMine;

                const matchCategory =
                    activeCategory === 'Semua' ||
                    post.category === activeCategory;

                const matchSearch =
                    !query ||

                    String(post.title || '')
                        .toLowerCase().includes(query) ||

                    String(post.content || '')
                        .toLowerCase().includes(query) ||

                    String(post.category || '')
                        .toLowerCase().includes(query) ||

                    String(post.author || '')
                        .toLowerCase().includes(query);


                return matchMine && matchCategory && matchSearch;

            });


            const container =
                document.getElementById('posts-container');


            document.getElementById('feed-count').textContent =

                `${filteredPosts.length} postingan ditampilkan`;


            updateStats();


            if (filteredPosts.length === 0) {

                container.innerHTML = `

                    <div class="bg-white p-8 rounded-2xl text-center text-sm text-gray-500 shadow-sm">

                        <div class="text-4xl mb-3">📝</div>

                        <p class="font-semibold text-[#0A3323]">
                            Belum Ada Postingan
                        </p>

                        <p class="mt-1">
                            Belum ada postingan yang sesuai dengan
                            filter atau kata kunci saat ini.
                        </p>

                    </div>

                `;

                return;

            }


            container.innerHTML = filteredPosts.map(post => {

                const id = Number(post.id);

                const comments = Array.isArray(post.comments)
                    ? post.comments
                    : [];


                const commentHtml = comments.length

                    ? comments.map(comment => `

                        <p class="bg-white px-3 py-2 rounded-lg">
                            ${escapeHtml(comment)}
                        </p>

                    `).join('')

                    : `

                        <p class="text-gray-500">
                            Belum ada komentar. Jadilah yang pertama memberi dukungan.
                        </p>

                    `;


                const commentAction = commentRouteTemplate.replace(

                    'POST_ID_PLACEHOLDER',

                    encodeURIComponent(id)

                );


                return `

                    <article class="bg-white p-6 rounded-2xl shadow-sm border-t-4 border-[#839958] space-y-4">

                        <div class="flex items-start justify-between gap-3">

                            <div>

                                <h4 class="font-bold text-[#0A3323] text-base">

                                    ${escapeHtml(post.title)}

                                </h4>

                                <p class="text-xs text-gray-500 mt-1">

                                    Oleh

                                    <span class="font-medium text-[#0A3323]">

                                        ${escapeHtml(post.author)}

                                    </span>

                                    • Kategori: ${escapeHtml(post.category)}

                                    • ${escapeHtml(post.time)}

                                </p>

                            </div>


                            <span class="text-xs bg-[#F7F4D5] px-3 py-1 rounded-full shrink-0">

                                ${escapeHtml(post.visibility)}

                            </span>

                        </div>


                        <p class="text-sm text-gray-700 leading-relaxed whitespace-pre-line">

                            ${escapeHtml(post.content)}

                        </p>


                        <div class="flex flex-wrap items-center justify-between pt-3 border-t border-gray-100 text-sm gap-2">

                            <div class="flex items-center gap-4">

                                <button type="button"
                                    onclick="toggleLike(${id})"
                                    class="${post.liked ? 'text-red-600' : 'text-[#839958]'} font-semibold">

                                    ${post.liked ? '♥' : '♡'}

                                    Like (${Number(post.likes || 0)})

                                </button>


                                <button type="button"
                                    onclick="toggleComments(${id})"
                                    class="text-[#0A3323] font-semibold">

                                    💬 Komentar (${comments.length})

                                </button>

                            </div>


                            <div class="flex items-center gap-3 text-xs">

                                ${post.isMine ? `

                                    <button type="button"
                                        onclick="deletePost(${id})"
                                        class="text-gray-600 hover:text-red-600">

                                        Hapus

                                    </button>

                                ` : ''}


                                <button type="button"
                                    onclick="openModal('modal-lapor-konten')"
                                    class="text-[#D3968C] font-semibold">

                                    Laporkan Konten

                                </button>

                            </div>

                        </div>


                        ${post.showComments ? `

                            <div class="bg-[#F7F4D5]/60 rounded-xl p-4 space-y-3">

                                <div class="space-y-1.5 text-xs text-gray-700">

                                    ${commentHtml}

                                </div>


                                <form action="${escapeHtml(commentAction)}"
                                    method="POST"
                                    class="flex flex-col sm:flex-row gap-2">

                                    <input type="hidden"
                                        name="_token"
                                        value="${escapeHtml(csrfToken)}">


                                    <input type="text"
                                        name="isi_komentar"
                                        required
                                        maxlength="5000"
                                        placeholder="Tulis komentar dukungan..."
                                        class="flex-1 px-3 py-2 text-xs rounded-lg border border-gray-200 bg-white">


                                    <button type="submit"
                                        class="px-4 py-2 rounded-lg bg-[#839958] hover:bg-[#0A3323] text-white text-xs font-semibold">

                                        Kirim

                                    </button>

                                </form>

                            </div>

                        ` : ''}

                    </article>

                `;

            }).join('');

        }


        // =================================
        // INISIALISASI HALAMAN
        // =================================

        renderPosts();


        // Buka kembali modal postingan jika validasi gagal

        @if ($errors->any() && (
            old('judul') !== null ||
            old('isi') !== null ||
            old('kategori_id_kategori1') !== null
        ))

            openModal('modal-postingan');

        @endif


        // Tampilkan direktori jika sebelumnya dipilih
        // (default tetap beranda komunitas)

    </script>

</body>
</html>
