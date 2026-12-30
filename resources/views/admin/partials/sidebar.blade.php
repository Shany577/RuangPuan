<aside class="w-full md:w-64 shrink-0 md:sticky md:top-0 md:h-screen md:overflow-y-auto bg-[#0A3323] text-white flex flex-col justify-between p-6">
    <div>
        <h1 class="text-2xl font-bold tracking-wide text-[#F7F4D5] mb-8">RuangPuan Admin</h1>
        <nav class="space-y-2 text-sm">
            @foreach ([
                ['admin.dashboard', ['admin.dashboard'], 'Dashboard Utama'],
                ['admin.pengguna.index', ['admin.pengguna.*'], 'Kelola Akun Pengguna'],
                ['admin.pendaftaran.index', ['admin.pendaftaran.*'], 'Persetujuan Pendaftaran'],
                ['admin.kategori.index', ['admin.kategori.*'], 'Kelola Kategori'],
                ['admin.postingan.index', ['admin.postingan.*'], 'Kelola Postingan'],
                ['admin.direktori-bantuan.index', ['admin.direktori-bantuan.*'], 'Kelola Direktori Bantuan'],
                ['admin.laporan-konten.index', ['admin.laporan-konten.*'], 'Tinjau Laporan Konten'],
                ['admin.laporan-kejadian.index', ['admin.laporan-kejadian.*', 'chat.show'], 'Laporan Kejadian'],
                ['admin.riwayat-laporan.index', ['admin.riwayat-laporan.*'], 'Riwayat Laporan'],
                ['admin.riwayat-laporan-kejadian.index', ['admin.riwayat-laporan-kejadian.*'], 'Riwayat Laporan Kejadian'],
            ] as [$tujuan, $pola, $label])
                <a href="{{ route($tujuan) }}" @if (request()->routeIs(...$pola)) aria-current="page" @endif
                    class="block px-4 py-2.5 rounded-xl {{ request()->routeIs(...$pola) ? 'bg-[#839958] text-white font-semibold' : 'hover:bg-[#839958]/30 transition' }}">
                    {{ $label }}
                </a>
            @endforeach
        </nav>
    </div>
    <form action="{{ route('logout') }}" method="POST" class="mt-8">
        @csrf
        <button type="submit" class="w-full bg-[#D3968C] hover:bg-red-500 text-[#0A3323] hover:text-white font-semibold py-2 rounded-xl transition">Logout</button>
    </form>
</aside>
