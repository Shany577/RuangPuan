
@extends('pengguna.partials.layout')

@section('title', 'Chat Laporan Kejadian')

@section('content')
<div class="bg-white rounded-2xl shadow-sm p-6 space-y-5">

    <div class="flex justify-between items-center">
        <div>
            <h2 class="text-xl font-bold">Chat Laporan Kejadian</h2>
            <p class="text-sm text-gray-500">
                {{ $laporan->jenis_kegiatan }}
            </p>
        </div>

        <a href="{{ route('laporan-saya') }}"
           class="text-sm text-green-800 font-semibold">
            Kembali
        </a>
    </div>

    <div class="bg-[#F7F4D5] rounded-xl p-4">
        <p class="font-semibold text-sm">Status Laporan</p>
        <p class="text-sm mt-1">
            {{ $tahapan[$laporan->status_laporan] ?? $laporan->status_laporan }}
        </p>
    </div>

    @if($laporan->catatan_admin)
        <div class="bg-blue-50 border border-blue-100 rounded-xl p-4">
            <h3 class="font-semibold text-sm text-blue-900">
                Catatan dari Admin
            </h3>

            <p class="text-sm text-blue-800 mt-2 whitespace-pre-line">
                {{ $laporan->catatan_admin }}
            </p>
        </div>
    @endif

    <div class="space-y-4 min-h-48">

        @forelse ($pesan as $item)
            <div class="flex flex-col items-start">

                <div class="bg-gray-100 rounded-xl p-4 max-w-lg w-full">
                    <p class="text-xs font-semibold text-green-800 mb-2">
                        {{ $item->nama_pengirim }}
                        ({{ $item->peran_pengirim }})
                    </p>

                    @if ($item->isi)
                        <p class="text-sm whitespace-pre-line">
                            {{ $item->isi }}
                        </p>
                    @endif

                    @if ($item->file_path)
                        <a href="{{ route('chat.berkas', $item->id_pesan) }}"
                           target="_blank"
                           class="text-sm text-blue-700 underline block mt-2">
                            Lihat Lampiran: {{ $item->file_nama }}
                        </a>
                    @endif

                    <p class="text-xs text-gray-400 mt-2">
                        {{ $item->dibuat_pada }}
                    </p>
                </div>

            </div>
        @empty
            <p class="text-center text-sm text-gray-500 py-8">
                Belum ada pesan. Kamu bisa mengirim pesan kepada admin.
            </p>
        @endforelse

    </div>

    @if ($bolehKirim)
        <form action="{{ route('chat.kirim', $laporan->id_laporan_kejadian) }}"
              method="POST"
              enctype="multipart/form-data"
              class="border-t pt-5 space-y-3">

            @csrf

            <textarea name="isi" rows="3"
                placeholder="Tulis pesan..."
                class="w-full border rounded-xl p-3 text-sm"></textarea>

            <div>
                <label class="text-sm font-medium">
                    Lampiran (opsional)
                </label>
                <input type="file" name="berkas"
                    class="block mt-2 text-sm">
            </div>

            <div class="flex justify-end">
                <button type="submit"
                    class="bg-[#0A3323] text-white px-5 py-3 rounded-xl font-semibold">
                    Kirim Pesan
                </button>
            </div>

        </form>
    @else
        <p class="text-sm text-gray-500 border-t pt-4">
            Laporan sudah selesai. Pengiriman pesan dinonaktifkan.
        </p>
    @endif

</div>
@endsection
