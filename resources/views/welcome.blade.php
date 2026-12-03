<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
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
<body class="bg-slate-50 text-slate-800 antialiased">

<!-- Navbar Publik -->
<nav class="bg-white/90 backdrop-blur-md border-b border-slate-200/80 sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">
        <a href="{{ url('/') }}" class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-emerald-600 to-teal-500 flex items-center justify-center text-white shadow-lg shadow-emerald-600/20">
                <i class="fa-solid fa-book-open-reader text-lg"></i>
            </div>
            <div>
                <span class="font-extrabold text-lg text-slate-900 tracking-tight">SIP <span class="text-emerald-600">PERPUS</span></span>
                <p class="text-[11px] text-slate-500 -mt-1">Perpustakaan Digital Modern</p>
            </div>
        </a>

        <div class="hidden md:flex items-center gap-8 text-sm font-semibold text-slate-600">
            <a href="#beranda" class="hover:text-emerald-600 transition">Beranda</a>
            <a href="#katalog" class="hover:text-emerald-600 transition">Katalog Buku</a>
            <a href="#layanan" class="hover:text-emerald-600 transition">Alur Peminjaman</a>
            <a href="#info" class="hover:text-emerald-600 transition">Jam Layanan</a>
        </div>

        <div class="flex items-center gap-3">
            @if(session('user_logged_in'))
                <a href="{{ route('dashboard') }}" class="px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-bold shadow-md shadow-emerald-600/20 transition flex items-center gap-2">
                    <i class="fa-solid fa-gauge-high"></i> Dashboard
                </a>
            @else
                <a href="{{ route('login') }}" class="px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-bold shadow-md shadow-emerald-600/20 transition flex items-center gap-2">
                    <i class="fa-solid fa-right-to-bracket"></i> Masuk Anggota / Admin
                </a>
            @endif
        </div>
    </div>
</nav>

<!-- Hero Section + Live Search -->
<section id="beranda" class="relative overflow-hidden bg-slate-900 py-20 lg:py-24">
    <img src="https://images.unsplash.com/photo-1521587760476-6c12a4b040da?auto=format&fit=crop&w=1600&q=80"
         alt="Suasana Perpustakaan"
         class="absolute inset-0 w-full h-full object-cover opacity-25">
    <div class="absolute inset-0 bg-gradient-to-br from-emerald-950/95 via-slate-900/90 to-teal-950/90"></div>

    <div class="relative max-w-7xl mx-auto px-6 text-center space-y-6">
        <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full text-xs font-bold bg-emerald-500/20 text-emerald-300 border border-emerald-400/30">
            <i class="fa-solid fa-sparkles"></i> Portal Literasi & Referensi Akademik
        </span>

        <h1 class="text-3xl sm:text-5xl font-extrabold text-white max-w-3xl mx-auto leading-tight">
            Temukan Ribuan Referensi Ilmu dalam Satu Genggaman
        </h1>

        <p class="text-slate-300 max-w-2xl mx-auto text-sm sm:text-base leading-relaxed">
            Jelajahi katalog buku pemrograman, sains, dan literatur akademik secara real-time. Cek ketersediaan buku sebelum berkunjung ke perpustakaan.
        </p>

        <!-- Search Bar Interaktif -->
        <div class="max-w-2xl mx-auto pt-2">
            <div class="flex items-center bg-white rounded-2xl p-2 shadow-2xl">
                <div class="pl-4 text-slate-400">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </div>
                <input type="text" id="searchInput" onkeyup="filterBooks()"
                       placeholder="Ketik judul buku, pengarang, atau tahun terbit..."
                       class="w-full px-4 py-3 text-sm text-slate-800 focus:outline-none">
                <a href="#katalog" class="px-6 py-3 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-sm transition shrink-0">
                    Cari Buku
                </a>
            </div>
        </div>

        <!-- 4 Kartu Statistik Publik -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 max-w-4xl mx-auto pt-8">
            <div class="bg-white/10 backdrop-blur-md border border-white/15 rounded-2xl p-4 text-white">
                <p class="text-2xl sm:text-3xl font-extrabold text-emerald-400">{{ $books->count() }}</p>
                <p class="text-xs text-slate-300 mt-1">Judul Koleksi Buku</p>
            </div>
            <div class="bg-white/10 backdrop-blur-md border border-white/15 rounded-2xl p-4 text-white">
                <p class="text-2xl sm:text-3xl font-extrabold text-teal-300">20</p>
                <p class="text-xs text-slate-300 mt-1">Anggota Aktif</p>
            </div>
            <div class="bg-white/10 backdrop-blur-md border border-white/15 rounded-2xl p-4 text-white">
                <p class="text-2xl sm:text-3xl font-extrabold text-amber-300">4</p>
                <p class="text-xs text-slate-300 mt-1">Program Studi</p>
            </div>
            <div class="bg-white/10 backdrop-blur-md border border-white/15 rounded-2xl p-4 text-white">
                <p class="text-2xl sm:text-3xl font-extrabold text-sky-300">08.00 - 16.00</p>
                <p class="text-xs text-slate-300 mt-1">Jam Operasional</p>
            </div>
        </div>
    </div>
</section>

<!-- Katalog Buku Publik -->
<section id="katalog" class="max-w-7xl mx-auto px-6 py-16">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between mb-10 gap-4">
        <div>
            <span class="text-xs font-bold uppercase tracking-wider text-emerald-600">Koleksi Terbaru</span>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-1">Katalog Buku Perpustakaan</h2>
        </div>
        <p class="text-sm text-slate-500">Menampilkan koleksi buku teknologi & referensi kampus</p>
    </div>

    @php
        $coverImages = [
            'https://images.unsplash.com/photo-1555066931-4365d14bab8c?auto=format&fit=crop&w=600&q=80',
            'https://images.unsplash.com/photo-1544383835-bda2bc66a55d?auto=format&fit=crop&w=600&q=80',
            'https://images.unsplash.com/photo-1515879218367-8466d910aaa4?auto=format&fit=crop&w=600&q=80',
            'https://images.unsplash.com/photo-1526374965328-7f61d4dc18c5?auto=format&fit=crop&w=600&q=80',
            'https://images.unsplash.com/photo-1517694712202-14dd9538aa97?auto=format&fit=crop&w=600&q=80',
            'https://images.unsplash.com/photo-1558494949-ef010cbdcc31?auto=format&fit=crop&w=600&q=80',
            'https://images.unsplash.com/photo-1677442136019-21780ecad995?auto=format&fit=crop&w=600&q=80',
            'https://images.unsplash.com/photo-1561070791-2526d30994b5?auto=format&fit=crop&w=600&q=80',
            'https://images.unsplash.com/photo-1550751827-4bd374c3f58b?auto=format&fit=crop&w=600&q=80',
            'https://images.unsplash.com/photo-1518770660439-4636190af475?auto=format&fit=crop&w=600&q=80',
            'https://images.unsplash.com/photo-1512941937669-90a1b58e7e9c?auto=format&fit=crop&w=600&q=80',
            'https://images.unsplash.com/photo-1451187580459-43490279c0fa?auto=format&fit=crop&w=600&q=80',
        ];
    @endphp

    <div id="bookGrid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        @foreach($books as $index =>$book)
        @php
            $coverUrl = $coverImages[$index % 12];
            $nomorRak = ($index % 5) + 1;
        @endphp
        <div class="book-card group bg-white rounded-2xl border border-slate-200/80 overflow-hidden shadow-sm hover:shadow-xl hover:-translate-y-1 transition duration-300 flex flex-col justify-between"
             data-title="{{ strtolower($book->judul . ' ' . $book->pengarang . ' ' .$book->tahun_terbit) }}">
            <div>
                <!-- Cover Buku dengan Gambar Asli -->
                <div class="h-48 bg-slate-900 relative overflow-hidden">
                    <img src="{{ $coverUrl }}"
                         alt="{{ $book->judul }}"
                         onerror="this.src='https://images.unsplash.com/photo-1532012197267-da84d127e765?auto=format&fit=crop&w=600&q=80'"
                         class="w-full h-full object-cover opacity-80 group-hover:scale-110 transition duration-500">
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-950/90 via-slate-900/35 to-black/30"></div>

                    <div class="absolute inset-0 p-4 flex flex-col justify-between">
                        <div class="flex items-center justify-between">
                            <span class="px-2.5 py-1 rounded-lg bg-black/50 text-white text-[11px] font-semibold backdrop-blur-sm border border-white/10">
                                Rak A-{{ $nomorRak }}
                            </span>
                            <span class="px-2.5 py-1 rounded-full bg-emerald-400 text-emerald-950 text-[11px] font-extrabold shadow">
                                Tersedia
                            </span>
                        </div>
                        <h3 class="text-white font-bold text-base leading-snug line-clamp-2 drop-shadow">
                            {{ $book->judul }}
                        </h3>
                    </div>
                </div>

                <!-- Info Detail Buku -->
                <div class="p-5 space-y-2">
                    <p class="text-xs text-slate-500 flex items-center gap-2">
                        <i class="fa-solid fa-user-pen text-emerald-600 w-4"></i>
                        <span>{{ $book->pengarang }}</span>
                    </p>
                    <p class="text-xs text-slate-500 flex items-center gap-2">
                        <i class="fa-solid fa-building text-emerald-600 w-4"></i>
                        <span>{{ $book->penerbit }} ({{$book->tahun_terbit }})</span>
                    </p>
                </div>
            </div>

            <div class="px-5 pb-5">
                <a href="{{ session('user_logged_in') ? route('loans.index') : route('login') }}" class="w-full py-2.5 rounded-xl bg-slate-100 hover:bg-emerald-600 text-slate-700 hover:text-white font-bold text-xs transition flex items-center justify-center gap-2">
                    <i class="fa-solid fa-bookmark"></i> Pinjam Buku Ini
                </a>
            </div>
        </div>
        @endforeach
    </div>
</section>

<!-- Alur Peminjaman 3 Langkah (Aktif & Interaktif) -->
<section id="layanan" class="bg-white border-y border-slate-200/80 py-16">
    <div class="max-w-7xl mx-auto px-6">
        <div class="text-center max-w-xl mx-auto mb-12">
            <span class="text-xs font-bold uppercase tracking-wider text-emerald-600">Mudah & Cepat</span>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-1">Alur Peminjaman Buku</h2>
            <p class="text-xs text-slate-500 mt-2">Klik salah satu langkah di bawah ini untuk langsung mengakses layanannya</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Langkah 1: Aktif ke Pencarian Katalog -->
            <a href="#beranda" onclick="focusSearch()"
               class="group p-6 rounded-2xl bg-slate-50 hover:bg-emerald-50/70 border border-slate-200/80 hover:border-emerald-300 text-center space-y-3 shadow-sm hover:shadow-xl hover:-translate-y-1 transition duration-300 block cursor-pointer">
                <div class="w-14 h-14 rounded-2xl bg-emerald-100 group-hover:bg-emerald-600 text-emerald-600 group-hover:text-white flex items-center justify-center text-2xl mx-auto font-extrabold transition">
                    1
                </div>
                <h3 class="font-bold text-lg text-slate-900 group-hover:text-emerald-700 transition">Cari Koleksi Buku</h3>
                <p class="text-sm text-slate-500">Gunakan kolom pencarian katalog untuk memastikan buku yang kamu butuhkan tersedia di rak.</p>
                <span class="inline-flex items-center gap-1.5 text-xs font-bold text-emerald-600 pt-2">
                    Mulai Cari Buku <i class="fa-solid fa-arrow-right group-hover:translate-x-1 transition"></i>
                </span>
            </a>

            <!-- Langkah 2: Aktif ke Login / Dashboard Anggota -->
            <a href="{{ session('user_logged_in') ? route('dashboard') : route('login') }}"
               class="group p-6 rounded-2xl bg-slate-50 hover:bg-teal-50/70 border border-slate-200/80 hover:border-teal-300 text-center space-y-3 shadow-sm hover:shadow-xl hover:-translate-y-1 transition duration-300 block cursor-pointer">
                <div class="w-14 h-14 rounded-2xl bg-teal-100 group-hover:bg-teal-600 text-teal-600 group-hover:text-white flex items-center justify-center text-2xl mx-auto font-extrabold transition">
                    2
                </div>
                <h3 class="font-bold text-lg text-slate-900 group-hover:text-teal-700 transition">Masuk Akun Anggota</h3>
                <p class="text-sm text-slate-500">Login menggunakan akun mahasiswa atau staf yang telah terdaftar pada sistem perpustakaan.</p>
                <span class="inline-flex items-center gap-1.5 text-xs font-bold text-teal-600 pt-2">
                    {{ session('user_logged_in') ? 'Buka Dashboard' : 'Login Sekarang' }} <i class="fa-solid fa-arrow-right group-hover:translate-x-1 transition"></i>
                </span>
            </a>

            <!-- Langkah 3: Aktif ke Sirkulasi Peminjaman -->
            <a href="{{ session('user_logged_in') ? route('loans.index') : route('login') }}"
               class="group p-6 rounded-2xl bg-