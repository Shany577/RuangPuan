@extends('pengguna.partials.layout')

@section('title', 'Dashboard Pengguna')

@section('content')
        <!-- Header Sambutan & Aksi Cepat -->
        <div class="bg-white p-6 rounded-2xl shadow-md border-l-4 border-[#839958] flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <p class="text-xs uppercase tracking-wider font-semibold text-[#839958]">Dashboard Pengguna</p>
                <h2 class="text-2xl font-bold text-[#0A3323] mt-0.5">
                    Halo, {{ Auth::user()->nama ?? 'Pengguna' }}!
                </h2>
                <p class="text-gray-600 text-sm mt-1">
                    Selamat datang di beranda komunitas RuangPuan. Bagikan cerita, beri dukungan, atau akses bantuan dengan aman.
                </p>
            </div>
            <div class="flex flex-wrap gap-3">
                <a href="{{ route('pengguna.postingan') }}"
                    class="bg-[#839958] hover:bg-[#0A3323] text-white font-semibold px-4 py-2.5 rounded-xl text-sm transition shadow-sm">
                    + Buat Postingan
                </a>
                <a href="{{ route('pengguna.kejadian') }}"
                    class="bg-[#D3968C] hover:bg-[#0A3323] text-[#0A3323] hover:text-white font-semibold px-4 py-2.5 rounded-xl text-sm transition shadow-sm">
                    Lapor Kejadian
                </a>
            </div>
        </div>

        <!-- Ringkasan Interaktif Singkat -->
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
                <p class="text-xs text-gray-500">Layanan Bantuan Aktif</p>
                <p class="text-2xl font-bold text-[#0A3323] mt-1">3</p>
            </div>
        </div>

        <!-- Filter & Pencarian Beranda Komunitas -->
        <section id="section-beranda" class="space-y-4">
            <div class="bg-white p-4 rounded-2xl shadow-sm flex flex-col md:flex-row md:items-center md:justify-between gap-3">
                <div class="flex flex-wrap gap-2" id="category-filters">
                    <button type="button" onclick="setCategory('Semua')" data-cat="Semua"
                        class="cat-btn px-3.5 py-1.5 rounded-full text-xs font-semibold bg-[#0A3323] text-white transition">
                        Semua
                    </button>
                    <button type="button" onclick="setCategory('Dukungan & Cerita')" data-cat="Dukungan & Cerita"
                        class="cat-btn px-3.5 py-1.5 rounded-full text-xs font-semibold bg-[#F7F4D5] text-[#0A3323] hover:bg-[#839958]/30 transition">
                        Dukungan & Cerita
                    </button>
                    <button type="button" onclick="setCategory('Edukasi & Kesehatan')" data-cat="Edukasi & Kesehatan"
                        class="cat-btn px-3.5 py-1.5 rounded-full text-xs font-semibold bg-[#F7F4D5] text-[#0A3323] hover:bg-[#839958]/30 transition">
                        Edukasi & Kesehatan
                    </button>
                    <button type="button" onclick="setCategory('Keamanan')" data-cat="Keamanan"
                        class="cat-btn px-3.5 py-1.5 rounded-full text-xs font-semibold bg-[#F7F4D5] text-[#0A3323] hover:bg-[#839958]/30 transition">
                        Keamanan
                    </button>
                </div>

                <input type="text" id="search-input" oninput="renderPosts()" placeholder="Cari topik atau kata kunci..."
                    class="w-full md:w-64 px-3.5 py-2 text-xs rounded-xl border border-gray-200 focus:outline-none focus:border-[#839958]">
            </div>

            <div class="flex items-center justify-between">
                <h3 id="feed-heading" class="text-xl font-bold text-[#0A3323]">Beranda Komunitas</h3>
                <span id="feed-count" class="text-xs text-gray-500"></span>
            </div>

            <!-- Daftar Postingan Dirender Dinamis -->
            <div id="posts-container" class="space-y-4"></div>
        </section>
@endsection

@push('scripts')
    <script>const onlyMyPosts = false;</script>
    @include('pengguna.partials.feed-script')
@endpush