@extends('pengguna.partials.layout')

@section('title', 'Dashboard Pengguna')

@section('content')
    <div class="bg-white p-6 rounded-2xl shadow-md border-l-4 border-[#839958] flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <p class="text-xs uppercase tracking-wider font-semibold text-[#839958]">Dashboard Pengguna</p>
            <h2 class="text-2xl font-bold text-[#0A3323] mt-0.5">Halo, {{ Auth::user()->nama ?? 'Pengguna' }}!</h2>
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

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white p-4 rounded-2xl shadow-sm border border-[#839958]/20">
            <p class="text-xs text-gray-500">Total Postingan Komunitas</p>
            <p class="text-2xl font-bold text-[#0A3323] mt-1">{{ $total }}</p>
        </div>
        <div class="bg-white p-4 rounded-2xl shadow-sm border border-[#839958]/20">
            <p class="text-xs text-gray-500">Postingan Saya</p>
            <p class="text-2xl font-bold text-[#839958] mt-1">{{ $milik }}</p>
        </div>
        <div class="bg-white p-4 rounded-2xl shadow-sm border border-[#839958]/20">
            <p class="text-xs text-gray-500">Layanan Bantuan Aktif</p>
            <p class="text-2xl font-bold text-[#0A3323] mt-1">{{ $layanan }}</p>
        </div>
    </div>

    <form method="GET" action="{{ route('pengguna.dashboard') }}"
        class="bg-white p-4 rounded-2xl shadow-sm flex flex-col md:flex-row md:items-center md:justify-between gap-3">
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('pengguna.dashboard', ['q' => request('q')]) }}"
                class="px-3.5 py-1.5 rounded-full text-xs font-semibold {{ request('kategori') ? 'bg-[#F7F4D5] text-[#0A3323] hover:bg-[#839958]/30' : 'bg-[#0A3323] text-white' }}">
                Semua
            </a>
            @foreach ($kategori as $k)
                <a href="{{ route('pengguna.dashboard', ['kategori' => $k->id_kategori, 'q' => request('q')]) }}"
                    class="px-3.5 py-1.5 rounded-full text-xs font-semibold {{ request('kategori') == $k->id_kategori ? 'bg-[#0A3323] text-white' : 'bg-[#F7F4D5] text-[#0A3323] hover:bg-[#839958]/30' }}">
                    {{ $k->nama_kategori }}
                </a>
            @endforeach
        </div>

        @if (request('kategori'))
            <input type="hidden" name="kategori" value="{{ request('kategori') }}">
        @endif
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari topik lalu tekan Enter..."
            class="w-full md:w-64 px-3.5 py-2 text-xs rounded-xl border border-gray-200 focus:outline-none focus:border-[#839958]">
    </form>

    <div class="flex items-center justify-between">
        <h3 class="text-xl font-bold text-[#0A3323]">Beranda Komunitas</h3>
        <span class="text-xs text-gray-500">{{ $postingan->count() }} postingan ditampilkan</span>
    </div>

    <div class="space-y-4">
        @forelse ($postingan as $post)
            <article class="bg-white p-6 rounded-2xl shadow-sm border-t-4 border-[#839958] space-y-3">
                <div>
                    <h4 class="font-bold text-[#0A3323] text-base">{{ $post->judul }}</h4>
                    <p class="text-xs text-gray-500 mt-0.5">
                        Oleh <span class="font-medium text-[#0A3323]">{{ $post->pengguna->nama ?? 'Anggota' }}</span>
                        &bull; Kategori: {{ $post->kategori->nama_kategori ?? '-' }}
                        &bull; {{ \Illuminate\Support\Carbon::parse($post->dibuat_pada)->diffForHumans() }}
                    </p>
                </div>
                <p class="text-sm text-gray-700 leading-relaxed whitespace-pre-line">{{ $post->isi }}</p>
                @include('pengguna.partials.galeri', ['gambar' => $gambar[$post->id_unggahan] ?? collect()])
                <div class="pt-3 border-t border-gray-100 text-xs text-right">
                    <a href="{{ route('pengguna.konten') }}" class="text-[#D3968C] hover:underline font-semibold">Laporkan Konten</a>
                </div>
            </article>
        @empty
            <div class="bg-white p-8 rounded-2xl text-center text-sm text-gray-500 shadow-sm">
                Belum ada postingan yang sesuai saat ini.
            </div>
        @endforelse
    </div>
@endsection