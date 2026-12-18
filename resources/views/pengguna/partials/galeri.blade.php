{{-- Pemakaian: @include('pengguna.partials.galeri', ['gambar' => $koleksiGambar]) --}}
@php($jumlah = $gambar->count())

@if ($jumlah > 0)
    <div class="relative mt-3" data-galeri>
        <div data-track class="flex gap-2 overflow-x-auto snap-x snap-mandatory scroll-smooth rounded-xl"
            style="scrollbar-width: none; -ms-overflow-style: none;">
            @foreach ($gambar as $g)
                <a href="{{ route('gambar', $g->id_gambar) }}" target="_blank"
                    class="snap-center shrink-0 flex items-center justify-center bg-gray-100 rounded-xl {{ $jumlah > 1 ? 'w-[88%]' : 'w-full' }}">
                    <img src="{{ route('gambar', $g->id_gambar) }}" loading="lazy" alt="Gambar postingan"
                        class="max-h-[32rem] w-auto max-w-full object-contain rounded-xl">
                </a>
            @endforeach
        </div>

        @if ($jumlah > 1)
            <span data-hitung class="absolute top-3 right-3 bg-black/60 text-white text-xs px-2.5 py-1 rounded-full">1/{{ $jumlah }}</span>
            <button type="button" data-geser="-1" aria-label="Sebelumnya"
                class="hidden md:flex absolute left-2 top-1/2 -translate-y-1/2 w-9 h-9 items-center justify-center rounded-full bg-white/90 shadow text-lg">&lsaquo;</button>
            <button type="button" data-geser="1" aria-label="Berikutnya"
                class="hidden md:flex absolute right-2 top-1/2 -translate-y-1/2 w-9 h-9 items-center justify-center rounded-full bg-white/90 shadow text-lg">&rsaquo;</button>
        @endif
    </div>
@endif

<script>
    if (!window.__galeriSiap) {
        window.__galeriSiap = true;

        document.addEventListener('click', function (e) {
            const tombol = e.target.closest('[data-geser]');
            if (!tombol) return;
            const track = tombol.closest('[data-galeri]').querySelector('[data-track]');
            track.scrollBy({ left: Number(tombol.dataset.geser) * track.firstElementChild.offsetWidth, behavior: 'smooth' });
        });

        document.addEventListener('scroll', function (e) {
            if (!e.target.matches || !e.target.matches('[data-track]')) return;
            const box = e.target.closest('[data-galeri]');
            const hitung = box.querySelector('[data-hitung]');
            if (!hitung) return;
            const lebar = e.target.firstElementChild.offsetWidth + 8;
            const nomor = Math.round(e.target.scrollLeft / lebar) + 1;
            hitung.textContent = nomor + '/' + e.target.children.length;
        }, true);
    }
</script>