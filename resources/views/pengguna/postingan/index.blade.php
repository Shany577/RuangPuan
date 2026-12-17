@extends('pengguna.partials.layout')

@section('title', 'Postingan Saya')

@section('content')
    <div id="buat" class="bg-white rounded-2xl shadow-sm p-6 max-w-2xl space-y-4">
        <h2 class="text-xl font-bold">Buat Postingan Baru</h2>
        <p class="text-sm text-gray-600">
            Postinganmu akan ditinjau admin dulu. Kategori ditentukan admin, dan kamu akan mendapat notifikasi setelah disetujui.
        </p>

        <form action="{{ route('pengguna.postingan.store') }}" method="POST" enctype="multipart/form-data" class="space-y-3 text-sm">
            @csrf
            <div>
                <label class="block font-medium mb-1">Judul Postingan</label>
                <input type="text" name="judul" value="{{ old('judul') }}" maxlength="100" required
                    placeholder="Contoh: Tips menjaga batas aman saat beraktivitas"
                    class="w-full px-3.5 py-2 rounded-xl border border-gray-200 focus:outline-none focus:border-[#839958]">
            </div>
            <div>
                <label class="block font-medium mb-1">Isi Cerita / Informasi</label>
                <textarea name="isi" rows="5" required maxlength="5000"
                    placeholder="Tuliskan cerita atau pengalamanmu di ruang yang aman ini..."
                    class="w-full px-3.5 py-2 rounded-xl border border-gray-200 focus:outline-none focus:border-[#839958]">{{ old('isi') }}</textarea>
            </div>
            <div>
                <label class="block font-medium mb-1">Gambar <span class="text-gray-400 font-normal">(opsional, maksimal 4)</span></label>
                <input type="file" id="gambar-input" name="gambar[]" multiple accept="image/jpeg,image/png,image/webp" class="hidden">
                <button type="button" id="gambar-tombol"
                    class="px-4 py-2 rounded-xl border border-dashed border-[#839958] text-[#0A3323] hover:bg-[#F7F4D5] transition">
                    + Tambah Gambar
                </button>
                <p id="gambar-pesan" class="text-xs text-red-600 mt-1"></p>
                <div id="gambar-preview" class="flex flex-wrap gap-2 mt-2"></div>
            </div>
            <div class="flex justify-end">
                <button type="submit" class="px-4 py-2 rounded-xl bg-[#839958] text-white font-semibold hover:bg-[#0A3323] transition">
                    Kirim untuk Ditinjau
                </button>
            </div>
        </form>
    </div>

    <h3 class="text-xl font-bold">Postingan Saya</h3>

    <div class="space-y-3">
        @forelse ($pengajuan as $p)
            <div class="bg-white rounded-2xl shadow-sm p-5">
                <div class="flex items-start justify-between gap-3">
                    <h4 class="font-bold">{{ $p->judul }}</h4>
                    <span class="text-xs px-3 py-1 rounded-full font-medium shrink-0
                        {{ $p->status === 'disetujui' ? 'bg-green-100 text-green-800' : ($p->status === 'ditolak' ? 'bg-red-100 text-red-700' : ($p->status === 'dihapus' ? 'bg-gray-200 text-gray-700' : 'bg-yellow-100 text-yellow-800')) }}"> 'bg-green-100 text-green-800' : ($p->status === 'ditolak' ? 'bg-red-100 text-red-700' : 'bg-yellow-100 text-yellow-800') }}">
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

@push('scripts')
<script>
    const input = document.getElementById('gambar-input');
    const preview = document.getElementById('gambar-preview');
    const pesan = document.getElementById('gambar-pesan');
    const MAKS = 4;
    let berkas = [];

    document.getElementById('gambar-tombol').addEventListener('click', () => input.click());

    input.addEventListener('change', () => {
        pesan.textContent = '';
        for (const f of input.files) {
            if (berkas.length >= MAKS) { pesan.textContent = 'Maksimal ' + MAKS + ' gambar.'; break; }
            if (f.size > 4 * 1024 * 1024) { pesan.textContent = f.name + ' lebih dari 4 MB.'; continue; }
            berkas.push(f);
        }
        sinkron();
    });

    function sinkron() {
        const dt = new DataTransfer();
        berkas.forEach(f => dt.items.add(f));
        input.files = dt.files;

        preview.innerHTML = '';
        berkas.forEach((f, i) => {
            const kotak = document.createElement('div');
            kotak.className = 'relative';
            const img = document.createElement('img');
            img.src = URL.createObjectURL(f);
            img.className = 'w-24 h-24 object-cover rounded-xl';
            const x = document.createElement('button');
            x.type = 'button';
            x.textContent = '×';
            x.className = 'absolute -top-2 -right-2 w-6 h-6 rounded-full bg-[#0A3323] text-white text-sm leading-none';
            x.onclick = () => { berkas.splice(i, 1); sinkron(); };
            kotak.append(img, x);
            preview.append(kotak);
        });
    }
</script>
@endpush