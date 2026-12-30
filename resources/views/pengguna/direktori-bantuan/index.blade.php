@extends('pengguna.partials.layout')

@section('title', 'Direktori Bantuan')

@section('content')
        <section id="section-bantuan" class="bg-white p-6 rounded-2xl shadow-sm border-t-4 border-[#0A3323] space-y-4">
            <div>
                <h3 class="text-lg font-bold text-[#0A3323]">Direktori Bantuan</h3>
                <p class="text-sm text-gray-600 mt-0.5">
                    Temukan informasi layanan pendampingan, konseling, dan kontak bantuan terpercaya yang tersedia untukmu.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">
                @forelse ($layanan as $bantuan)
                    <div class="p-4 rounded-xl bg-[#F7F4D5]/70 border border-[#839958]/30 space-y-2">
                        <span class="text-[11px] font-semibold bg-[#839958] text-white px-2.5 py-0.5 rounded-full">Aktif</span>
                        <h4 class="font-bold text-[#0A3323]">{{ $bantuan->nama_lembaga }}</h4>
                        @if ($bantuan->deskripsi)
                            <p class="text-xs text-gray-600">{{ $bantuan->deskripsi }}</p>
                        @endif
                        <details class="text-xs">
                            <summary class="text-xs font-semibold text-[#0A3323] underline cursor-pointer">
                                Lihat Detail Layanan
                            </summary>
                            <div class="mt-2 space-y-1 text-gray-600">
                                @if ($bantuan->kontak)
                                    <p>Kontak: {{ $bantuan->kontak }}</p>
                                @endif
                                @if ($bantuan->alamat)
                                    <p>Alamat: {{ $bantuan->alamat }}</p>
                                @endif
                                @if ($bantuan->tautan)
                                    @if (\Illuminate\Support\Str::startsWith($bantuan->tautan, ['https://', 'http://']))
                                        <a href="{{ $bantuan->tautan }}" class="text-[#0A3323] underline">Buka tautan layanan</a>
                                    @else
                                        <p>Tautan: {{ $bantuan->tautan }}</p>
                                    @endif
                                @endif
                                @if (! $bantuan->kontak && ! $bantuan->alamat && ! $bantuan->tautan)
                                    <p>Informasi kontak belum tersedia.</p>
                                @endif
                            </div>
                        </details>
                    </div>
                @empty
                    <p class="text-sm text-gray-600 md:col-span-3">Belum ada layanan bantuan aktif.</p>
                @endforelse
            </div>

            <a href="{{ route('pengguna.kejadian') }}"
                class="inline-block bg-[#D3968C] hover:bg-[#0A3323] text-[#0A3323] hover:text-white font-semibold px-4 py-2.5 rounded-xl text-sm">
                Laporkan Kejadian Sekarang
            </a>
        </section>
@endsection
