@extends('pengguna.partials.layout')

@section('title', 'Notifikasi')

@section('content')
    <h2 class="text-2xl font-bold">Notifikasi</h2>

    <div class="space-y-3 max-w-2xl">
        @forelse ($notifikasi as $n)
            <div class="bg-white rounded-2xl shadow-sm p-5 {{ $n->sudah_dibaca ? '' : 'border-l-4 border-[#839958]' }}">
                <p class="font-bold">{{ $n->judul }}</p>
                <p class="text-sm text-gray-700 mt-1">{{ $n->isi }}</p>
                <p class="text-[11px] text-gray-400 mt-2">{{ \Illuminate\Support\Carbon::parse($n->dibuat_pada)->format('d/m/Y H:i') }}</p>
            </div>
        @empty
            <div class="bg-white p-8 rounded-2xl text-center text-sm text-gray-500 shadow-sm">Belum ada notifikasi.</div>
        @endforelse
    </div>
@endsection