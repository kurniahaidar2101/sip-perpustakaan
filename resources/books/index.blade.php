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
            <h2 class="text-2xl font-bold tracking-wider mb-2 text-white px-2">SIP PERPUS</h2>
            <span class="text-xs px-2 mb-6 text-indigo-400 font-semibold uppercase tracking-wider">Role: {{ session('user_name', 'User') }}</span>
            <nav class="space-y-3 flex-1">
                <a href="{{ route('dashboard') }}" class="block px-4 py-3 bg-[#4f46e5] text-white rounded-xl font-medium">Dashboard</a>
                <a href="{{ route('books.index') }}" class="block px-4 py-3 rounded-lg text-gray-400 hover:text-white">Data Buku</a>
                @if(in_array($role, ['superadmin']))
                <a href="{{ route('members.index') }}" class="block px-4 py-3 rounded-lg text-gray-400 hover:text-white">Data Anggota</a>
                @endif
                <a href="{{ route('loans.index') }}" class="block px-4 py-3 rounded-lg text-gray-400 hover:text-white">Peminjaman</a>
            </nav>
        </aside>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col">
            <header class="bg-white px-8 py-5 flex justify-between items-center shadow-sm">
                <h1 class="text-2xl font-bold text-gray-900">Dashboard Utama</h1>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="bg-red-500 hover:bg-red-600 text-white font-semibold px-4 py-2 rounded-lg text-sm">Logout</button>
                </form>
            </header>

            <main class="p-8 space-y-6">
                <!-- Stat Cards -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="bg-white p-6 rounded-2xl shadow-sm flex justify-between items-center">
                        <div>
                            <p class="text-xs font-semibold text-gray-400 uppercase">Total Buku</p>
                            <h3 class="text-3xl font-bold text-indigo-600 mt-1">30</h3>
                        </div>
                        <div class="w-12 h-12 bg-indigo-50 text-indigo-600 rounded-xl flex items-center justify-center font-bold text-xl">📚</div>
                    </div>
                    @if(in_array($role, ['superadmin']))
                    <div class="bg-white p-6 rounded-2xl shadow-sm flex justify-between items-center">
                        <div>
                            <p class="text-xs font-semibold text-gray-400 uppercase">Total Anggota</p>
                            <h3 class="text-3xl font-bold text-indigo-600 mt-1">20</h3>
                        </div>
                        <div class="w-12 h-12 bg-indigo-50 text-indigo-600 rounded-xl flex items-center justify-center font-bold text-xl">👥</div>
                    </div>
                    @endif
                    <div class="bg-white p-6 rounded-2xl shadow-sm flex justify-between items-center">
                        <div>
                            <p class="text-xs font-semibold text-gray-400 uppercase">Total Peminjaman</p>
                            <h3 class="text-3xl font-bold text-indigo-600 mt-1">20</h3>
                        </div>
                        <div class="w-12 h-12 bg-indigo-50 text-indigo-600 rounded-xl flex items-center justify-center font-bold text-xl">📋</div>
                    </div>
                </div>

                <!-- Banner Welcome -->
                <div class="bg-indigo-600 text-white p-8 rounded-2xl shadow-sm">
                    <h2 class="text-2xl font-bold mb-2">Selamat Datang di SIP PERPUS, {{ session('user_name', 'User') }}!</h2>
                    <p class="text-indigo-100 text-sm max-w-2xl">
                        @if($role === 'superadmin')
                        Anda masuk sebagai Super Admin dengan hak akses penuh ke seluruh pengelolaan sistem perpustakaan.
                        @elseif($role === 'staf')
                        Anda masuk sebagai Staf Perpustakaan dengan akses kelola data buku dan transaksi peminjaman.
                        @else
                        Anda masuk sebagai Mahasiswa. Anda dapat melihat daftar koleksi buku dan transaksi peminjaman Anda.
                        @endif
                    </p>
                </div>
            </main>
        </div>
    </div>
</body>
</html>