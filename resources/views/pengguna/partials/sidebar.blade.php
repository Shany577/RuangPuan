<aside class="w-full lg:w-64 bg-[#0A3323] text-white flex flex-col justify-between p-6 lg:h-screen lg:sticky lg:top-0 lg:overflow-y-auto shrink-0">
        <div>
            <div class="flex items-center justify-between mb-8">
                <div>
                    <h1 class="text-2xl font-bold tracking-wide text-[#F7F4D5]">RuangPuan</h1>
                    <p class="text-xs text-[#F7F4D5]/75 mt-0.5">Ruang Aman & Komunitas</p>
                </div>
                <span class="text-[11px] bg-[#839958]/30 text-[#F7F4D5] px-2.5 py-1 rounded-full">
                    Anggota
                </span>
            </div>

            <nav class="space-y-2 text-sm" id="sidebar-nav">
                <a href="{{ route('pengguna.dashboard') }}"
                    class="block px-4 py-2.5 rounded-xl {{ request()->routeIs('pengguna.dashboard') && '' === '' ? 'bg-[#839958] text-white font-semibold' : 'hover:bg-[#839958]/30' }}">
                    Beranda Komunitas
                </a>
                <a href="{{ route('pengguna.postingan.buat') }}"
                    class="block px-4 py-2.5 rounded-xl {{ request()->routeIs('pengguna.postingan.buat') ? 'bg-[#839958] text-white font-semibold' : 'hover:bg-[#839958]/30' }}">
                    + Buat Postingan
                </a>
                <a href="{{ route('pengguna.postingan') }}"
                    class="block px-4 py-2.5 rounded-xl {{ request()->routeIs('pengguna.postingan') ? 'bg-[#839958] text-white font-semibold' : 'hover:bg-[#839958]/30' }}">
                    Postingan Saya
                </a>
                <a href="{{ route('pengguna.direktori') }}"
                    class="block px-4 py-2.5 rounded-xl {{ request()->routeIs('pengguna.direktori') && '' === '' ? 'bg-[#839958] text-white font-semibold' : 'hover:bg-[#839958]/30' }}">
                    Direktori Bantuan
                </a>
                <a href="{{ route('pengguna.konten') }}"
                    class="block px-4 py-2.5 rounded-xl {{ request()->routeIs('pengguna.konten') && '' === '' ? 'bg-[#839958] text-white font-semibold' : 'hover:bg-[#839958]/30' }}">
                    Laporkan Konten
                </a>
                @if (Route::has('laporan-saya'))
                    <a href="{{ route('laporan-saya') }}"
                        class="block px-4 py-2.5 rounded-xl {{ request()->routeIs('laporan-saya', 'chat.show') ? 'bg-[#839958] text-white font-semibold' : 'hover:bg-[#839958]/30' }}">
                        Laporan Saya
                    </a>
                @endif
                <a href="{{ route('pengguna.notifikasi') }}"
                    class="flex items-center justify-between px-4 py-2.5 rounded-xl {{ request()->routeIs('pengguna.notifikasi') ? 'bg-[#839958] text-white font-semibold' : 'hover:bg-[#839958]/30' }}">
                    <span>Notifikasi</span>
                    @php($belumDibaca = \Illuminate\Support\Facades\DB::table('notifikasi')->where('pengguna_id', Auth::id())->where('sudah_dibaca', 0)->count())
                    @if ($belumDibaca > 0)
                        <span class="text-[11px] bg-[#D3968C] text-[#0A3323] font-bold px-2 py-0.5 rounded-full">{{ $belumDibaca }}</span>
                    @endif
                </a>
            </nav>
        </div>

        <div class="pt-6 mt-8 border-t border-white/10 space-y-3">
            <div class="bg-white/10 rounded-xl p-3 text-xs">
                <p class="text-[#F7F4D5]/70">Masuk sebagai</p>
                <p class="font-semibold text-white truncate">{{ Auth::user()->nama ?? 'Pengguna RuangPuan' }}</p>
            </div>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit"
                    class="w-full bg-[#D3968C] hover:bg-red-500 text-[#0A3323] hover:text-white font-semibold py-2 rounded-xl text-sm transition">
                    Logout
                </button>
            </form>
        </div>
    </aside>
    <script>
    (function () {
        const buat = document.getElementById('menu-buat');
        const saya = document.getElementById('menu-saya');
        if (!buat || !saya) return;

        const aktif = ['bg-[#839958]', 'text-white', 'font-semibold'];

        function atur() {
            const dibuat = location.hash === '#buat';
            if (!saya.classList.contains('bg-[#839958]') && !dibuat) return;
            buat.classList.remove(...aktif);
            saya.classList.remove(...aktif);
            (dibuat ? buat : saya).classList.add(...aktif);
        }

        atur();
        window.addEventListener('hashchange', atur);
    })();
</script>