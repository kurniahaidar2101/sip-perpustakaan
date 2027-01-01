<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - SIP PERPUS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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
<body class="bg-slate-50 text-slate-800 antialiased">

@php
    $currentRole = session('user_role', $role ?? 'admin');
@endphp

<div class="flex min-h-screen">
    <!-- Sidebar -->
    <aside id="sidebar" class="w-64 bg-[#0f172a] text-slate-300 flex flex-col justify-between shadow-2xl shrink-0 select-none">
        <div>
            <div class="sidebar-top p-5 flex items-center justify-between gap-2 border-b border-slate-800">
                <div class="flex items-center gap-3 min-w-0">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-emerald-500 to-teal-400 flex items-center justify-center text-white shadow-lg shadow-emerald-500/30 shrink-0">
                        <i class="fa-solid fa-book-open-reader text-lg"></i>
                    </div>
                    <div class="sidebar-brand min-w-0">
                        <h1 class="text-white font-extrabold text-lg tracking-wide truncate">SIP <span class="text-emerald-400">PERPUS</span></h1>
                        <p class="text-[11px] text-slate-400 uppercase tracking-wider truncate">{{ $currentRole }}</p>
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

            <nav class="p-3 space-y-2 mt-2">
                <a href="{{ route('dashboard') }}" title="Dashboard" class="sidebar-link flex items-center gap-3 px-4 py-3 rounded-xl bg-gradient-to-r from-emerald-600 to-teal-600 text-white font-semibold shadow-md shadow-emerald-600/30">
                    <i class="fa-solid fa-chart-pie w-5 text-center shrink-0"></i>
                    <span class="sidebar-text truncate">Dashboard</span>
                </a>
                <a href="{{ route('books.index') }}" title="Data Buku" class="sidebar-link flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-slate-800/70 hover:text-white transition">
                    <i class="fa-solid fa-book w-5 text-center text-emerald-400 shrink-0"></i>
                    <span class="sidebar-text truncate">Data Buku</span>
                </a>
                @if(in_array($currentRole, ['admin', 'superadmin', 'staf']))
                <a href="{{ route('members.index') }}" title="Data Anggota" class="sidebar-link flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-slate-800/70 hover:text-white transition">
                    <i class="fa-solid fa-users w-5 text-center text-sky-400 shrink-0"></i>
                    <span class="sidebar-text truncate">Data Anggota</span>
                </a>
                @endif
                <a href="{{ route('loans.index') }}" title="Peminjaman" class="sidebar-link flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-slate-800/70 hover:text-white transition">
                    <i class="fa-solid fa-hand-holding-heart w-5 text-center text-amber-400 shrink-0"></i>
                    <span class="sidebar-text truncate">Peminjaman</span>
                </a>
                <div class="pt-4 border-t border-slate-800/80">
                    <a href="{{ url('/') }}" title="Lihat Portal Publik" class="sidebar-link flex items-center gap-3 px-4 py-3 rounded-xl text-slate-400 hover:bg-slate-800/70 hover:text-emerald-400 transition">
                        <i class="fa-solid fa-globe w-5 text-center shrink-0"></i>
                        <span class="sidebar-text truncate">Lihat Portal Publik</span>
                    </a>
                </div>
            </nav>
        </div>

        <div class="sidebar-user p-4 m-4 rounded-2xl bg-slate-800/60 border border-slate-700/60">
            <p class="text-[11px] text-slate-400">Login sebagai ({{ strtoupper($currentRole) }}):</p>
            <p class="text-sm font-bold text-white truncate">{{ session('user_name', 'Administrator Perpus') }}</p>
        </div>
    </aside>

    <!-- Konten Utama -->
    <div class="flex-1 flex flex-col min-w-0">
        <header class="bg-white/80 backdrop-blur-md border-b border-slate-200/80 px-6 sm:px-8 py-4 flex items-center justify-between gap-4 sticky top-0 z-10">
            <div class="flex items-center gap-3">
                <button
                    type="button"
                    onclick="toggleSidebar()"
                    title="Perkecil / Perbesar Sidebar"
                    class="w-9 h-9 rounded-xl border border-slate-200 bg-white hover:bg-slate-100 text-slate-700 flex items-center justify-center transition cursor-pointer shrink-0"
                >
                    <i class="fa-solid fa-bars text-sm"></i>
                </button>
                <div>
                    <h2 class="text-xl font-extrabold text-slate-800">Dashboard Utama</h2>
                    <p class="text-xs text-slate-500">Sistem Informasi Manajemen Perpustakaan Digital</p>
                </div>
            </div>

            <div class="flex items-center gap-3">
                <a href="{{ url('/') }}" class="hidden sm:inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-emerald-50 text-emerald-700 hover:bg-emerald-100 text-xs font-bold transition">
                    <i class="fa-solid fa-arrow-up-right-from-square"></i> Katalog Publik
                </a>
                <a href="{{ route('logout') }}" class="flex items-center gap-2 bg-rose-50 hover:bg-rose-500 text-rose-600 hover:text-white font-semibold text-sm px-4 py-2 rounded-xl border border-rose-200 hover:border-rose-500 transition">
                    <i class="fa-solid fa-right-from-bracket"></i>
                    <span>Logout</span>
                </a>
            </div>
        </header>

        <main class="p-8 space-y-8 max-w-7xl w-full mx-auto">
            <!-- Hero Banner -->
            <div class="relative overflow-hidden rounded-3xl shadow-xl bg-slate-900">
                <img src="https://images.unsplash.com/photo-1507842217343-583bb7270b66?auto=format&fit=crop&w=1400&q=80"
                     alt="Perpustakaan" class="absolute inset-0 w-full h-full object-cover opacity-30">
                <div class="absolute inset-0 bg-gradient-to-r from-emerald-950/95 via-teal-900/85 to-slate-900/70"></div>

                <div class="relative p-8 flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
                    <div class="max-w-xl space-y-2">
                        <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-bold bg-white/15 text-emerald-200">
                            <i class="fa-solid fa-sparkles text-amber-300"></i> Halo, {{ session('user_name', 'Admin') }} ({{ ucfirst($currentRole) }})!
                        </span>
                        <h3 class="text-2xl md:text-3xl font-extrabold text-white">
                            Selamat Datang di SIP PERPUS
                        </h3>
                        <p class="text-sm text-emerald-100/90">
                            Pantau sirkulasi buku, keanggotaan mahasiswa, dan statistik peminjaman secara real-time.
                        </p>
                        <div class="pt-3 flex flex-wrap gap-3">
                            <a href="{{ route('books.index') }}" class="px-5 py-2.5 rounded-xl bg-white text-emerald-800 font-bold text-sm shadow hover:bg-emerald-50 transition">
                                <i class="fa-solid fa-book mr-1"></i> Lihat 30 Buku
                            </a>
                            <a href="{{ route('loans.index') }}" class="px-5 py-2.5 rounded-xl bg-emerald-500/30 hover:bg-emerald-500/50 text-white font-semibold text-sm border border-white/20 transition">
                                <i class="fa-solid fa-clipboard-list mr-1"></i> Data Peminjaman
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 4 Kartu Ringkasan -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm hover:shadow-lg transition">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-xs font-bold uppercase text-slate-400">Total Koleksi Buku</p>
                            <h4 class="text-3xl font-extrabold text-emerald-600 mt-1">30</h4>
                            <p class="text-xs text-slate-500 mt-1">Judul teknologi &amp; umum</p>
                        </div>
                        <div class="w-12 h-12 rounded-2xl bg-emerald-100 text-emerald-600 flex items-center justify-center text-xl">
                            <i class="fa-solid fa-book"></i>
                        </div>
                    </div>
                </div>

                <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm hover:shadow-lg transition">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-xs font-bold uppercase text-slate-400">Total Anggota</p>
                            <h4 class="text-3xl font-extrabold text-sky-600 mt-1">20</h4>
                            <p class="text-xs text-slate-500 mt-1">Mahasiswa terdaftar</p>
                        </div>
                        <div class="w-12 h-12 rounded-2xl bg-sky-100 text-sky-600 flex items-center justify-center text-xl">
                            <i class="fa-solid fa-users"></i>
                        </div>
                    </div>
                </div>

                <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm hover:shadow-lg transition">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-xs font-bold uppercase text-slate-400">Sedang Dipinjam</p>
                            <h4 class="text-3xl font-extrabold text-amber-500 mt-1">10</h4>
                            <p class="text-xs text-slate-500 mt-1">Transaksi aktif berjalan</p>
                        </div>
                        <div class="w-12 h-12 rounded-2xl bg-amber-100 text-amber-600 flex items-center justify-center text-xl">
                            <i class="fa-solid fa-clock"></i>
                        </div>
                    </div>
                </div>

                <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm hover:shadow-lg transition">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-xs font-bold uppercase text-slate-400">Sudah Kembali</p>
                            <h4 class="text-3xl font-extrabold text-indigo-600 mt-1">10</h4>
                            <p class="text-xs text-slate-500 mt-1">Transaksi selesai</p>
                        </div>
                        <div class="w-12 h-12 rounded-2xl bg-indigo-100 text-indigo-600 flex items-center justify-center text-xl">
                            <i class="fa-solid fa-circle-check"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Grafik Statistik Peminjaman -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <div class="lg:col-span-2 bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm">
                    <h4 class="font-bold text-slate-800 mb-4">Statistik Peminjaman Buku (6 Bulan Terakhir)</h4>
                    <canvas id="loanChart" height="110"></canvas>
                </div>

                <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm flex flex-col justify-between">
                    <div>
                        <h4 class="font-bold text-slate-800 mb-4">Komposisi Jurusan Anggota</h4>
                        <canvas id="memberChart" height="180"></canvas>
                    </div>
                    <p class="text-xs text-slate-400 text-center mt-4">Data berdasarkan 20 anggota aktif</p>
                </div>
            </div>
        </main>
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

new Chart(document.getElementById('loanChart'), {
    type: 'bar',
    data: {
        labels: ['Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov'],
        datasets: [{
            label: 'Jumlah Peminjaman',
            data: [12, 19, 15, 24, 18, 20],
            backgroundColor: '#10b981',
            borderRadius: 8
        }]
    },
    options: { responsive: true, plugins: { legend: { display: false } } }
});

new Chart(document.getElementById('memberChart'), {
    type: 'doughnut',
    data: {
        labels: ['Informatika', 'Sistem Informasi', 'Elektro', 'Manajemen'],
        datasets: [{
            data: [5, 5, 5, 5],
            backgroundColor: ['#10b981', '#0ea5e9', '#f59e0b', '#6366f1']
        }]
    },
    options: { responsive: true }
});
</script>
</body>
</html>