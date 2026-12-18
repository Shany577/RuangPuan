@extends('pengguna.partials.layout')

@section('title', 'Postingan Saya')

@section('content')
    <div class="flex items-center justify-between">
        <h3 class="text-xl font-bold">Postingan Saya</h3>
        <a href="{{ route('pengguna.postingan.buat') }}"
            class="bg-[#839958] hover:bg-[#0A3323] text-white font-semibold px-4 py-2.5 rounded-xl text-sm transition shadow-sm">
            + Buat Postingan
        </a>
    </div>

    <div class="space-y-3">
        @forelse ($pengajuan as $p)
            <div class="bg-white rounded-2xl shadow-md p-5">
                <div class="flex items-start justify-between gap-3">
                    <h4 class="font-bold">{{ $p->judul }}</h4>
                    <span class="text-xs px-3 py-1 rounded-full font-medium shrink-0 {{ $p->status === 'disetujui' ? 'bg-green-100 text-green-800' : ($p->status === 'ditolak' ? 'bg-red-100 text-red-700' : ($p->status === 'dihapus' ? 'bg-gray-200 text-gray-700' : 'bg-yellow-100 text-yellow-800')) }}">
                        {{ ucfirst($p->status) }}
                    </span>
                </div>
                <p class="text-sm text-gray-700 mt-2 whitespace-pre-line">{{ $p->isi }}</p>
                @include('pengguna.partials.galeri', ['gambar' => $gambar[$p->id_pengajuan] ?? collect()])
                @if ($p->status === 'ditolak' && $p->catatan_admin)
                    <p class="text-xs text-red-700 mt-2">Catatan admin: {{ $p->catatan_admin }}</p>
                @endif
                <p class="text-[11px] text-gray-400 mt-2">Dikirim {{ \Illuminate\Support\Carbon::parse($p->dibuat_pada)->format('d/m/Y H:i') }}</p>
            </div>
        @empty
            <div class="bg-white p-8 rounded-2xl text-center text-sm text-gray-500 shadow-sm">Belum ada postingan.</div>
        @endforelse
    </div>
@endsection