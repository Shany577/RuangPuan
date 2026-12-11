@extends('pengguna.partials.layout')

@section('title', 'Direktori Bantuan')

@section('content')
        <section id="section-bantuan" class="bg-white p-6 rounded-2xl shadow-sm border-t-4 border-[#0A3323] space-y-4">
            <div>
                <h3 class="text-lg font-bold text-[#0A3323]">Direktori Bantuan</h3>
                <p class="text-sm text-gray-600 mt-0.5">
                    Temukan informasi layanan pendampingan, konseling, dan kontak bantuan terpercaya yang tersedia untukmu.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">
                <div class="p-4 rounded-xl bg-[#F7F4D5]/70 border border-[#839958]/30 space-y-2">
                    <span class="text-[11px] font-semibold bg-[#839958] text-white px-2.5 py-0.5 rounded-full">Konseling</span>
                    <h4 class="font-bold text-[#0A3323]">Layanan Konseling Sebaya</h4>
                    <p class="text-xs text-gray-600">Pendampingan empatik untuk berbagi cerita dan menjaga kesehatan mental.</p>
                    <button type="button" onclick="showToast('Info kontak Layanan Konseling Sebaya siap dihubungi melalui kanal resmi RuangPuan.')"
                        class="text-xs font-semibold text-[#0A3323] underline">
                        Lihat Detail Layanan
                    </button>
                </div>

                <div class="p-4 rounded-xl bg-[#F7F4D5]/70 border border-[#839958]/30 space-y-2">
                    <span class="text-[11px] font-semibold bg-[#0A3323] text-white px-2.5 py-0.5 rounded-full">Pendampingan</span>
                    <h4 class="font-bold text-[#0A3323]">Bantuan Hukum & Advokasi</h4>
                    <p class="text-xs text-gray-600">Panduan awal dan rujukan pendampingan terkait hak dan keamanan diri.</p>
                    <button type="button" onclick="showToast('Panduan Bantuan Hukum & Advokasi tersedia untuk anggota terdaftar.')"
                        class="text-xs font-semibold text-[#0A3323] underline">
                        Lihat Detail Layanan
                    </button>
                </div>

                <div class="p-4 rounded-xl bg-[#F7F4D5]/70 border border-[#D3968C] space-y-2">
                    <span class="text-[11px] font-semibold bg-[#D3968C] text-[#0A3323] px-2.5 py-0.5 rounded-full">Darurat</span>
                    <h4 class="font-bold text-[#0A3323]">Saluran Respons Cepat</h4>
                    <p class="text-xs text-gray-600">Akses cepat informasi darurat saat kamu membutuhkan bantuan segera.</p>
                    <button type="button" onclick="location.href='{{ route('pengguna.kejadian') }}'"
                        class="text-xs font-semibold text-[#0A3323] underline">
                        Laporkan Kejadian Sekarang
                    </button>
                </div>
            </div>
        </section>
@endsection