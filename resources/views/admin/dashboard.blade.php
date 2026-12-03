<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - SIP Perpustakaan</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans">

    <div class="flex h-screen overflow-hidden">
        <!-- Sidebar Navigation -->
        <aside class="w-64 bg-slate-900 text-white flex flex-col flex-shrink-0">
            <div class="p-6 text-2xl font-bold border-b border-slate-800 tracking-wide text-indigo-400">
                SIP PERPUS
            </div>
            <nav class="flex-1 p-4 space-y-2">
                <a href="/admin/dashboard" class="block px-4 py-2.5 rounded-lg bg-indigo-600 text-white font-semibold shadow">Dashboard</a>
                <a href="/admin/books" class="block px-4 py-2.5 rounded-lg text-gray-400 hover:bg-slate-800 hover:text-white transition">Data Buku</a>
                <a href="/admin/members" class="block px-4 py-2.5 rounded-lg text-gray-400 hover:bg-slate-800 hover:text-white transition">Data Anggota</a>
                <a href="/admin/borrowings" class="block px-4 py-2.5 rounded-lg text-gray-400 hover:bg-slate-800 hover:text-white transition">Peminjaman</a>
            </nav>
        </aside>

        <!-- Main Content Area -->
        <main class="flex-1 flex flex-col overflow-y-auto">
            <header class="bg-white shadow-sm p-4 flex justify-between items-center px-8 sticky top-0 z-10">
                <h1 class="text-xl font-bold text-gray-800">Dashboard Utama</h1>
                <span class="text-sm font-medium text-gray-500">Selamat datang, Admin</span>
            </header>

            <div class="p-8 grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Card Total Buku -->
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                    <p class="text-sm font-medium text-gray-500">Total Buku</p>
                    <p class="text-3xl font-bold text-indigo-600 mt-2">20</p>
                </div>
                <!-- Card Total Anggota -->
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                    <p class="text-sm font-medium text-gray-500">Total Anggota</p>
                    <p class="text-3xl font-bold text-emerald-600 mt-2">15</p>
                </div>
                <!-- Card Peminjaman -->
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                    <p class="text-sm font-medium text-gray-500">Peminjaman Aktif</p>
                    <p class="text-3xl font-bold text-amber-600 mt-2">5</p>
                </div>
            </div>
        </main>
    </div>

</body>
</html>