@extends('pengguna.partials.layout')

@section('title', 'Laporkan Konten')

@section('content')
    <div class="bg-white rounded-2xl shadow-sm p-6 max-w-2xl space-y-4">
        <h2 class="text-xl font-bold">Laporkan Konten</h2>
        <form onsubmit="handleReport(event, 'Laporan konten diterima dan akan ditinjau tim moderasi.')" class="space-y-3 text-sm">
                <div>
                    <label class="block font-medium mb-1">Alasan Pelaporan</label>
                    <select class="w-full px-3.5 py-2 rounded-xl border border-gray-200">
                        <option>Konten tidak pantas atau melanggar aturan komunitas</option>
                        <option>Informasi menyesatkan</option>
                        <option>Spam atau promosi tidak relevan</option>
                    </select>
                </div>
                <div>
                    <label class="block font-medium mb-1">Catatan Tambahan</label>
                    <textarea rows="3" placeholder="Jelaskan secara singkat alasan pelaporan..."
                        class="w-full px-3.5 py-2 rounded-xl border border-gray-200"></textarea>
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="submit" class="px-4 py-2 rounded-xl bg-[#D3968C] text-[#0A3323] font-semibold">Kirim Laporan</button>
                </div>
            </form>
    </div>
@endsection