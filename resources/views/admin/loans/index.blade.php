<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Peminjaman - SIP Perpustakaan</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans">
    <div class="flex min-h-screen">
        <!-- Sidebar Navigation -->
        <aside class="w-64 bg-[#0f172a] text-white flex flex-col p-6 min-h-screen">
            <h2 class="text-2xl font-bold tracking-wider mb-8 text-white px-2">SIP PERPUS</h2>
            <nav class="space-y-3 flex-1">
                <a href="{{ route('dashboard') }}" class="block px-4 py-3 rounded-lg text-gray-400 hover:text-white hover:bg-slate-800 font-medium transition">Dashboard</a>
                <a href="{{ route('books.index') }}" class="block px-4 py-3 rounded-lg text-gray-400 hover:text-white hover:bg-slate-800 font-medium transition">Data Buku</a>
                <a href="{{ route('members.index') }}" class="block px-4 py-3 rounded-lg text-gray-400 hover:text-white hover:bg-slate-800 font-medium transition">Data Anggota</a>
                <a href="{{ route('loans.index') }}" class="block px-4 py-3 bg-[#4f46e5] text-white rounded-xl font-medium shadow-md">Peminjaman</a>
            </nav>
        </aside>

        <!-- Main Content Area -->
        <div class="flex-1 flex flex-col">
            <header class="bg-white px-8 py-5 flex justify-between items-center shadow-sm">
                <h1 class="text-2xl font-bold text-gray-900">Transaksi Peminjaman</h1>
                <button onclick="alert('Form Transaksi Peminjaman Baru')" class="bg-[#4f46e5] hover:bg-indigo-700 text-white px-5 py-2.5 rounded-lg text-sm font-semibold shadow">
                    + Transaksi Baru
                </button>
            </header>
            <main class="p-8 flex-1 bg-gray-100">
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                    <table class="w-full text-left border-collapse">
                        <thead class="bg-white border-b border-gray-100 text-xs font-bold uppercase text-gray-400 tracking-wider">
                            <tr>
                                <th class="py-4 px-6">KODE PINJAM</th>
                                <th class="py-4 px-6">NAMA ANGGOTA</th>
                                <th class="py-4 px-6">JUDUL BUKU</th>
                                <th class="py-4 px-6">TGL PINJAM</th>
                                <th class="py-4 px-6">TGL KEMBALI</th>
                                <th class="py-4 px-6">STATUS</th>
                                <th class="py-4 px-6 text-center">AKSI</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 text-sm text-gray-700">
                            @forelse ($loans as $loan)
                            <tr class="hover:bg-gray-50/50 transition">
                                <td class="py-4 px-6 font-semibold text-gray-900">{{ $loan->kode_pinjam }}</td>
                                <td class="py-4 px-6 font-semibold text-gray-900">{{ $loan->nama_anggota }}</td>
                                <td class="py-4 px-6 text-gray-500">{{ $loan->judul_buku }}</td>
                                <td class="py-4 px-6 text-gray-500">{{ $loan->tanggal_pinjam }}</td>
                                <td class="py-4 px-6 text-gray-500">{{ $loan->tanggal_kembali }}</td>
                                <td class="py-4 px-6">
                                    @if ($loan->status == 'Dipinjam')
                                        <span class="px-2.5 py-1 bg-amber-50 text-amber-600 font-bold text-xs rounded-full">Dipinjam</span>
                                    @else
                                        <span class="px-2.5 py-1 bg-emerald-50 text-emerald-600 font-bold text-xs rounded-full">Dikembalikan</span>
                                    @endif
                                </td>
                                <td class="py-4 px-6 text-center">
                                    @if ($loan->status == 'Dipinjam')
                                        <span onclick="alert('Buku dikembalikan')" class="text-indigo-600 font-semibold text-xs cursor-pointer hover:underline">Kembalikan</span>
                                    @else
                                        <span class="text-gray-400 text-xs">-</span>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="py-8 text-center text-gray-400">Belum ada transaksi peminjaman buku aktif.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </main>
        </div>
    </div>
</body>
</html>