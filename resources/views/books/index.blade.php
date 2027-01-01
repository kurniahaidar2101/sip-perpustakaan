<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Koleksi Buku - SIP PERPUS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        #sidebar { transition: width 0.25s ease; }
        #sidebar.is-collapsed { width: 5rem; }
        #sidebar.is-collapsed .sidebar-text { display: none; }
        #sidebar.is-collapsed .sidebar-top { justify-content: center; padding-left: 0.75rem; padding-right: 0.75rem; }
        #sidebar.is-collapsed .sidebar-brand { display: none; }
        #sidebar.is-collapsed .sidebar-link { justify-content: center; padding-left: 0; padding-right: 0; }
        #sidebar.is-collapsed .sidebar-user { display: none; }
        #sidebar.is-collapsed .toggle-icon { transform: rotate(180deg); }
    </style>
</head>
<body class="bg-[#faf8f4] text-slate-800 antialiased">

    @php
        $currentRole = strtolower((string) ($role ?? session('user_role', 'mahasiswa')));
        $totalKoleksi = method_exists($books, 'total') ? $books->total() : count($books);
        $currentItems = collect(method_exists($books, 'items') ? $books->items() : $books);
        $totalStokHalaman = $currentItems->sum('stok');
        $jumlahPenerbit = isset($penerbits) ? count($penerbits) : $currentItems->pluck('penerbit')->unique()->count();
        $jumlahDitampilkan = $currentItems->count();
        $fallbackCovers = [
            'https://images.unsplash.com/photo-1517694712202-14dd9538aa97?auto=format&fit=crop&w=800&q=80',
            'https://images.unsplash.com/photo-1507842217343-583bb7270b66?auto=format&fit=crop&w=800&q=80',
            'https://images.unsplash.com/photo-1555066931-4365d14bab8c?auto=format&fit=crop&w=800&q=80',
            'https://images.unsplash.com/photo-1526374965328-7f61d4dc18c5?auto=format&fit=crop&w=800&q=80',
            'https://images.unsplash.com/photo-1461749280684-dccba630e2f6?auto=format&fit=crop&w=800&q=80',
        ];
    @endphp

    <div class="flex min-h-screen">
        <!-- Sidebar -->
        <aside id="sidebar" class="w-64 bg-[#0f172a] text-slate-300 flex flex-col justify-between shadow-2xl shrink-0 select-none">
            <div>
                <div class="sidebar-top p-5 flex items-center justify-between gap-2 border-b border-slate-800">
                    <div class="flex items-center gap-3 min-w-0">
                        <div class="w-10 h-10 rounded-xl bg-teal-500/20 border border-teal-400/30 flex items-center justify-center text-teal-400 font-extrabold shrink-0">
                            SP
                        </div>
                        <div class="sidebar-brand min-w-0">
                            <h2 class="text-white font-extrabold text-base tracking-wide truncate">SIP PERPUS</h2>
                            <p class="text-[10px] text-teal-400 font-bold uppercase tracking-wider truncate">
                                ROLE: {{ strtoupper($currentRole) }}
                            </p>
                        </div>
                    </div>

                    <button
                        type="button"
                        onclick="toggleSidebar()"
                        title="Perkecil / Perbesar Sidebar"
                        class="w-8 h-8 rounded-lg bg-slate-800 hover:bg-slate-700 text-slate-300 hover:text-white flex items-center justify-center transition cursor-pointer shrink-0"
                    >
                        <i class="fa-solid fa-chevron-left text-xs toggle-icon transition-transform duration-200"></i>
                    </button>
                </div>

                <nav class="p-3 space-y-1.5 mt-2">
                    <a href="{{ route('dashboard') }}" title="Dashboard" class="sidebar-link flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-medium text-slate-400 hover:bg-slate-800/70 hover:text-white transition">
                        <i class="fa-solid fa-chart-pie w-5 text-center shrink-0"></i>
                        <span class="sidebar-text truncate">Dashboard</span>
                    </a>
                    <a href="{{ route('books.index') }}" title="Data Buku" class="sidebar-link flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-semibold bg-teal-600 text-white shadow-sm">
                        <i class="fa-solid fa-book w-5 text-center shrink-0"></i>
                        <span class="sidebar-text truncate">Data Buku</span>
                    </a>
                    @if(in_array($currentRole, ['admin', 'superadmin', 'staf']))
                    <a href="{{ route('members.index') }}" title="Data Anggota" class="sidebar-link flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-medium text-slate-400 hover:bg-slate-800/70 hover:text-white transition">
                        <i class="fa-solid fa-users w-5 text-center text-sky-400 shrink-0"></i>
                        <span class="sidebar-text truncate">Data Anggota</span>
                    </a>
                    @endif
                    <a href="{{ route('loans.index') }}" title="Peminjaman" class="sidebar-link flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-medium text-slate-400 hover:bg-slate-800/70 hover:text-white transition">
                        <i class="fa-solid fa-hand-holding-heart w-5 text-center text-amber-400 shrink-0"></i>
                        <span class="sidebar-text truncate">Peminjaman</span>
                    </a>
                    <div class="pt-3 border-t border-slate-800/80">
                        <a href="{{ url('/') }}" title="Lihat Portal Publik" class="sidebar-link flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-medium text-slate-400 hover:bg-slate-800/70 hover:text-teal-400 transition">
                            <i class="fa-solid fa-globe w-5 text-center shrink-0"></i>
                            <span class="sidebar-text truncate">Lihat Portal Publik</span>
                        </a>
                    </div>
                </nav>
            </div>

            <div class="sidebar-user p-4 m-3 rounded-2xl bg-slate-800/60 border border-slate-700/60">
                <p class="text-[11px] text-slate-400">Login sebagai:</p>
                <p class="text-xs font-bold text-white truncate">{{ session('user_name', strtoupper($currentRole)) }}</p>
            </div>
        </aside>

        <!-- Konten Utama -->
        <div class="flex-1 flex flex-col min-w-0">
            <header class="bg-white border-b border-stone-200/80 px-6 sm:px-8 py-4 flex flex-wrap items-center justify-between gap-4 sticky top-0 z-10">
                <div class="flex items-center gap-3">
                    <button
                        type="button"
                        onclick="toggleSidebar()"
                        title="Perkecil / Perbesar Sidebar"
                        class="w-9 h-9 rounded-xl border border-stone-200 bg-white hover:bg-stone-100 text-slate-700 flex items-center justify-center transition cursor-pointer shrink-0"
                    >
                        <i class="fa-solid fa-bars text-sm"></i>
                    </button>
                    <h1 class="text-xl font-extrabold text-slate-900">Koleksi Buku</h1>
                </div>

                <div class="flex items-center gap-3 flex-1 sm:flex-initial justify-end">
                    <form action="{{ route('books.index') }}" method="GET" class="relative w-full sm:w-64">
                        @if(request('penerbit'))
                            <input type="hidden" name="penerbit" value="{{ request('penerbit') }}">
                        @endif
                        <input
                            type="text"
                            name="search"
                            value="{{ request('search') }}"
                            placeholder="Search judul / penulis / kode..."
                            class="w-full pl-3.5 pr-9 py-2 rounded-xl bg-stone-50 border border-stone-200 text-xs text-slate-800 placeholder:text-slate-400 focus:bg-white focus:outline-none focus:border-teal-600 transition"
                        >
                        <button type="submit" aria-label="Cari Buku" class="absolute right-2.5 top-1/2 -translate-y-1/2 text-slate-400 hover:text-teal-700 cursor-pointer">
                            <i class="fa-solid fa-magnifying-glass text-xs"></i>
                        </button>
                    </form>

                    <a href="{{ route('logout') }}" class="inline-flex items-center gap-2 bg-rose-500 hover:bg-rose-600 text-white font-semibold px-4 py-2 rounded-xl text-xs sm:text-sm transition shrink-0">
                        <span>Logout</span>
                    </a>
                </div>
            </header>

            <main class="p-6 sm:p-8 space-y-6 max-w-7xl w-full mx-auto">
                <!-- 4 Kartu Statistik -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    <div class="bg-white rounded-2xl border border-stone-200/80 p-4 shadow-2xs">
                        <div class="flex items-center gap-2 text-xs font-medium text-slate-500 mb-1.5">
                            <span class="text-teal-700 font-bold">■</span>
                            <span>Total Koleksi</span>
                        </div>
                        <div class="text-2xl font-extrabold text-slate-900">
                            {{ $totalKoleksi }} <span class="text-xs font-medium text-slate-500">Buku</span>
                        </div>
                    </div>

                    <div class="bg-white rounded-2xl border border-stone-200/80 p-4 shadow-2xs">
                        <div class="flex items-center gap-2 text-xs font-medium text-slate-500 mb-1.5">
                            <span class="text-amber-500 font-bold">■</span>
                            <span>Total Stok Halaman</span>
                        </div>
                        <div class="text-2xl font-extrabold text-amber-600">
                            {{ $totalStokHalaman }} <span class="text-xs font-medium text-slate-500">Eksemplar</span>
                        </div>
                    </div>

                    <div class="bg-white rounded-2xl border border-stone-200/80 p-4 shadow-2xs">
                        <div class="flex items-center gap-2 text-xs font-medium text-slate-500 mb-1.5">
                            <span class="text-emerald-600 font-bold">■</span>
                            <span>Penerbit</span>
                        </div>
                        <div class="text-2xl font-extrabold text-emerald-700">
                            {{ $jumlahPenerbit }} <span class="text-xs font-medium text-slate-500">Jenis</span>
                        </div>
                    </div>

                    <div class="bg-white rounded-2xl border border-stone-200/80 p-4 shadow-2xs">
                        <div class="flex items-center gap-2 text-xs font-medium text-slate-500 mb-1.5">
                            <span class="text-slate-600 font-bold">■</span>
                            <span>Penulis Ditampilkan</span>
                        </div>
                        <div class="text-2xl font-extrabold text-slate-900">
                            {{ $jumlahDitampilkan }} <span class="text-xs font-medium text-slate-500">Orang</span>
                        </div>
                    </div>
                </div>

                <!-- Tabel Koleksi Buku -->
                <div class="bg-white rounded-2xl border border-stone-200/80 shadow-2xs overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-stone-50/90 border-b border-stone-200/80 text-slate-600 text-xs font-semibold">
                                    <th class="py-3.5 px-4 w-14 text-center">No</th>
                                    <th class="py-3.5 px-4 w-24 text-center">Sampul</th>
                                    <th class="py-3.5 px-4">Judul, Kode &amp; Detail</th>
                                    <th class="py-3.5 px-4">Penulis Buku</th>
                                    <th class="py-3.5 px-4">Penerbit</th>
                                    <th class="py-3.5 px-4 text-center">Tahun</th>
                                    <th class="py-3.5 px-4 text-center">Stok</th>
                                    <th class="py-3.5 px-4 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-stone-100 text-sm">
                                @forelse($books as $index => $book)
                                @php
                                    $noUrut = method_exists($books, 'firstItem') ? $books->firstItem() + $index : $index + 1;
                                    $stok = (int) ($book->stok ?? 0);
                                    $coverUrl = $book->gambar ?? $fallbackCovers[$index % count($fallbackCovers)];
                                @endphp
                                <tr class="hover:bg-stone-50/80 transition duration-150">
                                    <td class="py-4 px-4 text-center text-slate-500 font-medium">
                                        {{ $noUrut }}
                                    </td>
                                    <td class="py-4 px-4 text-center">
                                        <div class="w-12 h-16 mx-auto rounded-lg overflow-hidden bg-teal-700 text-white flex flex-col items-center justify-center shadow-xs shrink-0 relative">
                                            <img
                                                src="{{ $coverUrl }}"
                                                alt="{{ $book->judul }}"
                                                onerror="this.style.display='none'"
                                                class="w-full h-full object-cover"
                                            >
                                            <span class="text-[9px] font-bold tracking-tight px-1 py-0.5 bg-slate-900/75 rounded mt-auto mb-1 relative z-10">
                                                {{ $book->kode_buku ?? 'BK' }}
                                            </span>
                                        </div>
                                    </td>
                                    <td class="py-4 px-4 max-w-md">
                                        <p class="font-bold text-slate-900 leading-snug">{{ $book->judul }}</p>
                                        <p class="text-[11px] text-slate-500 mt-0.5">
                                            ({{ $book->kode_buku }}) • {{ $book->kategori }} • {{ $book->halaman ?? '-' }} Hal • {{ $book->rak ?? 'Rak A-1' }}
                                        </p>
                                        <p class="text-xs text-slate-500 mt-1 line-clamp-2 leading-relaxed">
                                            {{ $book->deskripsi }}
                                        </p>
                                    </td>
                                    <td class="py-4 px-4 text-slate-700 font-medium">
                                        {{ $book->pengarang }}
                                    </td>
                                    <td class="py-4 px-4 text-slate-600">
                                        {{ $book->penerbit }}
                                    </td>
                                    <td class="py-4 px-4 text-center text-slate-600 whitespace-nowrap">
                                        {{ $book->tahun_terbit }}
                                    </td>
                                    <td class="py-4 px-4 text-center font-bold whitespace-nowrap {{ $stok > 0 ? 'text-slate-800' : 'text-rose-600' }}">
                                        {{ $stok }}
                                    </td>
                                    <td class="py-4 px-4 text-center whitespace-nowrap">
                                        <button
                                            type="button"
                                            onclick='openBookDetail(@json($book))'
                                            class="px-3 py-1.5 rounded-lg bg-teal-50 hover:bg-teal-100 text-teal-700 text-xs font-semibold transition cursor-pointer"
                                        >
                                            Detail
                                        </button>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="8" class="text-center py-10 text-slate-400">
                                        Data buku tidak ditemukan.
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    @if(method_exists($books, 'hasPages'))
                    <div class="px-6 py-4 bg-white border-t border-stone-100 flex flex-col sm:flex-row items-center justify-between gap-4">
                        <p class="text-xs text-slate-500">
                            Menampilkan {{ $books->firstItem() ?? 0 }}-{{ $books->lastItem() ?? 0 }} dari {{ $books->total() }} koleksi buku
                        </p>
                        @if($books->hasPages())
                        <div>
                            {{ $books->withQueryString()->links() }}
                        </div>
                        @endif
                    </div>
                    @endif
                </div>
            </main>
        </div>
    </div>

    <!-- Modal Detail Buku -->
    <div id="bookModal" class="fixed inset-0 bg-slate-900/50 hidden flex items-center justify-center z-50 p-4">
        <div class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-xl border border-stone-200 space-y-4">
            <div class="flex items-start justify-between gap-3 border-b border-stone-100 pb-3">
                <div>
                    <span id="detailBadge" class="text-[11px] font-bold uppercase tracking-wider text-teal-700"></span>
                    <h3 id="detailTitle" class="text-lg font-extrabold text-slate-900 mt-0.5"></h3>
                </div>
                <button type="button" onclick="closeBookDetail()" aria-label="Tutup" class="text-slate-400 hover:text-slate-700 p-1 cursor-pointer">
                    <i class="fa-solid fa-xmark text-lg"></i>
                </button>
            </div>

            <div class="flex items-center gap-4 bg-stone-50 p-3.5 rounded-xl border border-stone-200/70">
                <img id="detailImg" src="" alt="" onerror="this.style.display='none'" class="w-16 h-20 rounded-lg object-cover shrink-0 bg-teal-700">
                <div class="grid grid-cols-2 gap-2.5 text-xs flex-1">
                    <div><span class="text-slate-400 block">Penulis</span><strong id="detailAuthor" class="text-slate-800"></strong></div>
                    <div><span class="text-slate-400 block">Penerbit &amp; Tahun</span><strong id="detailPublisher" class="text-slate-800"></strong></div>
                    <div><span class="text-slate-400 block">Lokasi Rak &amp; Stok</span><strong id="detailRackStock" class="text-slate-800"></strong></div>
                    <div><span class="text-slate-400 block">ISBN &amp; Halaman</span><strong id="detailIsbnPages" class="text-slate-800"></strong></div>
                </div>
            </div>

            <p id="detailDesc" class="text-sm text-slate-600 leading-relaxed"></p>

            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="closeBookDetail()" class="px-4 py-2 rounded-xl text-xs font-semibold text-slate-600 hover:bg-stone-100 cursor-pointer">
                    Tutup
                </button>
                <a href="{{ route('loans.index') }}" class="px-4 py-2 rounded-xl text-xs font-bold bg-teal-700 hover:bg-teal-800 text-white">
                    Ke Sirkulasi Peminjaman
                </a>
            </div>
        </div>
    </div>

    <script>
        const SIDEBAR_STORAGE_KEY = 'sip_perpus_sidebar_collapsed';

        function applySidebarState(collapsed) {
            const sidebar = document.getElementById('sidebar');
            if (!sidebar) return;
            sidebar.classList.toggle('is-collapsed', collapsed);
        }

        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            if (!sidebar) return;
            const nextState = !sidebar.classList.contains('is-collapsed');
            applySidebarState(nextState);
            try {
                localStorage.setItem(SIDEBAR_STORAGE_KEY, nextState ? '1' : '0');
            } catch (e) {}
        }

        document.addEventListener('DOMContentLoaded', function () {
            try {
                const saved = localStorage.getItem(SIDEBAR_STORAGE_KEY);
                if (saved === '1') {
                    applySidebarState(true);
                }
            } catch (e) {}
        });

        function openBookDetail(book) {
            if (!book) return;
            const imgEl = document.getElementById('detailImg');
            if (imgEl) {
                imgEl.style.display = '';
                imgEl.src = book.gambar || '';
                imgEl.alt = book.judul || '';
            }
            document.getElementById('detailBadge').textContent = (book.kode_buku || '') + ' • ' + (book.kategori || '');
            document.getElementById('detailTitle').textContent = book.judul || '';
            document.getElementById('detailAuthor').textContent = book.pengarang || '-';
            document.getElementById('detailPublisher').textContent = (book.penerbit || '-') + ' (' + (book.tahun_terbit || '-') + ')';
            document.getElementById('detailRackStock').textContent = (book.rak || 'Rak A-1') + ' • Stok: ' + (book.stok ?? 0);
            document.getElementById('detailIsbnPages').textContent = (book.isbn || '-') + ' • ' + (book.halaman || '-') + ' Hal';
            document.getElementById('detailDesc').textContent = book.deskripsi || '';
            document.getElementById('bookModal').classList.remove('hidden');
        }

        function closeBookDetail() {
            document.getElementById('bookModal').classList.add('hidden');
        }
    </script>
</body>
</html>