<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Pengunjung - RuangPuan</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#F7F4D5] text-[#0A3323] font-sans min-h-screen flex flex-col">

    @php
        // Postingan untuk guest (read-only). Jika controller sudah mengirim $postsGuest, pakai itu.
        // Jika belum, ambil langsung di sini supaya halaman tetap berjalan.
        $postsGuest = $postsGuest ?? \App\Models\Unggahan::with(['kategori', 'komentar.pengguna'])
            ->where('status_moderasi', 'tampil')
            ->orderBy('dibuat_pada', 'desc')
            ->take(6)
            ->get();
    @endphp

    <!-- Navbar Pengunjung -->
    <header class="bg-[#0A3323] text-white sticky top-0 z-40 shadow-sm">
        <div class="max-w-6xl mx-auto px-5 py-4 flex items-center justify-between gap-4">
            <a href="{{ route('home') }}" class="text-2xl font-bold tracking-wide text-[#F7F4D5]">
                RuangPuan
            </a>

            <nav class="hidden md:flex items-center gap-6 text-sm">
                <a href="#beranda" class="hover:text-[#D3968C] transition">Beranda</a>
                <a href="#komunitas" class="hover:text-[#D3968C] transition">Komunitas</a>
                <a href="#regulasi-hak" class="hover:text-[#D3968C] transition">Perlindungan & Hukum</a>
            </nav>

            <div class="flex items-center gap-3">
                <div class="relative">
                    <button type="button" onclick="toggleNotifAkun()"
                        aria-label="Notifikasi Progres Akun"
                        class="relative p-2 rounded-xl bg-white/10 hover:bg-white/20 text-[#F7F4D5] transition">
                        <!-- Ikon Lonceng (Selalu Muncul) -->
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                        </svg>

                        <!-- Titik Penanda Hanya Muncul Jika Ada Progres Akun -->
                        @if (!empty($notifPendaftaran))
                            <span class="absolute top-1.5 right-1.5 block h-2.5 w-2.5 rounded-full bg-[#D3968C] ring-2 ring-[#0A3323]"></span>
                        @endif
                    </button>

                    <!-- Panel Dropdown Notifikasi -->
                    <div id="notif-akun-panel"
                        class="hidden absolute right-0 mt-2 w-80 bg-white text-[#0A3323] rounded-2xl shadow-xl border border-[#839958]/30 p-4 z-50 text-left">
                        <div class="flex items-center justify-between gap-2 pb-2 border-b border-gray-100">
                            <span class="text-xs font-bold uppercase tracking-wider text-[#839958]">
                                Notifikasi Akun
                            </span>

                            @if (!empty($notifPendaftaran))
                                <span class="text-[11px] font-semibold px-2.5 py-0.5 rounded-full
                                    {{ $notifPendaftaran->status_akun === 'aktif' ? 'bg-green-100 text-green-800' : ($notifPendaftaran->status_akun === 'menunggu' ? 'bg-amber-100 text-amber-800' : 'bg-red-100 text-red-700') }}">
                                    {{ ucfirst($notifPendaftaran->status_akun) }}
                                </span>
                            @endif
                        </div>

                        @if (!empty($notifPendaftaran))
                            <div class="mt-3 space-y-1.5 text-xs">
                                <p class="font-semibold text-sm text-[#0A3323]">{{ $notifPendaftaran->nama }}</p>
                                <p class="text-gray-500">{{ $notifPendaftaran->email }}</p>

                                @if ($notifPendaftaran->status_akun === 'menunggu')
                                    <p class="text-gray-700 leading-relaxed pt-1">
                                        Tahap 1/2: Pendaftaran diterima dan sedang <span class="font-semibold">menunggu persetujuan admin</span>.
                                    </p>
                                @elseif ($notifPendaftaran->status_akun === 'aktif')
                                    <p class="text-green-700 leading-relaxed pt-1">
                                        Tahap 2/2: <span class="font-semibold">Akun kamu sudah aktif!</span> Silakan klik tombol Login untuk masuk ke RuangPuan.
                                    </p>
                                @elseif ($notifPendaftaran->status_akun === 'ditolak')
                                    <p class="text-red-700 leading-relaxed pt-1">
                                        Pendaftaran akun ini ditolak oleh admin. Silakan daftar ulang atau hubungi admin.
                                    </p>
                                @endif
                            </div>
                        @else
                            <div class="py-5 text-center space-y-1">
                                <p class="text-xs font-semibold text-gray-600">Belum ada notifikasi</p>
                                <p class="text-[11px] text-gray-400">
                                    Progres pendaftaran akun akan muncul di sini setelah kamu mendaftar.
                                </p>
                            </div>
                        @endif
                    </div>
                </div>

                <a href="{{ route('login') }}"
                    class="inline-flex items-center justify-center bg-[#D3968C] border-2 border-[#D3968C] text-[#0A3323] hover:bg-[#F7F4D5] hover:border-[#F7F4D5] font-semibold px-5 py-1.5 rounded-full text-sm transition">
                    Login
                </a>

                <a href="{{ route('register') }}"
                    class="inline-flex items-center justify-center border-2 border-[#839958] bg-[#839958] text-white hover:bg-[#F7F4D5] hover:border-[#F7F4D5] hover:text-[#0A3323] font-semibold px-5 py-1.5 rounded-full text-sm transition">
                    Register
                </a>
            </div>
        </div>
    </header>

    <main class="flex-1 max-w-6xl w-full mx-auto px-5 py-8 space-y-10">

        <!-- Hero / Sambutan Pengunjung -->
        <section id="beranda" class="bg-white rounded-3xl shadow-md border-t-4 border-[#839958] p-6 md:p-10 grid grid-cols-1 lg:grid-cols-2 gap-8 items-center">
            <div class="space-y-4">
                <span class="inline-block text-xs font-semibold uppercase tracking-wider bg-[#F7F4D5] text-[#0A3323] px-3.5 py-1 rounded-full">
                    Ruang Aman & Edukasi
                </span>
                <h1 class="text-3xl md:text-4xl font-bold text-[#0A3323] leading-tight">
                    Selamat Datang di Dashboard Pengunjung
                </h1>
                <p class="text-sm md:text-base text-gray-600 leading-relaxed">
                    Jelajahi cerita kebersamaan perempuan, pahami payung hukum perlindungan perempuan dan anak, serta temukan ruang dukungan yang aman dan saling menguatkan.
                </p>
                <div class="pt-2 space-y-4 max-w-md">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <a href="{{ route('register') }}"
                            class="inline-flex items-center justify-center bg-[#0A3323] border-2 border-[#0A3323] text-[#F7F4D5] hover:bg-[#839958] hover:border-[#839958] hover:text-white font-semibold px-5 py-3 rounded-full text-sm shadow-sm transition">
                            Daftar Sekarang
                        </a>
                        <a href="{{ route('login') }}"
                            class="inline-flex items-center justify-center bg-[#F7F4D5] border-2 border-[#839958] text-[#0A3323] hover:bg-[#839958] hover:text-white font-semibold px-5 py-3 rounded-full text-sm transition">
                            Masuk ke Komunitas
                        </a>
                    </div>

                    <a href="#regulasi-hak"
                        class="inline-flex items-center gap-1.5 text-sm font-semibold text-[#839958] hover:text-[#0A3323] transition">
                        Jelajahi Konten & Hukum
                        <span aria-hidden="true">→</span>
                    </a>
                </div>
            </div>

            <!-- Visual Kegiatan Wanita Berkumpul -->
            <div class="space-y-3">
                <div class="relative rounded-2xl overflow-hidden shadow-md border border-[#839958]/20 bg-[#F7F4D5]">
                    <img
                        src="{{ asset('images/komunitas_perempuan.jpg') }}"
                        alt="Ilustrasi sekelompok perempuan beragam berbaring melingkar sambil memegang bunga"
                        class="block w-full aspect-[5/4] object-cover object-center"
                        onerror="this.style.display='none'; document.getElementById('img-fallback').classList.remove('hidden');"
                    >
                    <div id="img-fallback" class="hidden aspect-[5/4] w-full p-6 flex flex-col justify-center items-center text-center bg-[#0A3323] text-[#F7F4D5]">
                        <p class="text-lg font-bold">Lingkar Dukungan & Aktivitas Seru Perempuan</p>
                        <p class="text-xs text-[#F7F4D5]/80 mt-1 max-w-sm">
                            Ruang berkumpul, berbagi tawa, diskusi kreatif, dan saling menguatkan antarperempuan.
                        </p>
                    </div>
                </div>
                <div class="flex items-center justify-between text-xs text-gray-600 px-1">
                    <span class="font-medium text-[#0A3323]">Aktivitas Komunitas & Lingkar Dukungan</span>
                    <span>Saling Menguatkan • Aman • Inklusif</span>
                </div>
            </div>
        </section>

        <!-- Komunitas (Read-only untuk Guest) -->
        <section id="komunitas" class="space-y-5">
            <div class="bg-white p-6 rounded-2xl shadow-sm border-l-4 border-[#839958] flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-[#839958]">Komunitas RuangPuan</p>
                    <h2 class="text-2xl font-bold text-[#0A3323] mt-0.5">Cerita & Dukungan dari Komunitas</h2>
                    <p class="text-sm text-gray-600 mt-1">
                        Cuplikan postingan terbaru dari anggota. Identitas penulis disamarkan demi keamanan.
                        Daftar atau login untuk ikut berkomentar dan berbagi cerita.
                    </p>
                </div>

                <div class="flex items-center gap-3 shrink-0">
                    <a href="{{ route('login') }}"
                        class="inline-flex items-center justify-center bg-[#F7F4D5] border-2 border-[#839958] text-[#0A3323] hover:bg-[#839958] hover:text-white font-semibold px-5 py-2 rounded-full text-sm transition">
                        Login
                    </a>
                    <a href="{{ route('register') }}"
                        class="inline-flex items-center justify-center bg-[#0A3323] border-2 border-[#0A3323] text-[#F7F4D5] hover:bg-[#839958] hover:border-[#839958] hover:text-white font-semibold px-5 py-2 rounded-full text-sm transition">
                        Register
                    </a>
                </div>
            </div>

            @if ($postsGuest->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    @foreach ($postsGuest as $post)
                        @php
                            $komentarTampil = $post->komentar->where('status_moderasi', 'tampil')->values();
                        @endphp

                        <article class="bg-white p-6 rounded-2xl shadow-sm border-t-4 border-[#839958] space-y-3 flex flex-col">
                            <div class="flex items-start justify-between gap-3">
                                <div>
                                    <h3 class="font-bold text-base text-[#0A3323]">{{ $post->judul }}</h3>
                                    <p class="text-xs text-gray-500 mt-1">
                                        Oleh <span class="font-medium text-[#0A3323]">Anggota RuangPuan</span>
                                        • {{ $post->kategori->nama_kategori ?? 'Tanpa kategori' }}
                                        @if ($post->dibuat_pada)
                                            • {{ \Carbon\Carbon::parse($post->dibuat_pada)->diffForHumans() }}
                                        @endif
                                    </p>
                                </div>
                            </div>

                            <p class="text-sm text-gray-700 leading-relaxed whitespace-pre-line flex-1">{{ \Illuminate\Support\Str::limit($post->isi, 220) }}</p>

                            <div class="pt-3 border-t border-gray-100 space-y-2">
                                <p class="text-xs font-semibold text-[#0A3323]">
                                    💬 {{ $komentarTampil->count() }} komentar
                                </p>

                                @if ($komentarTampil->count() > 0)
                                    <div class="space-y-1.5 text-xs text-gray-700">
                                        @foreach ($komentarTampil->take(2) as $komentar)
                                            <p class="bg-[#F7F4D5]/60 px-3 py-2 rounded-lg">
                                                <span class="font-semibold">Anggota:</span>
                                                {{ \Illuminate\Support\Str::limit($komentar->isi_komentar, 120) }}
                                            </p>
                                        @endforeach
                                    </div>
                                @endif

                                <a href="{{ route('login') }}" class="inline-block text-xs font-semibold text-[#839958] hover:text-[#0A3323]">
                                    Login untuk ikut berkomentar →
                                </a>
                            </div>
                        </article>
                    @endforeach
                </div>

                <div class="bg-[#0A3323] text-white p-5 rounded-2xl flex flex-col md:flex-row md:items-center md:justify-between gap-3">
                    <p class="text-sm text-white/90">
                        Ingin melihat lebih banyak cerita dan ikut memberi dukungan? Bergabunglah dengan komunitas RuangPuan.
                    </p>
                    <a href="{{ route('register') }}"
                        class="inline-flex items-center justify-center bg-[#D3968C] border-2 border-[#D3968C] text-[#0A3323] hover:bg-[#F7F4D5] hover:border-[#F7F4D5] font-semibold px-6 py-2.5 rounded-full text-sm text-center transition shrink-0">
                        Daftar untuk Melihat Lebih Banyak
                    </a>
                </div>
            @else
                <div class="bg-white p-8 rounded-2xl text-center text-sm text-gray-500 shadow-sm">
                    <div class="text-4xl mb-3">📝</div>
                    <p class="font-semibold text-[#0A3323]">Belum Ada Postingan</p>
                    <p class="mt-1">Jadilah yang pertama berbagi cerita. Daftar dan mulai bergabung.</p>
                </div>
            @endif
        </section>

        <!-- Bagian Dasar Hukum & Perlindungan Perempuan dan Anak -->
        <section id="regulasi-hak" class="space-y-5">
            <div class="bg-white p-6 rounded-2xl shadow-sm border-l-4 border-[#0A3323] flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-[#839958]">Dasar Hukum & Hak Perlindungan</p>
                    <h2 class="text-2xl font-bold text-[#0A3323] mt-0.5">
                        Perlindungan Perempuan & Anak di Indonesia
                    </h2>
                    <p class="text-sm text-gray-600 mt-1">
                        Ringkasan regulasi utama terkait pencegahan kekerasan, kesetaraan hak, kesejahteraan ibu & anak, serta perlindungan kelompok rentan.
                    </p>
                </div>

                <!-- Filter Kategori Hukum -->
                <div class="flex flex-wrap gap-2" id="law-filters">
                    <button type="button" onclick="filterLaws('all')" data-law-filter="all"
                        class="law-filter-btn px-3.5 py-1.5 rounded-full text-xs font-semibold bg-[#0A3323] text-white transition">
                        Semua (4)
                    </button>
                    <button type="button" onclick="filterLaws('kekerasan')" data-law-filter="kekerasan"
                        class="law-filter-btn px-3.5 py-1.5 rounded-full text-xs font-semibold bg-white text-[#0A3323] border border-[#839958]/30 hover:bg-[#839958]/20 transition">
                        Kekerasan & TPPO
                    </button>
                    <button type="button" onclick="filterLaws('hak-diskriminasi')" data-law-filter="hak-diskriminasi"
                        class="law-filter-btn px-3.5 py-1.5 rounded-full text-xs font-semibold bg-white text-[#0A3323] border border-[#839958]/30 hover:bg-[#839958]/20 transition">
                        Diskriminasi & HAM
                    </button>
                    <button type="button" onclick="filterLaws('ibu-kerja')" data-law-filter="ibu-kerja"
                        class="law-filter-btn px-3.5 py-1.5 rounded-full text-xs font-semibold bg-white text-[#0A3323] border border-[#839958]/30 hover:bg-[#839958]/20 transition">
                        Ibu & Ketenagakerjaan
                    </button>
                    <button type="button" onclick="filterLaws('rentan')" data-law-filter="rentan"
                        class="law-filter-btn px-3.5 py-1.5 rounded-full text-xs font-semibold bg-white text-[#0A3323] border border-[#839958]/30 hover:bg-[#839958]/20 transition">
                        Perlindungan Ganda
                    </button>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6" id="laws-grid">

                <!-- 1. Perlindungan dari Kekerasan Seksual & Kekerasan Domestik -->
                <article data-law-cat="kekerasan" class="law-card bg-white p-6 rounded-2xl shadow-sm border-t-4 border-[#839958] space-y-4">
                    <div class="flex items-start justify-between gap-2">
                        <div>
                            <span class="text-[11px] font-semibold bg-[#F7F4D5] text-[#0A3323] px-3 py-1 rounded-full">
                                1. Kekerasan Seksual, Domestik & TPPO
                            </span>
                            <h3 class="text-lg font-bold text-[#0A3323] mt-2">
                                Perlindungan dari Kekerasan Seksual & Kekerasan Domestik
                            </h3>
                        </div>
                    </div>

                    <ul class="space-y-3 text-sm text-gray-700 leading-relaxed">
                        <li class="p-3 rounded-xl bg-[#F7F4D5]/50">
                            <p class="font-bold text-[#0A3323]">UU No. 12 Tahun 2022 tentang Tindak Pidana Kekerasan Seksual (UU TPKS)</p>
                            <p class="text-xs text-gray-600 mt-1">
                                Undang-undang paling spesifik untuk melindungi korban kekerasan seksual, menjamin hak pelindungan, pemulihan (restitusi), hingga penanganan hukum secara komprehensif.
                            </p>
                        </li>
                        <li class="p-3 rounded-xl bg-[#F7F4D5]/50">
                            <p class="font-bold text-[#0A3323]">UU No. 23 Tahun 2004 tentang Penghapusan Kekerasan Dalam Rumah Tangga (UU PKDRT)</p>
                            <p class="text-xs text-gray-600 mt-1">
                                Melindungi perempuan (sebagai istri, anak, atau pekerja domestik) dari kekerasan fisik, psikis, seksual, dan penelantaran di lingkup rumah tangga.
                            </p>
                        </li>
                        <li class="p-3 rounded-xl bg-[#F7F4D5]/50">
                            <p class="font-bold text-[#0A3323]">UU No. 21 Tahun 2007 tentang Pemberantasan Tindak Pidana Perdagangan Orang (UU TPPO)</p>
                            <p class="text-xs text-gray-600 mt-1">
                                Melindungi perempuan dan anak-anak yang sering kali menjadi target utama eksploitasi dan perdagangan manusia.
                            </p>
                        </li>
                    </ul>
                </article>

                <!-- 2. Perlindungan dari Diskriminasi & Hak Asasi -->
                <article data-law-cat="hak-diskriminasi" class="law-card bg-white p-6 rounded-2xl shadow-sm border-t-4 border-[#0A3323] space-y-4">
                    <div>
                        <span class="text-[11px] font-semibold bg-[#F7F4D5] text-[#0A3323] px-3 py-1 rounded-full">
                            2. Kesetaraan & Hak Asasi
                        </span>
                        <h3 class="text-lg font-bold text-[#0A3323] mt-2">
                            Perlindungan dari Diskriminasi & Hak Asasi
                        </h3>
                    </div>

                    <ul class="space-y-3 text-sm text-gray-700 leading-relaxed">
                        <li class="p-3 rounded-xl bg-[#F7F4D5]/50">
                            <p class="font-bold text-[#0A3323]">UU No. 7 Tahun 1984 (Ratifikasi CEDAW)</p>
                            <p class="text-xs text-gray-600 mt-1">
                                Pengesahan/Ratifikasi Konvensi Mengenai Penghapusan Segala Bentuk Diskriminasi Terhadap Wanita (CEDAW). Dasar hukum internasional yang diadopsi ke Indonesia untuk menjamin kesetaraan gender.
                            </p>
                        </li>
                        <li class="p-3 rounded-xl bg-[#F7F4D5]/50">
                            <p class="font-bold text-[#0A3323]">UU No. 39 Tahun 1999 tentang Hak Asasi Manusia</p>
                            <p class="text-xs text-gray-600 mt-1">
                                Memiliki bab khusus (Pasal 45 hingga Pasal 51) yang memuat hak-hak khusus wanita demi perlindungan dan keterwakilan dalam sistem pemerintahan.
                            </p>
                        </li>
                    </ul>
                </article>

                <!-- 3. Perlindungan Hak Reproduksi, Ibu, & Ketenagakerjaan -->
                <article data-law-cat="ibu-kerja" class="law-card bg-white p-6 rounded-2xl shadow-sm border-t-4 border-[#839958] space-y-4">
                    <div>
                        <span class="text-[11px] font-semibold bg-[#F7F4D5] text-[#0A3323] px-3 py-1 rounded-full">
                            3. Ibu, Anak & Pekerja
                        </span>
                        <h3 class="text-lg font-bold text-[#0A3323] mt-2">
                            Perlindungan Hak Reproduksi, Ibu, & Ketenagakerjaan
                        </h3>
                    </div>

                    <ul class="space-y-3 text-sm text-gray-700 leading-relaxed">
                        <li class="p-3 rounded-xl bg-[#F7F4D5]/50">
                            <p class="font-bold text-[#0A3323]">UU No. 4 Tahun 2024 tentang Kesejahteraan Ibu dan Anak pada Fase Seribu Hari Pertama Kehidupan (UU KIA)</p>
                            <p class="text-xs text-gray-600 mt-1">
                                Melindungi ibu pekerja dengan jaminan hak cuti melahirkan paling singkat 3 bulan, dan dapat diperpanjang hingga maksimal 6 bulan jika ada kondisi medis khusus.
                            </p>
                        </li>
                        <li class="p-3 rounded-xl bg-[#F7F4D5]/50">
                            <p class="font-bold text-[#0A3323]">UU No. 13 Tahun 2003 tentang Ketenagakerjaan</p>
                            <p class="text-xs text-gray-600 mt-1">
                                Mengatur larangan mempekerjakan perempuan hamil pada malam hari, hak cuti keguguran, serta cuti haid.
                            </p>
                        </li>
                    </ul>
                </article>

                <!-- 4. Perlindungan Ganda (Kelompok Rentan) -->
                <article data-law-cat="rentan" class="law-card bg-white p-6 rounded-2xl shadow-sm border-t-4 border-[#D3968C] space-y-4">
                    <div>
                        <span class="text-[11px] font-semibold bg-[#F7F4D5] text-[#0A3323] px-3 py-1 rounded-full">
                            4. Kelompok Rentan
                        </span>
                        <h3 class="text-lg font-bold text-[#0A3323] mt-2">
                            Perlindungan Ganda (Kelompok Rentan)
                        </h3>
                    </div>

                    <ul class="space-y-3 text-sm text-gray-700 leading-relaxed">
                        <li class="p-3 rounded-xl bg-[#F7F4D5]/50">
                            <p class="font-bold text-[#0A3323]">UU No. 8 Tahun 2016 tentang Penyandang Disabilitas</p>
                            <p class="text-xs text-gray-600 mt-1">
                                Mengatur perlindungan berlapis bagi perempuan disabilitas dari diskriminasi dan segala bentuk kekerasan.
                            </p>
                        </li>
                    </ul>
                </article>

            </div>
        </section>

    </main>

    <!-- Footer Pengunjung -->
    <footer class="bg-[#0A3323] text-[#F7F4D5]/80 text-xs py-6 px-5 mt-8">
        <div class="max-w-6xl mx-auto flex flex-col sm:flex-row items-center justify-between gap-2">
            <p class="font-semibold text-[#F7F4D5]">RuangPuan — Ruang Aman & Informasi Perlindungan Perempuan dan Anak</p>
            <p>Informasi edukasi hukum & komunitas</p>
        </div>
    </footer>

    <script>
        function filterLaws(category) {
            document.querySelectorAll('.law-filter-btn').forEach(btn => {
                const active = btn.dataset.lawFilter === category;
                btn.classList.toggle('bg-[#0A3323]', active);
                btn.classList.toggle('text-white', active);
                btn.classList.toggle('bg-white', !active);
                btn.classList.toggle('text-[#0A3323]', !active);
            });

            document.querySelectorAll('.law-card').forEach(card => {
                const show = category === 'all' || card.dataset.lawCat === category;
                card.classList.toggle('hidden', !show);
            });
        }

        function toggleNotifAkun() {
            const panel = document.getElementById('notif-akun-panel');
            if (panel) {
                panel.classList.toggle('hidden');
            }
        }

        document.addEventListener('click', function (e) {
            const panel = document.getElementById('notif-akun-panel');
            const btn = e.target.closest('button[onclick="toggleNotifAkun()"]');
            if (panel && !panel.contains(e.target) && !btn) {
                panel.classList.add('hidden');
            }
        });
    </script>
</body>
</html>