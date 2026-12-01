
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Pengguna - RuangPuan</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-[#F7F4D5] text-[#0A3323] font-sans min-h-screen flex flex-col lg:flex-row">

    <!-- SIDEBAR -->
    <aside class="w-full lg:w-64 bg-[#0A3323] text-white flex flex-col justify-between p-6 lg:min-h-screen shrink-0">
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
                <button type="button" onclick="switchSection('beranda')" data-nav="beranda"
                    class="nav-item w-full text-left px-4 py-2.5 rounded-xl bg-[#839958] text-white font-semibold transition">
                    Beranda Komunitas
                </button>

                <button type="button" onclick="openModal('modal-postingan')"
                    class="nav-item w-full text-left px-4 py-2.5 rounded-xl hover:bg-[#839958]/30 transition">
                    + Buat Postingan
                </button>

                <button type="button" onclick="switchSection('postingan-saya')" data-nav="postingan-saya"
                    class="nav-item w-full text-left px-4 py-2.5 rounded-xl hover:bg-[#839958]/30 transition">
                    Postingan Saya
                </button>

                <button type="button" onclick="switchSection('bantuan')" data-nav="bantuan"
                    class="nav-item w-full text-left px-4 py-2.5 rounded-xl hover:bg-[#839958]/30 transition">
                    Direktori Bantuan
                </button>

                <button type="button" onclick="openModal('modal-lapor-konten')"
                    class="nav-item w-full text-left px-4 py-2.5 rounded-xl hover:bg-[#839958]/30 transition">
                    Laporkan Konten
                </button>

                <button type="button" onclick="openModal('modal-lapor-kejadian')"
                    class="nav-item w-full text-left px-4 py-2.5 rounded-xl hover:bg-[#839958]/30 transition">
                    Laporkan Kejadian
                </button>
            </nav>
        </div>

        <div class="pt-6 mt-8 border-t border-white/10 space-y-3">
            <div class="bg-white/10 rounded-xl p-3 text-xs">
                <p class="text-[#F7F4D5]/70">Masuk sebagai</p>
                <p class="font-semibold text-white truncate">
                    {{ Auth::user()->nama ?? 'Pengguna RuangPuan' }}
                </p>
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

    <!-- KONTEN UTAMA -->
    <main class="flex-1 p-5 md:p-8 space-y-6 max-w-6xl w-full mx-auto">

        <!-- NOTIFIKASI -->
        <div id="toast-banner"
            class="{{ session('success') || $errors->any() ? '' : 'hidden' }} bg-[#0A3323] text-[#F7F4D5] px-4 py-3 rounded-xl shadow-md text-sm flex items-center justify-between">
            <span id="toast-message">
                @if(session('success'))
                    {{ session('success') }}
                @elseif($errors->any())
                    {{ $errors->first() }}
                @endif
            </span>

            <button type="button" onclick="hideToast()" class="text-xs underline ml-4">
                Tutup
            </button>
        </div>

        <!-- HEADER -->
        <div class="bg-white p-6 rounded-2xl shadow-md border-l-4 border-[#839958] flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <p class="text-xs uppercase tracking-wider font-semibold text-[#839958]">
                    Dashboard Pengguna
                </p>

                <h2 class="text-2xl font-bold text-[#0A3323] mt-0.5">
                    Halo, {{ Auth::user()->nama ?? 'Pengguna' }}!
                </h2>

                <p class="text-gray-600 text-sm mt-1">
                    Selamat datang di beranda komunitas RuangPuan. Bagikan cerita, beri dukungan, atau akses bantuan dengan aman.
                </p>
            </div>

            <div class="flex flex-wrap gap-3">
                <button type="button" onclick="openModal('modal-postingan')"
                    class="bg-[#839958] hover:bg-[#0A3323] text-white font-semibold px-4 py-2.5 rounded-xl text-sm transition shadow-sm">
                    + Buat Postingan
                </button>

                <button type="button" onclick="openModal('modal-lapor-kejadian')"
                    class="bg-[#D3968C] hover:bg-[#0A3323] text-[#0A3323] hover:text-white font-semibold px-4 py-2.5 rounded-xl text-sm transition shadow-sm">
                    Lapor Kejadian
                </button>
            </div>
        </div>

        <!-- STATISTIK -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="bg-white p-4 rounded-2xl shadow-sm border border-[#839958]/20">
                <p class="text-xs text-gray-500">Total Postingan Komunitas</p>
                <p id="stat-total-post" class="text-2xl font-bold text-[#0A3323] mt-1">0</p>
            </div>

            <div class="bg-white p-4 rounded-2xl shadow-sm border border-[#839958]/20">
                <p class="text-xs text-gray-500">Postingan Saya</p>
                <p id="stat-my-post" class="text-2xl font-bold text-[#839958] mt-1">0</p>
            </div>

            <div class="bg-white p-4 rounded-2xl shadow-sm border border-[#839958]/20">
                <p class="text-xs text-gray-500">Layanan Bantuan Aktif</p>
                <p class="text-2xl font-bold text-[#0A3323] mt-1">3</p>
            </div>
        </div>

        <!-- BERANDA KOMUNITAS -->
        <section id="section-beranda" class="space-y-4">

            <!-- FILTER DAN PENCARIAN -->
            <div class="bg-white p-4 rounded-2xl shadow-sm flex flex-col md:flex-row md:items-center md:justify-between gap-3">

                <div class="flex flex-wrap gap-2" id="category-filters">
                    <button type="button" onclick="setCategory('Semua')" data-cat="Semua"
                        class="cat-btn px-3.5 py-1.5 rounded-full text-xs font-semibold bg-[#0A3323] text-white transition">
                        Semua
                    </button>

                    @foreach ($kategori->unique('nama_kategori') as $item)
                        <button type="button"
                            onclick="setCategory(@js($item->nama_kategori))"
                            data-cat="{{ $item->nama_kategori }}"
                            class="cat-btn px-3.5 py-1.5 rounded-full text-xs font-semibold bg-[#F7F4D5] text-[#0A3323] hover:bg-[#839958]/30 transition">
                            {{ $item->nama_kategori }}
                        </button>
                    @endforeach
                </div>

                <input type="text" id="search-input"
                    oninput="renderPosts()"
                    placeholder="Cari topik atau kata kunci..."
                    class="w-full md:w-64 px-3.5 py-2 text-xs rounded-xl border border-gray-200 focus:outline-none focus:border-[#839958]">
            </div>

            <div class="flex items-center justify-between">
                <h3 id="feed-heading" class="text-xl font-bold text-[#0A3323]">
                    Beranda Komunitas
                </h3>

                <span id="feed-count" class="text-xs text-gray-500"></span>
            </div>

            <div id="posts-container" class="space-y-4"></div>
        </section>

        <!-- DIREKTORI BANTUAN -->
        <section id="section-bantuan"
            class="bg-white p-6 rounded-2xl shadow-sm border-t-4 border-[#0A3323] space-y-4">

            <div>
                <h3 class="text-lg font-bold text-[#0A3323]">Direktori Bantuan</h3>
                <p class="text-sm text-gray-600 mt-0.5">
                    Temukan informasi layanan pendampingan, konseling, dan kontak bantuan terpercaya yang tersedia untukmu.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">

                <div class="p-4 rounded-xl bg-[#F7F4D5]/70 border border-[#839958]/30 space-y-2">
                    <span class="text-[11px] font-semibold bg-[#839958] text-white px-2.5 py-0.5 rounded-full">
                        Konseling
                    </span>

                    <h4 class="font-bold text-[#0A3323]">Layanan Konseling Sebaya</h4>

                    <p class="text-xs text-gray-600">
                        Pendampingan empatik untuk berbagi cerita dan menjaga kesehatan mental.
                    </p>

                    <button type="button"
                        onclick="showToast('Informasi kontak layanan ini belum terhubung ke database.')"
                        class="text-xs font-semibold text-[#0A3323] underline">
                        Lihat Detail Layanan
                    </button>
                </div>

                <div class="p-4 rounded-xl bg-[#F7F4D5]/70 border border-[#839958]/30 space-y-2">
                    <span class="text-[11px] font-semibold bg-[#0A3323] text-white px-2.5 py-0.5 rounded-full">
                        Pendampingan
                    </span>

                    <h4 class="font-bold text-[#0A3323]">Bantuan Hukum & Advokasi</h4>

                    <p class="text-xs text-gray-600">
                        Panduan awal dan rujukan pendampingan terkait hak dan keamanan diri.
                    </p>

                    <button type="button"
                        onclick="showToast('Informasi kontak layanan ini belum terhubung ke database.')"
                        class="text-xs font-semibold text-[#0A3323] underline">
                        Lihat Detail Layanan
                    </button>
                </div>

                <div class="p-4 rounded-xl bg-[#F7F4D5]/70 border border-[#D3968C] space-y-2">
                    <span class="text-[11px] font-semibold bg-[#D3968C] text-[#0A3323] px-2.5 py-0.5 rounded-full">
                        Darurat
                    </span>

                    <h4 class="font-bold text-[#0A3323]">Saluran Respons Cepat</h4>

                    <p class="text-xs text-gray-600">
                        Akses cepat informasi darurat saat kamu membutuhkan bantuan segera.
                    </p>

                    <button type="button" onclick="openModal('modal-lapor-kejadian')"
                        class="text-xs font-semibold text-[#0A3323] underline">
                        Laporkan Kejadian Sekarang
                    </button>
                </div>

            </div>
        </section>
    </main>

    <!-- MODAL BUAT POSTINGAN -->
    <div id="modal-postingan"
        class="fixed inset-0 bg-black/50 hidden items-center justify-center p-4 z-50">

        <div class="bg-white rounded-2xl max-w-lg w-full p-6 space-y-4 shadow-xl">

            <div class="flex items-center justify-between">
                <h3 class="text-lg font-bold text-[#0A3323]">Buat Postingan Baru</h3>

                <button type="button" onclick="closeModal('modal-postingan')"
                    class="text-gray-400 hover:text-gray-700 text-xl">
                    &times;
                </button>
            </div>

            <form action="{{ route('pengguna.postingan.store') }}" method="POST" class="space-y-3 text-sm">
                @csrf

                <div>
                    <label class="block font-medium mb-1">Judul Postingan</label>

                    <input type="text" name="judul" id="post-title"
                        maxlength="100" required
                        value="{{ old('judul') }}"
                        placeholder="Contoh: Tips menjaga batas aman saat beraktivitas"
                        class="w-full px-3.5 py-2 rounded-xl border border-gray-200 focus:outline-none focus:border-[#839958]">
                </div>

                <div>
                    <label class="block font-medium mb-1">Kategori</label>

                    <select name="kategori_id_kategori1" id="post-category" required
                        class="w-full px-3.5 py-2 rounded-xl border border-gray-200 focus:outline-none focus:border-[#839958]">

                        @foreach ($kategori->unique('nama_kategori') as $item)
                            <option value="{{ $item->id_kategori }}"
                                {{ old('kategori_id_kategori1') == $item->id_kategori ? 'selected' : '' }}>
                                {{ $item->nama_kategori }}
                            </option>
                        @endforeach

                    </select>
                </div>

                <div>
                    <label class="block font-medium mb-1">Isi Cerita / Informasi</label>

                    <textarea name="isi" id="post-body" rows="4" required
                        placeholder="Tuliskan cerita atau pengalamanmu di ruang yang aman ini..."
                        class="w-full px-3.5 py-2 rounded-xl border border-gray-200 focus:outline-none focus:border-[#839958]">{{ old('isi') }}</textarea>
                </div>

                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" onclick="closeModal('modal-postingan')"
                        class="px-4 py-2 rounded-xl border text-gray-600">
                        Batal
                    </button>

                    <button type="submit"
                        class="px-4 py-2 rounded-xl bg-[#839958] text-white font-semibold hover:bg-[#0A3323] transition">
                        Publikasikan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL LAPORKAN KONTEN -->
    <div id="modal-lapor-konten"
        class="fixed inset-0 bg-black/50 hidden items-center justify-center p-4 z-50">

        <div class="bg-white rounded-2xl max-w-md w-full p-6 space-y-4 shadow-xl">

            <div class="flex items-center justify-between">
                <h3 class="text-lg font-bold text-[#0A3323]">Laporkan Konten</h3>

                <button type="button" onclick="closeModal('modal-lapor-konten')"
                    class="text-gray-400 hover:text-gray-700 text-xl">
                    &times;
                </button>
            </div>

            <form onsubmit="handleReport(event, 'modal-lapor-konten')" class="space-y-3 text-sm">

                <div>
                    <label class="block font-medium mb-1">Alasan Pelaporan</label>

                    <select id="report-reason" required
                        class="w-full px-3.5 py-2 rounded-xl border border-gray-200">
                        <option value="Konten tidak pantas atau melanggar aturan komunitas">
                            Konten tidak pantas atau melanggar aturan komunitas
                        </option>
                        <option value="Informasi menyesatkan">Informasi menyesatkan</option>
                        <option value="Spam atau promosi tidak relevan">
                            Spam atau promosi tidak relevan
                        </option>
                    </select>
                </div>

                <div>
                    <label class="block font-medium mb-1">Catatan Tambahan</label>

                    <textarea id="report-note" rows="3"
                        placeholder="Jelaskan secara singkat alasan pelaporan..."
                        class="w-full px-3.5 py-2 rounded-xl border border-gray-200"></textarea>
                </div>

                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" onclick="closeModal('modal-lapor-konten')"
                        class="px-4 py-2 rounded-xl border text-gray-600">
                        Batal
                    </button>

                    <button type="submit"
                        class="px-4 py-2 rounded-xl bg-[#D3968C] text-[#0A3323] font-semibold">
                        Kirim Laporan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL LAPORKAN KEJADIAN -->
    <div id="modal-lapor-kejadian"
        class="fixed inset-0 bg-black/50 hidden items-center justify-center p-4 z-50">

        <div class="bg-white rounded-2xl max-w-md w-full p-6 space-y-4 shadow-xl">

            <div class="flex items-center justify-between">
                <h3 class="text-lg font-bold text-[#0A3323]">Laporkan Kejadian</h3>

                <button type="button" onclick="closeModal('modal-lapor-kejadian')"
                    class="text-gray-400 hover:text-gray-700 text-xl">
                    &times;
                </button>
            </div>

            <form onsubmit="handleReport(event, 'modal-lapor-kejadian')" class="space-y-3 text-sm">

                <div>
                    <label class="block font-medium mb-1">Waktu / Lokasi Kejadian</label>

                    <input type="text" id="incident-location" required
                        placeholder="Contoh: Hari ini, area kampus / transportasi umum"
                        class="w-full px-3.5 py-2 rounded-xl border border-gray-200">
                </div>

                <div>
                    <label class="block font-medium mb-1">Kronologi Singkat</label>

                    <textarea id="incident-story" rows="3" required
                        placeholder="Ceritakan kejadian yang ingin kamu laporkan..."
                        class="w-full px-3.5 py-2 rounded-xl border border-gray-200"></textarea>
                </div>

                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" onclick="closeModal('modal-lapor-kejadian')"
                        class="px-4 py-2 rounded-xl border text-gray-600">
                        Batal
                    </button>

                    <button type="submit"
                        class="px-4 py-2 rounded-xl bg-[#0A3323] text-white font-semibold">
                        Kirim Laporan Kejadian
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- JAVASCRIPT -->
    <script>
        const csrfToken = @json(csrf_token());

        const commentRouteTemplate = @json(
            route('pengguna.komentar.store', ['id' => 'POST_ID_PLACEHOLDER'])
        );

        // Data postingan berasal dari database melalui UserDashboardController
        let posts = @json($posts);

        let activeCategory = 'Semua';
        let onlyMyPosts = false;

        // Mengamankan teks sebelum ditampilkan ke HTML
        function escapeHtml(value) {
            return String(value ?? '').replace(/[&<>"']/g, function(character) {
                return {
                    '&': '&amp;',
                    '<': '&lt;',
                    '>': '&gt;',
                    '"': '&quot;',
                    "'": '&#039;'
                }[character];
            });
        }

        // Berpindah bagian dashboard
        function switchSection(mode) {
            onlyMyPosts = (mode === 'postingan-saya');

            document.getElementById('feed-heading').textContent =
                onlyMyPosts ? 'Postingan Saya' : 'Beranda Komunitas';

            if (mode === 'bantuan') {
                document.getElementById('section-bantuan')
                    .scrollIntoView({ behavior: 'smooth' });
            } else {
                document.getElementById('section-beranda')
                    .scrollIntoView({ behavior: 'smooth' });
            }

            document.querySelectorAll('.nav-item').forEach(button => {
                const isActive = button.dataset.nav === mode;

                button.classList.toggle('bg-[#839958]', isActive);
                button.classList.toggle('text-white', isActive);
                button.classList.toggle('font-semibold', isActive);
            });

            renderPosts();
        }

        // Filter kategori
        function setCategory(category) {
            activeCategory = category;

            document.querySelectorAll('.cat-btn').forEach(button => {
                const selected = button.dataset.cat === category;

                button.classList.toggle('bg-[#0A3323]', selected);
                button.classList.toggle('text-white', selected);
                button.classList.toggle('bg-[#F7F4D5]', !selected);
                button.classList.toggle('text-[#0A3323]', !selected);
            });

            renderPosts();
        }

        // Like sementara di tampilan browser
        function toggleLike(id) {
            const post = posts.find(item => Number(item.id) === Number(id));

            if (!post) return;

            post.liked = !post.liked;
            post.likes = Math.max(
                0,
                Number(post.likes || 0) + (post.liked ? 1 : -1)
            );

            renderPosts();
            showToast('Like ini masih sementara dan belum disimpan ke database.');
        }

        // Membuka atau menutup komentar
        function toggleComments(id) {
            const post = posts.find(item => Number(item.id) === Number(id));

            if (!post) return;

            post.showComments = !post.showComments;
            renderPosts();
        }

        // Hapus sementara dari tampilan
        function deletePost(id) {
            const confirmed = confirm(
                'Yakin ingin menghapus postingan dari tampilan ini?'
            );

            if (!confirmed) return;

            posts = posts.filter(item => Number(item.id) !== Number(id));

            renderPosts();

            showToast('Postingan disembunyikan sementara. Belum dihapus dari database.');
        }

        // Laporan belum disambungkan ke controller dan database
        function handleReport(event, modalId) {
            event.preventDefault();

            showToast(
                'Form laporan belum terhubung ke database. Laporan belum dikirim.'
            );

            event.target.reset();
            closeModal(modalId);
        }

        // Modal
        function openModal(id) {
            const element = document.getElementById(id);

            if (!element) return;

            element.classList.remove('hidden');
            element.classList.add('flex');
        }

        function closeModal(id) {
            const element = document.getElementById(id);

            if (!element) return;

            element.classList.add('hidden');
            element.classList.remove('flex');
        }

        // Toast
        function showToast(message) {
            const banner = document.getElementById('toast-banner');

            document.getElementById('toast-message').textContent = message;

            banner.classList.remove('hidden');
        }

        function hideToast() {
            document.getElementById('toast-banner').classList.add('hidden');
        }

        // Statistik postingan
        function updateStats() {
            document.getElementById('stat-total-post').textContent = posts.length;

            document.getElementById('stat-my-post').textContent =
                posts.filter(post => post.isMine).length;
        }

        // Menampilkan postingan
        function renderPosts() {
            const searchInput = document.getElementById('search-input');
            const query = searchInput.value.toLowerCase().trim();

            const filteredPosts = posts.filter(post => {
                const matchMine = !onlyMyPosts || post.isMine;

                const matchCategory =
                    activeCategory === 'Semua' ||
                    post.category === activeCategory;

                const matchSearch =
                    !query ||
                    String(post.title || '').toLowerCase().includes(query) ||
                    String(post.content || '').toLowerCase().includes(query) ||
                    String(post.category || '').toLowerCase().includes(query) ||
                    String(post.author || '').toLowerCase().includes(query);

                return matchMine && matchCategory && matchSearch;
            });

            const container = document.getElementById('posts-container');

            document.getElementById('feed-count').textContent =
                `${filteredPosts.length} postingan ditampilkan`;

            updateStats();

            if (filteredPosts.length === 0) {
                container.innerHTML = `
                    <div class="bg-white p-8 rounded-2xl text-center text-sm text-gray-500 shadow-sm">
                        Belum ada postingan yang sesuai dengan filter atau kata kunci saat ini.
                    </div>
                `;

                return;
            }

            container.innerHTML = filteredPosts.map(post => {
                const id = Number(post.id);
                const comments = Array.isArray(post.comments) ? post.comments : [];

                const commentHtml = comments.length > 0
                    ? comments.map(comment => `
                        <p class="bg-white px-3 py-2 rounded-lg">
                            ${escapeHtml(comment)}
                        </p>
                    `).join('')
                    : `
                        <p class="text-gray-500">
                            Belum ada komentar. Jadilah yang pertama memberi dukungan.
                        </p>
                    `;

                const commentAction = commentRouteTemplate.replace(
                    'POST_ID_PLACEHOLDER',
                    encodeURIComponent(id)
                );

                return `
                    <article class="bg-white p-6 rounded-2xl shadow-sm border-t-4 border-[#839958] space-y-4">

                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <h4 class="font-bold text-[#0A3323] text-base">
                                    ${escapeHtml(post.title)}
                                </h4>

                                <p class="text-xs text-gray-500 mt-0.5">
                                    Oleh
                                    <span class="font-medium text-[#0A3323]">
                                        ${escapeHtml(post.author)}
                                    </span>
                                    • Kategori: ${escapeHtml(post.category)}
                                    • ${escapeHtml(post.time)}
                                </p>
                            </div>

                            <span class="text-xs bg-[#F7F4D5] text-[#0A3323] px-3 py-1 rounded-full font-medium shrink-0">
                                ${escapeHtml(post.visibility)}
                            </span>
                        </div>

                        <p class="text-sm text-gray-700 leading-relaxed whitespace-pre-line">
                            ${escapeHtml(post.content)}
                        </p>

                        <div class="flex flex-wrap items-center justify-between pt-3 border-t border-gray-100 text-sm gap-2">

                            <div class="flex items-center gap-4">
                                <button type="button"
                                    onclick="toggleLike(${id})"
                                    class="${post.liked ? 'text-red-600' : 'text-[#839958] hover:text-[#0A3323]'} font-semibold transition">
                                    ${post.liked ? '♥' : '♡'} Like (${Number(post.likes || 0)})
                                </button>

                                <button type="button"
                                    onclick="toggleComments(${id})"
                                    class="text-[#0A3323] hover:text-[#839958] font-semibold transition">
                                    💬 Komentar (${comments.length})
                                </button>
                            </div>

                            <div class="flex items-center gap-3 text-xs">
                                ${post.isMine ? `
                                    <button type="button"
                                        onclick="deletePost(${id})"
                                        class="text-gray-600 hover:text-red-600">
                                        Hapus
                                    </button>
                                ` : ''}

                                <button type="button"
                                    onclick="openModal('modal-lapor-konten')"
                                    class="text-[#D3968C] hover:underline font-semibold">
                                    Laporkan Konten
                                </button>
                            </div>
                        </div>

                        ${post.showComments ? `
                            <div class="bg-[#F7F4D5]/60 rounded-xl p-4 space-y-3">

                                <div class="space-y-1.5 text-xs text-gray-700">
                                    ${commentHtml}
                                </div>

                                <form
                                    action="${escapeHtml(commentAction)}"
                                    method="POST"
                                    class="flex gap-2">

                                    <input
                                        type="hidden"
                                        name="_token"
                                        value="${escapeHtml(csrfToken)}">

                                    <input
                                        type="text"
                                        name="isi_komentar"
                                        required
                                        maxlength="5000"
                                        placeholder="Tulis komentar dukungan..."
                                        class="flex-1 px-3 py-1.5 text-xs rounded-lg border border-gray-200 bg-white focus:outline-none focus:border-[#839958]">

                                    <button type="submit"
                                        class="px-3 py-1.5 rounded-lg bg-[#839958] text-white text-xs font-semibold hover:bg-[#0A3323] transition">
                                        Kirim
                                    </button>
                                </form>

                            </div>
                        ` : ''}

                    </article>
                `;
            }).join('');
        }

        // Jika validasi postingan gagal, buka kembali modal postingan.
        // Validasi komentar tidak akan membuka modal postingan.
        @if ($errors->any() && (
            old('judul') !== null ||
            old('isi') !== null ||
            old('kategori_id_kategori1') !== null
        ))
            openModal('modal-postingan');
        @endif

        // Tampilkan data awal
        renderPosts();
    </script>

</body>
</html>
