@extends('pengguna.partials.layout')

@section('title', 'Postingan Saya')

@section('content')
    <div id="buat" class="bg-white rounded-2xl shadow-sm p-6 max-w-2xl space-y-4">
        <h2 class="text-xl font-bold">Buat Postingan Baru</h2>
        <form onsubmit="handleCreatePost(event)" class="space-y-3 text-sm">
                <div>
                    <label class="block font-medium mb-1">Judul Postingan</label>
                    <input type="text" id="post-title" required placeholder="Contoh: Tips menjaga batas aman saat beraktivitas"
                        class="w-full px-3.5 py-2 rounded-xl border border-gray-200 focus:outline-none focus:border-[#839958]">
                </div>
                <div>
                    <label class="block font-medium mb-1">Kategori</label>
                    <select id="post-category" class="w-full px-3.5 py-2 rounded-xl border border-gray-200 focus:outline-none focus:border-[#839958]">
                        <option value="Dukungan & Cerita">Dukungan & Cerita</option>
                        <option value="Edukasi & Kesehatan">Edukasi & Kesehatan</option>
                        <option value="Keamanan">Keamanan</option>
                    </select>
                </div>
                <div>
                    <label class="block font-medium mb-1">Isi Cerita / Informasi</label>
                    <textarea id="post-body" rows="4" required placeholder="Tuliskan cerita atau pengalamanmu di ruang yang aman ini..."
                        class="w-full px-3.5 py-2 rounded-xl border border-gray-200 focus:outline-none focus:border-[#839958]"></textarea>
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="submit" class="px-4 py-2 rounded-xl bg-[#839958] text-white font-semibold hover:bg-[#0A3323] transition">
                        Publikasikan
                    </button>
                </div>
            </form>
    </div>

    <h3 class="text-xl font-bold">Postingan Saya</h3>
    <span id="feed-count" class="text-xs text-gray-500"></span>
    <div id="posts-container" class="space-y-4"></div>
@endsection

@push('scripts')
    <script>const onlyMyPosts = true;</script>
    @include('pengguna.partials.feed-script')
@endpush