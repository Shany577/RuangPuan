<script>
        const currentUserName = @json(Auth::user()->nama ?? 'Pengguna');

        const storageKey = 'ruangpuan_posts_' + @json(Auth::id());
        let posts = JSON.parse(localStorage.getItem(storageKey) || '[]');

        // cegah kode HTML dari isian pengguna ikut dijalankan
        const aman = (t) => String(t).replace(/[&<>"']/g, c => '&#' + c.charCodeAt(0) + ';');

        let activeCategory = 'Semua';

        function setCategory(cat) {
            activeCategory = cat;
            document.querySelectorAll('.cat-btn').forEach(btn => {
                const selected = btn.dataset.cat === cat;
                btn.classList.toggle('bg-[#0A3323]', selected);
                btn.classList.toggle('text-white', selected);
                btn.classList.toggle('bg-[#F7F4D5]', !selected);
                btn.classList.toggle('text-[#0A3323]', !selected);
            });
            renderPosts();
        }

        function toggleLike(id) {
            const post = posts.find(p => p.id === id);
            if (!post) return;
            post.liked = !post.liked;
            post.likes += post.liked ? 1 : -1;
            renderPosts();
        }

        function toggleComments(id) {
            const post = posts.find(p => p.id === id);
            if (!post) return;
            post.showComments = !post.showComments;
            renderPosts();
        }

        function addComment(event, id) {
            event.preventDefault();
            const input = document.getElementById(`comment-input-${id}`);
            const text = input.value.trim();
            if (!text) return;

            const post = posts.find(p => p.id === id);
            if (!post) return;
            post.comments.push(`${currentUserName}: ${text}`);
            post.showComments = true;
            input.value = '';
            renderPosts();
            showToast('Komentar berhasil ditambahkan.');
        }

        function deletePost(id) {
            posts = posts.filter(p => p.id !== id);
            renderPosts();
            showToast('Postingan dihapus dari tampilan saat ini.');
        }

        function handleCreatePost(event) {
            event.preventDefault();
            const title = document.getElementById('post-title').value.trim();
            const category = document.getElementById('post-category').value;
            const body = document.getElementById('post-body').value.trim();
            if (!title || !body) return;

            posts.unshift({
                id: Date.now(),
                author: currentUserName,
                isMine: true,
                title,
                category,
                time: 'Baru saja',
                visibility: 'Publik',
                content: body,
                likes: 0,
                liked: false,
                comments: [],
                showComments: false
            });

            event.target.reset();
                        renderPosts();
            showToast('Postingan baru berhasil ditambahkan ke beranda.');
        }

        function updateStats() {
            const total = document.getElementById('stat-total-post');
            if (!total) return;
            total.textContent = posts.length;
            document.getElementById('stat-my-post').textContent = posts.filter(p => p.isMine).length;
        }

        function renderPosts() {
            localStorage.setItem(storageKey, JSON.stringify(posts));

            const query = (document.getElementById('search-input')?.value || '').toLowerCase().trim();
            const filtered = posts.filter(post => {
                const matchMine = !onlyMyPosts || post.isMine;
                const matchCat = activeCategory === 'Semua' || post.category === activeCategory;
                const matchSearch = !query ||
                    post.title.toLowerCase().includes(query) ||
                    post.content.toLowerCase().includes(query) ||
                    post.category.toLowerCase().includes(query);
                return matchMine && matchCat && matchSearch;
            });

            const container = document.getElementById('posts-container');
            document.getElementById('feed-count').textContent = `${filtered.length} postingan ditampilkan`;
            updateStats();

            if (filtered.length === 0) {
                container.innerHTML = `
                    <div class="bg-white p-8 rounded-2xl text-center text-sm text-gray-500 shadow-sm">
                        Belum ada postingan yang sesuai dengan filter atau kata kunci saat ini.
                    </div>`;
                return;
            }

            container.innerHTML = filtered.map(post => `
                <article class="bg-white p-6 rounded-2xl shadow-sm border-t-4 border-[#839958] space-y-4">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <h4 class="font-bold text-[#0A3323] text-base">${aman(post.title)}</h4>
                            <p class="text-xs text-gray-500 mt-0.5">
                                Oleh <span class="font-medium text-[#0A3323]">${aman(post.author)}</span> • Kategori: ${aman(post.category)} • ${post.time}
                            </p>
                        </div>
                        <span class="text-xs bg-[#F7F4D5] text-[#0A3323] px-3 py-1 rounded-full font-medium shrink-0">
                            ${post.visibility}
                        </span>
                    </div>

                    <p class="text-sm text-gray-700 leading-relaxed">${aman(post.content)}</p>

                    <div class="flex flex-wrap items-center justify-between pt-3 border-t border-gray-100 text-sm gap-2">
                        <div class="flex items-center gap-4">
                            <button type="button" onclick="toggleLike(${post.id})"
                                class="${post.liked ? 'text-red-600' : 'text-[#839958] hover:text-[#0A3323]'} font-semibold transition">
                                ${post.liked ? '♥' : '♡'} Like (${post.likes})
                            </button>
                            <button type="button" onclick="toggleComments(${post.id})"
                                class="text-[#0A3323] hover:text-[#839958] font-semibold transition">
                                💬 Komentar (${post.comments.length})
                            </button>
                        </div>

                        <div class="flex items-center gap-3 text-xs">
                            ${post.isMine ? `
                                <button type="button" onclick="deletePost(${post.id})" class="text-gray-600 hover:text-red-600">
                                    Hapus
                                </button>
                            ` : ''}
                            <button type="button" onclick="location.href='{{ route('pengguna.konten') }}'" class="text-[#D3968C] hover:underline font-semibold">
                                Laporkan Konten
                            </button>
                        </div>
                    </div>

                    ${post.showComments ? `
                        <div class="bg-[#F7F4D5]/60 rounded-xl p-4 space-y-3">
                            <div class="space-y-1.5 text-xs text-gray-700">
                                ${post.comments.length > 0
                                    ? post.comments.map(c => `<p class="bg-white px-3 py-2 rounded-lg">${aman(c)}</p>`).join('')
                                    : `<p class="text-gray-500">Belum ada komentar. Jadilah yang pertama memberi dukungan.</p>`
                                }
                            </div>
                            <form onsubmit="addComment(event, ${post.id})" class="flex gap-2">
                                <input type="text" id="comment-input-${post.id}" required placeholder="Tulis komentar dukungan..."
                                    class="flex-1 px-3 py-1.5 text-xs rounded-lg border border-gray-200 bg-white focus:outline-none focus:border-[#839958]">
                                <button type="submit" class="px-3 py-1.5 rounded-lg bg-[#839958] text-white text-xs font-semibold hover:bg-[#0A3323] transition">
                                    Kirim
                                </button>
                            </form>
                        </div>
                    ` : ''}
                </article>
            `).join('');
        }

        renderPosts();
    </script>