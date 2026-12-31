@extends('pengguna.partials.layout')

@section('title', 'Laporkan Konten')

@section('content')
<div class="bg-white rounded-2xl shadow-md p-6 space-y-4">
    <h2 class="text-xl font-bold">Laporkan Konten</h2>

    @if ($konten)
    <form method="POST" action="{{ route('pengguna.konten.store') }}" class="space-y-4 text-sm">
        @csrf

        <input type="hidden" name="jenis" value="{{ $jenis }}">
        <input type="hidden" name="{{ $jenis === 'postingan' ? 'unggahan_id' : 'komentar_id' }}"
            value="{{ $konten->getKey() }}">

        <div class="p-3 rounded-xl bg-[#F7F4D5] break-words">
            @if ($jenis === 'postingan')
                <p class="font-semibold text-[#0A3323]">Postingan yang dilaporkan: {{ $konten->judul }}</p>
                <p class="text-xs text-gray-500 mt-1">Pemilik: {{ $konten->pengguna->nama ?? 'Anggota' }}</p>
                <p class="mt-2 text-gray-700">{{ \Illuminate\Support\Str::limit($konten->isi, 120) }}</p>
            @else
                <p class="font-semibold text-[#0A3323]">Komentar yang dilaporkan pada: {{ $konten->unggahan->judul }}</p>
                <p class="text-xs text-gray-500 mt-1">Komentar oleh: {{ $konten->pengguna->nama ?? 'Anggota' }}</p>
                <p class="mt-2 text-gray-700">{{ $konten->isi_komentar }}</p>
            @endif
        </div>

        <div>
            <label class="block font-medium mb-1">Alasan Pelaporan</label>
            <select name="alasan"
                class="w-full px-3.5 py-2 rounded-xl border border-gray-200" required>
                @foreach (['Konten tidak pantas atau melanggar aturan komunitas', 'Informasi menyesatkan', 'Spam atau promosi tidak relevan'] as $a)
                    <option value="{{ $a }}" @selected(old('alasan') === $a)>
                        {{ $a }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block font-medium mb-1">Catatan Tambahan</label>
            <textarea name="keterangan" rows="3" maxlength="1000"
                placeholder="Jelaskan secara singkat alasan pelaporan..."
                class="w-full px-3.5 py-2 rounded-xl border border-gray-200">{{ old('keterangan') }}</textarea>
        </div>

        <div class="flex justify-end pt-2">
            <button type="submit"
                class="px-4 py-2 rounded-xl bg-[#D3968C] text-[#0A3323] font-semibold">
                Kirim Laporan
            </button>
        </div>
    </form>
    @else
        <p class="text-sm text-gray-600">
            Untuk melapor, klik tombol Laporkan pada postingan atau komentar di
            <a href="{{ route('pengguna.dashboard') }}" class="font-semibold underline">Beranda Komunitas</a>.
        </p>
    @endif
</div>
@endsection
