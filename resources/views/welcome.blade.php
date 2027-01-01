<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIP PERPUS - Portal Perpustakaan Digital</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-[#fafaf9] text-slate-800 antialiased">

    @php
        $bookList = collect($books ?? []);
        $totalBooks = $bookList->count();
        $featuredBooks = $bookList->take(4);
        $categories = $bookList->pluck('kategori')->filter()->unique()->values();
    @endphp

    <!-- Navbar Minimalis -->
    <header class="bg-white/95 backdrop-blur border-b border-stone-200/80 sticky top-0 z-30">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 py-4 flex items-center justify-between gap-4">
            <a href="{{ url('/') }}" class="flex items-center gap-2.5 shrink-0">
                <div class="w-9 h-9 rounded-xl bg-emerald-800 text-white flex items-center justify-center">
                    <i class="fa-solid fa-book-open-reader text-sm"></i>
                </div>
                <span class="text-lg font-extrabold tracking-tight text-slate-900">
                    SIP <span class="text-emerald-800">PERPUS</span>
                </span>
            </a>

            <nav class="hidden md:flex items-center gap-7 text-sm font-medium text-slate-600">
                <a href="#beranda" class="hover:text-emerald-800 transition">Beranda</a>
                <a href="#koleksi-pilihan" class="hover:text-emerald-800 transition">Pilihan</a>
                <a href="#katalog-lengkap" class="hover:text-emerald-800 transition">Katalog</a>
                <a href="{{ route('loans.index') }}" class="hover:text-emerald-800 transition">Sirkulasi</a>
            </nav>

            <div class="flex items-center gap-2.5 shrink-0">
                @if(session('user_logged_in'))
                    <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-emerald-800 hover:bg-emerald-900 text-white text-xs font-semibold transition">
                        <i class="fa-solid fa-gauge-high"></i>
                        <span>Dashboard</span>
                    </a>
                @else
                    <a href="{{ route('login') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-emerald-800 hover:bg-emerald-900 text-white text-xs font-semibold transition">
                        <i class="fa-regular fa-user"></i>
                        <span>Masuk</span>
                    </a>
                @endif
            </div>
        </div>
    </header>

    <!-- Hero & Pencarian Utama -->
    <section id="beranda" class="max-w-4xl mx-auto px-4 sm:px-6 pt-14 pb-12 text-center">
        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-emerald-900/10 text-emerald-900 mb-4">
            <i class="fa-solid fa-sparkles text-[11px]"></i>
            <span>{{ $totalBooks }} Judul Koleksi Tersedia</span>
        </span>

        <h1 class="text-3xl sm:text-5xl font-extrabold tracking-tight text-slate-900 leading-tight">
            Katalog buku yang tenang &amp; mudah dicari
        </h1>
        <p class="mt-3.5 text-sm sm:text-base text-slate-500 max-w-xl mx-auto leading-relaxed">
            Temukan referensi studi, cek ketersediaan rak, dan ajukan peminjaman dengan alur yang ringkas.
        </p>

        <!-- Search Bar Tunggal -->
        <div class="mt-8 max-w-xl mx-auto">
            <div class="relative flex items-center bg-white border border-stone-300/90 rounded-full p-1.5 shadow-sm focus-within:border-emerald-700 transition">
                <input
                    type="text"
                    id="catalogSearch"
                    oninput="filterCatalog()"
                    placeholder="Cari judul, penulis, kategori, atau kode rak..."
                    class="w-full pl-4 pr-4 py-2 bg-transparent text-sm text-slate-800 placeholder:text-slate-400 focus:outline-none"
                >
                <button
                    type="button"
                    onclick="filterCatalog()"
                    aria-label="Cari Buku"
                    class="px-4 py-2 rounded-full bg-emerald-800 hover:bg-emerald-900 text-white text-xs font-semibold inline-flex items-center gap-1.5 shrink-0 transition cursor-pointer"
                >
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <span>Cari</span>
                </button>
            </div>
        </div>

        <!-- Topik Cepat -->
        <div class="mt-5 flex flex-wrap items-center justify-center gap-2 text-xs">
            <button type="button" onclick="resetCatalogFilter()" class="px-3.5 py-1.5 rounded-full bg-emerald-900/10 text-emerald-900 font-semibold hover:bg-emerald-900/15 transition cursor-pointer">
                Semua
            </button>
            <button type="button" onclick="quickTopicSearch('laravel')" class="px-3.5 py-1.5 rounded-full bg-white border border-stone-200 text-slate-600 hover:border-emerald-700 hover:text-emerald-800 transition cursor-pointer">
                Web &amp; Backend
            </button>
            <button type="button" onclick="quickTopicSearch('python')" class="px-3.5 py-1.5 rounded-full bg-white border border-stone-200 text-slate-600 hover:border-emerald-700 hover:text-emerald-800 transition cursor-pointer">
                AI &amp; Data
            </button>
            <button type="button" onclick="quickTopicSearch('jaringan')" class="px-3.5 py-1.5 rounded-full bg-white border border-stone-200 text-slate-600 hover:border-emerald-700 hover:text-emerald-800 transition cursor-pointer">
                Jaringan
            </button>
            <button type="button" onclick="quickTopicSearch('desain')" class="px-3.5 py-1.5 rounded-full bg-white border border-stone-200 text-slate-600 hover:border-emerald-700 hover:text-emerald-800 transition cursor-pointer">
                UI/UX &amp; RPL
            </button>
        </div>
    </section>

    <!-- Koleksi Pilihan -->
    @if($featuredBooks->isNotEmpty())
    <section id="koleksi-pilihan" class="max-w-6xl mx-auto px-4 sm:px-6 py-8 border-t border-stone-200/70">
        <div class="flex items-end justify-between gap-4 mb-6">
            <div>
                <h2 class="text-xl font-bold text-slate-900">Koleksi Pilihan</h2>
                <p class="text-xs sm:text-sm text-slate-500">Rujukan terpilih untuk kebutuhan studi sehari-hari</p>
            </div>
            <a href="#katalog-lengkap" class="text-xs font-semibold text-emerald-800 hover:underline">
                Lihat semua
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            @foreach($featuredBooks as $book)
            @php $adaStok = ($book->stok ?? 0) > 0; @endphp
            <div class="bg-white border border-stone-200/80 rounded-2xl p-4 flex flex-col justify-between hover:border-emerald-700/40 transition">
                <div>
                    <div class="relative h-44 rounded-xl overflow-hidden bg-stone-100 mb-3.5">
                        <img
                            src="{{ $book->gambar ?? 'https://images.unsplash.com/photo-1517694712202-14dd9538aa97?auto=format&fit=crop&w=800&q=80' }}"
                            alt="{{ $book->judul }}"
                            onerror="this.style.display='none'"
                            class="w-full h-full object-cover"
                        >
                        <span class="absolute top-2.5 left-2.5 px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-white/90 text-slate-700">
                            {{ $book->rak ?? 'Rak A-1' }}
                        </span>
                        <span class="absolute top-2.5 right-2.5 px-2.5 py-0.5 rounded-full text-[11px] font-semibold {{ $adaStok ? 'bg-emerald-800 text-white' : 'bg-stone-700 text-stone-200' }}">
                            {{ $adaStok ? 'Stok ' . $book->stok : 'Habis' }}
                        </span>
                    </div>

                    <p class="text-[11px] font-semibold text-emerald-800 mb-1 truncate">{{ $book->kategori }}</p>
                    <h3 class="text-sm font-bold text-slate-900 line-clamp-1">{{ $book->judul }}</h3>
                    <p class="text-xs text-slate-500 mt-0.5 truncate">{{ $book->pengarang }}</p>
                </div>

                <div class="mt-4 pt-3 border-t border-stone-100 flex items-center justify-between gap-2">
                    <button
                        type="button"
                        onclick='openBookModal(@json($book))'
                        class="text-xs font-semibold text-slate-600 hover:text-emerald-800 cursor-pointer"
                    >
                        Detail
                    </button>
                    <a
                        href="{{ route('loans.index') }}"
                        class="px-3 py-1.5 rounded-full text-xs font-semibold {{ $adaStok ? 'bg-emerald-800 hover:bg-emerald-900 text-white' : 'bg-stone-100 text-stone-400 pointer-events-none' }} transition"
                    >
                        {{ $adaStok ? 'Pinjam' : 'Kosong' }}
                    </a>
                </div>
            </div>
            @endforeach
        </div>
    </section>
    @endif

    <!-- Katalog Lengkap -->
    <section id="katalog-lengkap" class="max-w-6xl mx-auto px-4 sm:px-6 py-10 border-t border-stone-200/70">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-6">
            <div>
                <h2 class="text-xl font-bold text-slate-900">Semua Koleksi</h2>
                <p class="text-xs sm:text-sm text-slate-500">Filter berdasarkan kategori atau ketik kata kunci di atas</p>
            </div>

            <div class="flex items-center gap-2.5">
                <select
                    id="categorySelect"
                    onchange="setCategoryFilter(this.value)"
                    class="px-3.5 py-2 rounded-full bg-white border border-stone-200 text-xs font-medium text-slate-700 focus:outline-none focus:border-emerald-700"
                >
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat }}">{{ $cat }}</option>
                    @endforeach
                </select>
                <span id="visibleBookCount" class="px-3 py-2 rounded-full bg-white border border-stone-200 text-xs font-semibold text-slate-700">
                    {{ $totalBooks }} Judul
                </span>
            </div>
        </div>

        <div id="booksGrid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
            @foreach($bookList as $book)
            @php $adaStok = ($book->stok ?? 0) > 0; @endphp
            <article
                class="book-card bg-white border border-stone-200/80 rounded-2xl p-4 flex flex-col justify-between hover:border-emerald-700/40 transition"
                data-title="{{ strtolower($book->judul) }}"
                data-author="{{ strtolower($book->pengarang) }}"
                data-category="{{ strtolower($book->kategori) }}"
                data-rack="{{ strtolower($book->rak ?? '') }}"
            >
                <div>
                    <div class="relative h-44 rounded-xl overflow-hidden bg-stone-100 mb-3.5">
                        <img
                            src="{{ $book->gambar ?? 'https://images.unsplash.com/photo-1517694712202-14dd9538aa97?auto=format&fit=crop&w=800&q=80' }}"
                            alt="{{ $book->judul }}"
                            onerror="this.style.display='none'"
                            class="w-full h-full object-cover"
                        >
                        <span class="absolute top-2.5 left-2.5 px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-white/90 text-slate-700">
                            {{ $book->rak ?? 'Rak A-1' }}
                        </span>
                        <span class="absolute top-2.5 right-2.5 px-2.5 py-0.5 rounded-full text-[11px] font-semibold {{ $adaStok ? 'bg-emerald-800 text-white' : 'bg-stone-700 text-stone-200' }}">
                            {{ $adaStok ? 'Tersedia (' . $book->stok . ')' : 'Habis' }}
                        </span>
                    </div>

                    <p class="text-[11px] font-semibold text-emerald-800 mb-1">{{ $book->kategori }}</p>
                    <h3 class="text-base font-bold text-slate-900 leading-snug">{{ $book->judul }}</h3>
                    <p class="text-xs text-slate-500 mt-1">{{ $book->pengarang }} • {{ $book->penerbit }} ({{ $book->tahun_terbit }})</p>
                    <p class="text-xs text-slate-600 mt-2.5 line-clamp-2 leading-relaxed">{{ $book->deskripsi }}</p>
                </div>

                <div class="mt-4 pt-3 border-t border-stone-100 flex items-center justify-between gap-2">
                    <button
                        type="button"
                        onclick='openBookModal(@json($book))'
                        class="px-3 py-1.5 rounded-full border border-stone-200 text-slate-700 hover:border-emerald-700 hover:text-emerald-800 text-xs font-semibold transition cursor-pointer"
                    >
                        Detail
                    </button>
                    <a
                        href="{{ route('loans.index') }}"
                        class="px-3.5 py-1.5 rounded-full text-xs font-semibold {{ $adaStok ? 'bg-emerald-800 hover:bg-emerald-900 text-white' : 'bg-stone-100 text-stone-400 pointer-events-none' }} transition"
                    >
                        {{ $adaStok ? 'Pinjam Buku' : 'Stok Habis' }}
                    </a>
                </div>
            </article>
            @endforeach
        </div>

        <div id="emptyCatalogState" class="hidden text-center py-12 bg-white rounded-2xl border border-stone-200 mt-4">
            <p class="text-sm font-bold text-slate-800">Koleksi buku tidak ditemukan</p>
            <p class="text-xs text-slate-500 mt-1">Coba kata kunci lain atau tampilkan semua koleksi.</p>
            <button type="button" onclick="resetCatalogFilter()" class="mt-4 px-4 py-2 rounded-full bg-emerald-800 text-white text-xs font-semibold cursor-pointer">
                Reset Filter
            </button>
        </div>
    </section>

    <!-- Footer Sederhana -->
    <footer class="bg-white border-t border-stone-200/80 py-8 mt-6">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-slate-500">
            <div class="flex items-center gap-2 font-semibold text-slate-700">
                <span class="text-emerald-800 font-extrabold">SIP PERPUS</span>
                <span>• Layanan Senin–Sabtu (Katalog 24/7)</span>
            </div>
            <div>&copy; {{ date('Y') }} SIP PERPUS</div>
        </div>
    </footer>

    <!-- Modal Detail Buku -->
    <div id="bookDetailModal" class="fixed inset-0 bg-slate-900/50 hidden flex items-center justify-center z-50 p-4">
        <div class="bg-white rounded-2xl max-w-lg w-full overflow-hidden shadow-xl border border-stone-200">
            <div class="relative h-52 bg-stone-100">
                <img id="modalBookImg" src="" alt="" onerror="this.style.display='none'" class="w-full h-full object-cover">
                <button type="button" onclick="closeBookModal()" aria-label="Tutup Modal" class="w-8 h-8 rounded-full bg-white/95 hover:bg-white text-slate-800 flex items-center justify-center absolute top-3 right-3 shadow-sm cursor-pointer">
                    <i class="fa-solid fa-xmark text-xs"></i>
                </button>
            </div>
            <div class="p-6 space-y-3">
                <div class="flex items-center justify-between gap-2 text-xs">
                    <span id="modalBookCategory" class="font-semibold text-emerald-800"></span>
                    <span id="modalBookRack" class="px-2.5 py-0.5 rounded-full bg-stone-100 text-slate-700 font-medium"></span>
                </div>
                <h3 id="modalBookTitle" class="text-lg font-bold text-slate-900"></h3>
                <p id="modalBookMeta" class="text-xs text-slate-500"></p>
                <p id="modalBookDesc" class="text-sm text-slate-600 leading-relaxed pt-1"></p>
                <div class="pt-4 flex items-center justify-end gap-2 border-t border-stone-100">
                    <button type="button" onclick="closeBookModal()" class="px-4 py-2 rounded-full text-xs font-semibold text-slate-600 hover:bg-stone-100 cursor-pointer">
                        Tutup
                    </button>
                    <a href="{{ route('loans.index') }}" class="px-4 py-2 rounded-full text-xs font-semibold bg-emerald-800 hover:bg-emerald-900 text-white">
                        Ke Peminjaman
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script>
        let activeCategory = '';

        function setCategoryFilter(category) {
            activeCategory = (category || '').toLowerCase();
            const select = document.getElementById('categorySelect');
            if (select) {
                const matchedOption = Array.from(select.options).find(opt => opt.value.toLowerCase() === activeCategory);
                select.value = matchedOption ? matchedOption.value : '';
            }
            filterCatalog();
        }

        function filterCatalog() {
            const q = (document.getElementById('catalogSearch')?.value || '').trim().toLowerCase();
            const cards = document.querySelectorAll('#booksGrid .book-card');
            let shown = 0;

            cards.forEach(card => {
                const title = card.dataset.title || '';
                const author = card.dataset.author || '';
                const category = card.dataset.category || '';
                const rack = card.dataset.rack || '';

                const matchQuery = !q || title.includes(q) || author.includes(q) || category.includes(q) || rack.includes(q);
                const matchCat = !activeCategory || category === activeCategory;

                if (matchQuery && matchCat) {
                    card.classList.remove('hidden');
                    shown++;
                } else {
                    card.classList.add('hidden');
                }
            });

            const countBadge = document.getElementById('visibleBookCount');
            if (countBadge) countBadge.textContent = shown + ' Judul';

            const emptyState = document.getElementById('emptyCatalogState');
            if (emptyState) emptyState.classList.toggle('hidden', shown > 0);
        }

        function resetCatalogFilter() {
            activeCategory = '';
            const searchInput = document.getElementById('catalogSearch');
            const select = document.getElementById('categorySelect');
            if (searchInput) searchInput.value = '';
            if (select) select.value = '';
            filterCatalog();
        }

        function quickTopicSearch(keyword) {
            const searchInput = document.getElementById('catalogSearch');
            if (searchInput) searchInput.value = keyword;
            filterCatalog();
            document.getElementById('katalog-lengkap')?.scrollIntoView({ behavior: 'smooth' });
        }

        function openBookModal(book) {
            if (!book) return;
            document.getElementById('modalBookImg').src = book.gambar || '';
            document.getElementById('modalBookCategory').textContent = book.kategori || 'Koleksi';
            document.getElementById('modalBookRack').textContent = (book.rak || 'Rak A-1') + ' • Stok: ' + (book.stok ?? 0);
            document.getElementById('modalBookTitle').textContent = book.judul || '';
            document.getElementById('modalBookMeta').textContent =
                (book.pengarang || '-') + ' • ' + (book.penerbit || '-') + ' (' + (book.tahun_terbit || '-') + ') • ' + (book.halaman || '-') + ' Hal';
            document.getElementById('modalBookDesc').textContent = book.deskripsi || '';
            document.getElementById('bookDetailModal').classList.remove('hidden');
        }

        function closeBookModal() {
            document.getElementById('bookDetailModal').classList.add('hidden');
        }
    </script>
</body>
</html>