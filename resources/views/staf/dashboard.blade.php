<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Staf - SIP Perpustakaan</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans">
    <div class="flex min-h-screen">
        <aside class="w-64 bg-[#0f172a] text-white flex flex-col p-6 min-h-screen">
            <h2 class="text-2xl font-bold tracking-wider mb-8 text-white px-2">SIP PERPUS</h2>
            <nav class="space-y-3 flex-1">
                <a href="{{ route('staf.dashboard') }}" class="block px-4 py-3 bg-[#4f46e5] text-white rounded-xl font-medium shadow-md">Dashboard Staf</a>
                <a href="{{ route('books.index') }}" class="block px-4 py-3 rounded-lg text-gray-400 hover:text-white hover:bg-slate-800 font-medium transition">Kelola Buku</a>
                <a href="{{ route('loans.index') }}" class="block px-4 py-3 rounded-lg text-gray-400 hover:text-white hover:bg-slate-800 font-medium transition">Peminjaman</a>
            </nav>
            <a href="{{ route('login') }}" class="block text-center py-2 bg-red-600 hover:bg-red-700 rounded-lg text-xs font-bold text-white mt-auto">Logout</a>
        </aside>

        <div class="flex-1 flex flex-col">
            <header class="bg-white px-8 py-5 flex justify-between items-center shadow-sm">
                <h1 class="text-2xl font-bold text-gray-900">Panel Operasional Staf</h1>
                <span class="text-sm bg-indigo-50 text-indigo-600 px-3 py-1 rounded-full font-semibold">Role: Staf Perpustakaan</span>
            </header>
            <main class="p-8 flex-1 bg-gray-100">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                        <p class="text-sm font-semibold text-gray-400 mb-2">Buku Perlu Diproses</p>
                        <h2 class="text-4xl font-bold text-indigo-600">8</h2>
                    </div>
                    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                        <p class="text-sm font-semibold text-gray-400 mb-2">Pengembalian Hari Ini</p>
                        <h2 class="text-4xl font-bold text-emerald-500">3</h2>
                    </div>
                </div>
            </main>
        </div>
    </div>
</body>
</html>