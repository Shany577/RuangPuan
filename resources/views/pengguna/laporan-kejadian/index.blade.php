@extends('pengguna.partials.layout')

@section('title', 'Laporkan Kejadian')

@section('content')
    <div class="bg-white rounded-2xl shadow-sm p-6 max-w-2xl space-y-4">

        <h2 class="text-xl font-bold">Laporkan Kejadian</h2>

        <form action="{{ route('pengguna.laporan-kejadian.store') }}"
              method="POST"
              enctype="multipart/form-data"
              class="space-y-3 text-sm">

            @csrf

            <div>
                <label class="block font-medium mb-1">Jenis Kejadian</label>
                <input type="text" name="jenis_kegiatan"
                    value="{{ old('jenis_kegiatan') }}"
                    maxlength="100"
                    placeholder="Contoh: Pelecehan, kekerasan, atau ancaman"
                    class="w-full px-3.5 py-2 rounded-xl border border-gray-200"
                    required>
            </div>

            <div>
                <label class="block font-medium mb-1">Tanggal Kejadian</label>
                <input type="date" name="tanggal_kejadian"
                    value="{{ old('tanggal_kejadian') }}"
                    class="w-full px-3.5 py-2 rounded-xl border border-gray-200">
            </div>

            <div>
                <label class="block font-medium mb-1">Tingkat Urgensi</label>
                <select name="tingkat_urgensi"
                    class="w-full px-3.5 py-2 rounded-xl border border-gray-200">

                    <option value="">Pilih tingkat urgensi</option>
                    <option value="rendah">Rendah</option>
                    <option value="sedang">Sedang</option>
                    <option value="tinggi">Tinggi</option>

                </select>
            </div>

            <div>
                <label class="block font-medium mb-1">
                    Kronologi dan Lokasi Kejadian
                </label>

                <textarea name="kronologi" rows="4" required
                    placeholder="Ceritakan kronologi kejadian, waktu, lokasi, dan informasi lain yang ingin disampaikan..."
                    class="w-full px-3.5 py-2 rounded-xl border border-gray-200">{{ old('kronologi') }}</textarea>
            </div>

            <div>
                <label class="block font-medium mb-1">
                    Lampiran Bukti (opsional)
                </label>

                <input type="file"
                    name="berkas[]"
                    multiple
                    accept=".jpg,.jpeg,.png,.webp,.pdf,.doc,.docx,.mp3,.m4a,.mp4"
                    class="w-full text-xs file:mr-3 file:px-3 file:py-2 file:rounded-lg file:border-0 file:bg-[#839958] file:text-white">

                <p class="text-xs text-gray-500 mt-1">
                    Foto, PDF, Word, audio, atau video.
                    Maksimal 5 berkas, masing-masing 10 MB.
                    Hanya bisa dilihat olehmu dan admin.
                </p>
            </div>

            <div class="flex justify-end gap-2 pt-2">
                <button type="submit"
                    class="px-4 py-2 rounded-xl bg-[#0A3323] text-white font-semibold">
                    Kirim Laporan Kejadian
                </button>
            </div>

        </form>
    </div>
@endsection
