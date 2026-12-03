<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Buku - SIP Perpustakaan</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans">
    <div class="flex min-h-screen">
        <!-- Sidebar -->
        <aside class="w-64 bg-[#0f172a] text-white flex flex-col p-6 min-h-screen">
            <h2 class="text-2xl font-bold tracking-wider mb-8 text-white px-2">SIP PERPUS</h2>
            <nav class="space-y-3 flex-1">
                <a href="{{ route('dashboard') }}" class="block px-4 py-3 rounded-lg text-gray-400 hover:text-white hover:bg-slate-800 font-medium transition">Dashboard</a>
                <a href="{{ route('books.index') }}" class="block px-4 py-3 bg-[#4f46e5] text-white rounded-xl font-medium shadow-md">Data Buku</a>
                <a href="{{ route('members.index') }}" class="block px-4 py-3 rounded-lg text-gray-400 hover:text-white hover:bg-slate-800 font-medium transition">Data Anggota</a>
                <a href="{{ route('loans.index') }}" class="block px-4 py-3 rounded-lg text-gray-400 hover:text-white hover:bg-slate-800 font-medium transition">Peminjaman</a>
            </nav>
        </aside>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col">
            <header class="bg-white px-8 py-5 flex justify-between items-center shadow-sm">
                <h1 class="text-2xl font-bold text-gray-900">Manajemen Data Buku</h1>
                <button onclick="alert('Form Tambah Buku')" class="bg-[#4f46e5] hover:bg-indigo-700 text-white px-5 py-2.5 rounded-lg text-sm font-semibold shadow">
                    + Tambah Buku
                </button>
            </header>
            <main class="p-8 flex-1 bg-gray-100">
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                    <table class="w-full text-left border-collapse">
                        <thead class="bg-white border-b border-gray-100 text-xs font-bold uppercase text-gray-400 tracking-wider">
                            <tr>
                                <th class="py-4 px-6">KODE BUKU</th>
                                <th class="py-4 px-6">JUDUL BUKU</th>
                                <th class="py-4 px-6">PENGARANG</th>
                                <th class="py-4 px-6">PENERBIT</th>
                                <th class="py-4 px-6">TAHUN</th>
                                <th class="py-4 px-6">STOK</th>
                                <th class="py-4 px-6 text-center">AKSI</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 text-sm text-gray-700">
                            @foreach ($books as $book)
                            <tr class="hover:bg-gray-50/50 transition">
                                <td class="py-4 px-6 font-semibold text-gray-900">{{ $book->kode_buku }}</td>
                                <td class="py-4 px-6 font-semibold text-gray-900">{{ $book->judul }}</td>
                                <td class="py-4 px-6 text-gray-500">{{ $book->pengarang }}</td>
                                <td class="py-4 px-6 text-gray-500">{{ $book->penerbit }}</td>
                                <td class="py-4 px-6 text-gray-500">{{ $book->tahun_terbit }}</td>
                                <td class="py-4 px-6">
                                    <span class="px-2.5 py-1 bg-blue-50 text-indigo-600 font-bold text-xs rounded-full">{{ $book->stok }}</span>
                                </td>
                                <td class="py-4 px-6 text-center">
                                    <span class="text-red-500 font-semibold text-xs cursor-pointer">Hapus</span>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </main>
        </div>
    </div>
</body>
</html>