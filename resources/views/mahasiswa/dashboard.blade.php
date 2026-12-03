<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - SIP PERPUS</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans">
    <div class="flex min-h-screen">
        <!-- Sidebar Navigation -->
        <aside class="w-64 bg-[#0f172a] text-white flex flex-col p-6 min-h-screen">
            <h2 class="text-2xl font-bold tracking-wider mb-8 text-white px-2">SIP PERPUS</h2>
            <nav class="space-y-3 flex-1">
                <a href="{{ route('dashboard') }}" class="block px-4 py-3 bg-[#4f46e5] text-white rounded-xl font-medium">Dashboard</a>
                <a href="{{ route('books.index') }}" class="block px-4 py-3 rounded-lg text-gray-400 hover:text-white">Data Buku</a>
                <a href="{{ route('members.index') }}" class="block px-4 py-3 rounded-lg text-gray-400 hover:text-white">Data Anggota</a>
                <a href="{{ route('loans.index') }}" class="block px-4 py-3 rounded-lg text-gray-400 hover:text-white">Peminjaman</a>
            </nav>
        </aside>

        <!-- Main Content Area -->
        <div class="flex-1 flex flex-col">
            <!-- Top Header -->
            <header class="bg-white px-8 py-5 flex justify-between items-center shadow-sm">
                <h1 class="text-2xl font-bold text-gray-900">Dashboard Utama</h1>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="bg-red-500 hover:bg-red-600 text-white font-semibold px-4 py-2 rounded-lg text-sm">
                        Logout
                    </button>
                </form>
            </header>

            <!-- Content Body -->
            <main class="p-8 space-y-8">
                <!-- Ringkasan Statistik -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex justify-between items-center">
                        <div>
                            <p class="text-sm font-semibold text-gray-500 uppercase">Total Buku</p>
                            <h3 class="text-3xl font-extrabold text-indigo-600 mt-1">50</h3>
                        </div>
                        <div class="p-3 bg-indigo-50 rounded-xl text-indigo-600 font-bold">📚</div>
                    </div>

                    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex justify-between items-center">
                        <div>
                            <p class="text-sm font-semibold text-gray-500 uppercase">Total Anggota</p>
                            <h3 class="text-3xl font-extrabold text-indigo-600 mt-1">30</h3>
                        </div>
                        <div class="p-3 bg-indigo-50 rounded-xl text-indigo-600 font-bold">👥</div>
                    </div>

                    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex justify-between items-center">
                        <div>
                            <p class="text-sm font-semibold text-gray-500 uppercase">Total Peminjaman</p>
                            <h3 class="text-3xl font-extrabold text-indigo-600 mt-1">20</h3>
                        </div>
                        <div class="p-3 bg-indigo-50 rounded-xl text-indigo-600 font-bold">📋</div>
                    </div>
                </div>

                <!-- Pesan Selamat Datang -->
                <div class="bg-indigo-600 text-white rounded-2xl p-8 shadow-sm">
                    <h2 class="text-2xl font-bold">Selamat Datang di SIP PERPUS!</h2>
                    <p class="mt-2 text-indigo-100">Sistem Informasi Perpustakaan siap membantu Anda mengelola data buku, anggota, dan transaksi peminjaman dengan cepat dan mudah.</p>
                </div>
            </main>
        </div>
    </div>
</body>
</html>