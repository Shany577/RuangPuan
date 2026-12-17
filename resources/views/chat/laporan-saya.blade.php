
@extends('pengguna.partials.layout')

@section('title', 'Laporan Saya')

@section('content')

<div class="max-w-4xl mx-auto space-y-5">

    <div>
        <h2 class="text-2xl font-bold text-[#0A3323]">
            Laporan Saya
        </h2>
        <p class="text-sm text-gray-500 mt-1">
            Pantau perkembangan laporan kejadian dan komunikasi dengan admin.
        </p>
    </div>

    @if (session('success'))
        <div class="bg-green-100 text-green-800 p-3 rounded-xl text-sm">
            {{ session('success') }}
        </div>
    @endif

    @forelse ($laporan as $item)

        <div class="bg-white rounded-2xl shadow-sm p-5 space-y-4">

            <div class="flex justify-between items-start gap-3">

                <div>
                    <h3 class="font-bold text-lg text-[#0A3323]">
                        {{ $item->jenis_kegiatan }}
                    </h3>

                    <p class="text-xs text-gray-500 mt-1">
                        Tanggal kejadian:
                        {{ $item->tanggal_kejadian ?? '-' }}
                    </p>
                </div>

                <span class="text-xs px-3 py-2 rounded-full bg-[#F7F4D5] text-[#0A3323] whitespace-nowrap">
                    {{ $tahapan[$item->status_laporan] ?? $item->status_laporan }}
                </span>

            </div>

            <div class="text-sm text-gray-600">
                <p class="font-semibold mb-1">Kronologi:</p>
                <p class="line-clamp-3">
                    {{ $item->kronologi }}
                </p>
            </div>

            <div class="flex flex-wrap justify-between items-center gap-3 border-t pt-4">

                <div class="text-xs text-gray-500 space-y-1">
                    <p>
                        Tingkat urgensi:
                        <span class="font-semibold">
                            {{ ucfirst($item->tingkat_urgensi ?? '-') }}
                        </span>
                    </p>

                    <p>
                        Jumlah pesan:
                        <span class="font-semibold">
                            {{ $jumlahPesan->get($item->id_laporan_kejadian, 0) }}
                        </span>
                    </p>
                </div>

                <a href="{{ route('chat.show', $item->id_laporan_kejadian) }}"
                   class="bg-[#0A3323] text-white px-5 py-2.5 rounded-xl text-sm font-semibold hover:opacity-90">
                    Buka Chat
                </a>

            </div>

        </div>

    @empty

        <div class="bg-white rounded-2xl shadow-sm p-10 text-center">

            <h3 class="font-bold text-lg text-[#0A3323]">
                Belum Ada Laporan
            </h3>

            <p class="text-sm text-gray-500 mt-2">
                Kamu belum memiliki laporan kejadian.
            </p>

        </div>

    @endforelse

</div>

@endsection
