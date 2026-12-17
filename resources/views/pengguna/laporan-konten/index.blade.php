@extends('pengguna.partials.layout')

@section('title', 'Laporkan Konten')

@section('content')
<div class="bg-white rounded-2xl shadow-sm p-6 max-w-2xl space-y-4">
    <h2 class="text-xl font-bold">Laporkan Konten</h2>

    <form method="POST" action="{{ route('pengguna.konten.store') }}" class="space-y-4 text-sm">
        @csrf

        <div>
            <label class="block font-medium mb-1">Yang Dilaporkan</label>
            <select name="jenis" id="jenis"
                class="w-full px-3.5 py-2 rounded-xl border border-gray-200">
                <option value="postingan" @selected($jenis === 'postingan')>Postingan</option>
                <option value="komentar" @selected($jenis === 'komentar')>Komentar</option>
            </select>
        </div>

        <div>
            <label class="block font-medium mb-1">Cari Konten</label>
            <input type="text" id="cari-konten"
                placeholder="Ketik judul, nama akun, atau isi komentar..."
                class="w-full px-3.5 py-2 rounded-xl border border-gray-200">

            <div id="hasil-pencarian" class="mt-2 space-y-2"></div>
            <p id="pesan-pencarian" class="text-gray-500 text-xs mt-2">
                Ketik minimal 2 karakter untuk mencari konten.
            </p>
        </div>

        <input type="hidden" name="unggahan_id" id="unggahan_id"
            value="{{ old('unggahan_id') }}">
        <input type="hidden" name="komentar_id" id="komentar_id"
            value="{{ old('komentar_id') }}">

        <div id="konten-dipilih" class="hidden p-3 rounded-xl bg-[#F7F4D5]">
            <p class="font-semibold text-[#0A3323]">Konten yang dipilih:</p>
            <p id="detail-dipilih" class="mt-1 text-gray-700"></p>
            <button type="button" id="ganti-pilihan"
                class="text-xs text-red-600 font-semibold mt-2">
                Ganti pilihan
            </button>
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
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const jenis = document.getElementById('jenis');
    const input = document.getElementById('cari-konten');
    const hasil = document.getElementById('hasil-pencarian');
    const pesan = document.getElementById('pesan-pencarian');
    const unggahanId = document.getElementById('unggahan_id');
    const komentarId = document.getElementById('komentar_id');
    const kontenDipilih = document.getElementById('konten-dipilih');
    const detailDipilih = document.getElementById('detail-dipilih');
    const gantiPilihan = document.getElementById('ganti-pilihan');

    let timer;

    function bersihkanPilihan() {
        unggahanId.value = '';
        komentarId.value = '';
        kontenDipilih.classList.add('hidden');
        input.disabled = false;
        input.value = '';
        hasil.innerHTML = '';
        pesan.textContent = 'Ketik minimal 2 karakter untuk mencari konten.';
    }

    jenis.addEventListener('change', function () {
        bersihkanPilihan();
    });

    input.addEventListener('input', function () {
        clearTimeout(timer);

        const kataKunci = input.value.trim();

        if (kataKunci.length < 2) {
            hasil.innerHTML = '';
            pesan.textContent = 'Ketik minimal 2 karakter untuk mencari konten.';
            return;
        }

        pesan.textContent = 'Mencari konten...';

        timer = setTimeout(async function () {
            try {
                const url = new URL(
                    @json(route('pengguna.konten.cari')),
                    window.location.origin
                );

                url.searchParams.set('jenis', jenis.value);
                url.searchParams.set('q', kataKunci);

                const response = await fetch(url);
                if (!response.ok) throw new Error('Pencarian gagal');

                const data = await response.json();

                hasil.innerHTML = '';

                if (data.length === 0) {
                    pesan.textContent = 'Konten tidak ditemukan.';
                    return;
                }

                pesan.textContent = 'Pilih konten yang ingin dilaporkan.';

                data.forEach(function (item) {
                    const tombol = document.createElement('button');
                    tombol.type = 'button';
                    tombol.className =
                        'w-full text-left p-3 border border-gray-200 rounded-xl hover:bg-[#F7F4D5] transition';

                    const judul = document.createElement('p');
                    judul.className = 'font-semibold text-[#0A3323]';

                    const pemilik = document.createElement('p');
                    pemilik.className = 'text-xs text-gray-500 mt-1';

                    const isi = document.createElement('p');
                    isi.className = 'text-sm text-gray-700 mt-2';

                    if (jenis.value === 'postingan') {
                        judul.textContent = item.judul;
                        pemilik.textContent = 'Pemilik: ' + item.pemilik;
                        isi.textContent = item.isi;
                    } else {
                        judul.textContent = 'Postingan: ' + item.judul_postingan;
                        pemilik.textContent = 'Komentar oleh: ' + item.pemilik;
                        isi.textContent = item.isi;
                    }

                    tombol.append(judul, pemilik, isi);

                    tombol.addEventListener('click', function () {
                        unggahanId.value = jenis.value === 'postingan' ? item.id : '';
                        komentarId.value = jenis.value === 'komentar' ? item.id : '';

                        detailDipilih.textContent =
                            jenis.value === 'postingan'
                                ? item.judul + ' — Pemilik: ' + item.pemilik
                                : item.judul_postingan + ' — Komentar oleh: ' +
                                  item.pemilik + ' — "' + item.isi + '"';

                        kontenDipilih.classList.remove('hidden');
                        input.disabled = true;
                        hasil.innerHTML = '';
                        pesan.textContent = '';
                    });

                    hasil.appendChild(tombol);
                });
            } catch (error) {
                hasil.innerHTML = '';
                pesan.textContent = 'Terjadi kesalahan saat mencari konten.';
            }
        }, 300);
    });

    gantiPilihan.addEventListener('click', bersihkanPilihan);

    document.querySelector('form').addEventListener('submit', function (event) {
        const id = jenis.value === 'postingan'
            ? unggahanId.value
            : komentarId.value;

        if (!id) {
            event.preventDefault();
            alert('Silakan cari dan pilih konten yang ingin dilaporkan.');
        }
    });
});
</script>
@endpush
```