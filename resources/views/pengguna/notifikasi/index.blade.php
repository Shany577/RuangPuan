@extends('pengguna.partials.layout')

@section('title', 'Notifikasi')

@section('content')
    <h2 class="text-2xl font-bold">Notifikasi</h2>

    <div class="space-y-3">
        @forelse ($notifikasi as $n)
            <div class="bg-white rounded-2xl shadow-sm p-5 flex flex-wrap items-center justify-between gap-4 {{ $n->sudah_dibaca ? '' : 'border-l-4 border-[#839958]' }}">
                <div class="min-w-0 flex-1">
                <p class="font-bold">{{ $n->judul }}</p>
                <p class="text-sm text-gray-700 mt-1">{{ $n->isi }}</p>
                <p class="text-[11px] text-gray-400 mt-2">{{ \Illuminate\Support\Carbon::parse($n->dibuat_pada)->format('d/m/Y H:i') }}</p>
                </div>
                @if (! empty($n->laporan_id) && $n->judul === 'Balasan baru dari admin')
                    <a href="{{ route('chat.show', $n->laporan_id) }}#bawah"
                        class="bg-[#0A3323] text-white px-5 py-2.5 rounded-xl text-sm font-semibold hover:opacity-90">
                        Balas
                    </a>
                @endif
            </div>
        @empty
            <div class="bg-white p-8 rounded-2xl text-center text-sm text-gray-500 shadow-sm">Belum ada notifikasi.</div>
        @endforelse
    </div>
@endsection