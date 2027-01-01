<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Data Buku - SIP PERPUS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-slate-100 text-slate-800 antialiased">
    <div class="flex min-h-screen">
        <!-- Sidebar Navigation -->
        <aside class="w-64 bg-[#0f172a] text-white flex flex-col justify-between shrink-0">
            <div>
                <div class="p-6 border-b border-slate-800">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-xl bg-teal-500/20 border border-teal-400/30 flex items-center justify-center text-teal-400 font-bold">
                            SP
                        </div>
                        <div>
                            <h2 class="text-lg font-bold tracking-wide text-white leading-tight">SIP PERPUS</h2>
                            <span class="text-[10px] text-teal-400 font-semibold uppercase tracking-widest block">
                                Role: {{ session('user_name', 'Staf Perpus') }}
                            </span>
                        </div>
                    </div>
                </div>

                <div class="px-4 py-5 space-y-6">
                    <div>
                        <p class="px-3 text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-2">Menu Utama</p>
                        <nav class="space-y-1">
                            <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium text-slate-400 hover:bg-slate-800/70 hover:text-white transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                                Dashboard
                            </a>
                            <a href="{{ route('books.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold bg-teal-600 text-white shadow-md shadow-teal-600/20">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                                Data Buku
                            </a>
                            @if(in_array($role ?? 'superadmin', ['superadmin']))
                            <a href="{{ route('members.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium text-slate-400 hover:bg-slate-800/70 hover:text-white transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                Data Anggota
                            </a>
                            @endif
                            <a href="{{ route('loans.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium text-slate-400 hover:bg-slate-800/70 hover:text-white transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/></svg>
                                Peminjaman
                            </a>
                        </nav>
                    </div>
                </div>
            </div>

            <div class="p-4 border-t border-slate-800 text-[11px] text-slate-500 text-center">
                &copy; {{ date('Y') }} SIP PERPUS
            </div>
        </aside>

        <!-- Main Content Area -->
        <div class="flex-1 flex flex-col min-w-0">
            <!-- Top Header -->
            <header class="bg-white border-b border-slate-200 px-8 py-4 flex justify-between items-center sticky top-0 z-10">
                <div>
                    <div class="flex items-center gap-2 text-xs text-slate-400 mb-0.5">
                        <span>Dashboard</span>
                        <span>/</span>
                        <span class="text-teal-600 font-medium">Data Buku</span>
                    </div>
                    <h1 class="text-xl font-bold text-slate-900">Kelola Data Buku</h1>
                </div>

                <form action="{{ route('logout') }}" method="POST" class="m-0">
                    @csrf
                    <button type="submit" class="inline-flex items-center gap-2 bg-rose-500 hover:bg-rose-600 text-white font-semibold px-4 py-2 rounded-xl text-sm shadow-sm transition cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                        Logout
                    </button>
                </form>
            </header>

            <!-- Main Content -->
            <main class="p-8 space-y-6">
                <!-- Alert Notifikasi -->
                @if(session('success'))
                <div class="px-4 py-3.5 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm font-medium flex items-center justify-between">
                    <span>{{ session('success') }}</span>
                    <button onclick="this.parentElement.remove()" class="text-emerald-500 hover:text-emerald-700 font-bold">&times;</button>
                </div>
                @endif

                @if($errors->any())
                <div class="px-4 py-3.5 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-sm">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                <!-- Filter & Search Card (Seperti di Referensi Video) -->
                <div class="bg-white rounded-2xl shadow-sm border border-slate-200/80 p-5">
                    <form action="{{ route('books.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-12 gap-4 items-end">
                        <div class="md:col-span-5">
                            <label class="block text-xs font-semibold text-slate-600 mb-1.5">Cari Buku</label>
                            <input type="text" name="search" value="{{ request('search') }}" placeholder="Judul, kode buku, atau pengarang..."
                                class="w-full border border-slate-300 rounded-xl px-3.5 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-teal-500/20 focus:border-teal-600">
                        </div>

                        <div class="md:col-span-4">
                            <label class="block text-xs font-semibold text-slate-600 mb-1.5">Penerbit</label>
                            <select name="penerbit" class="w-full border border-slate-300 rounded-xl px-3.5 py-2 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-teal-500/20 focus:border-teal-600">
                                <option value="">Semua Penerbit</option>
                                @foreach($penerbits ?? [] as $item)
                                    <option value="{{ $item }}" {{ request('penerbit') == $item ? 'selected' : '' }}>{{ $item }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="md:col-span-3 flex gap-2">
                            <button type="submit" class="flex-1 bg-teal-600 hover:bg-teal-700 text-white font-semibold py-2 px-4 rounded-xl text-sm shadow-sm transition cursor-pointer">
                                Filter
                            </button>
                            <a href="{{ route('books.index') }}" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold rounded-xl text-sm transition text-center">
                                Reset
                            </a>
                        </div>
                    </form>
                </div>

                <!-- Table Card -->
                <div class="bg-white rounded-2xl shadow-sm border border-slate-200/80 overflow-hidden">
                    <div class="p-6 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div class="flex items-center gap-3">
                            <h2 class="text-lg font-bold text-slate-800">Daftar Koleksi Buku</h2>
                            <span class="px-3 py-1 text-xs font-semibold bg-teal-50 text-teal-700 rounded-full border border-teal-200/70">
                                {{ $books->total() }} buku ditemukan
                            </span>
                        </div>

                        @if(in_array($role ?? 'superadmin', ['superadmin', 'staf']))
                        <button onclick="openModalTambah()" class="inline-flex items-center gap-2 bg-teal-600 hover:bg-teal-700 text-white font-semibold px-4 py-2.5 rounded-xl text-sm shadow-sm transition cursor-pointer">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                            Tambah Buku
                        </button>
                        @endif
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-slate-50 border-b border-slate-200/80 text-slate-500 text-xs font-semibold uppercase tracking-wider">
                                    <th class="py-3.5 px-5 w-14 text-center">No</th>
                                    <th class="py-3.5 px-5">Kode & Judul Buku</th>
                                    <th class="py-3.5 px-5">Pengarang</th>
                                    <th class="py-3.5 px-5">Penerbit</th>
                                    <th class="py-3.5 px-5 text-center">Tahun</th>
                                    <th class="py-3.5 px-5 text-center">Stok</th>
                                    @if(in_array($role ?? 'superadmin', ['superadmin', 'staf']))
                                    <th class="py-3.5 px-5 text-center w-36">Aksi</th>
                                    @endif
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 text-sm">
                                @forelse($books as $index => $book)
                                <tr class="hover:bg-slate-50/90 transition duration-150">
                                    <td class="py-4 px-5 text-center text-slate-400 font-medium">
                                        {{ $books->firstItem() + $index }}
                                    </td>
                                    <td class="py-4 px-5">
                                        <span class="inline-block px-2 py-0.5 text-[11px] font-bold bg-teal-50 text-teal-700 border border-teal-200 rounded mb-1">
                                            {{ $book->kode_buku ?? 'BK-' . str_pad($book->id, 4, '0', STR_PAD_LEFT) }}
                                        </span>
                                        <div class="font-semibold text-slate-900">{{ $book->judul }}</div>
                                    </td>
                                    <td class="py-4 px-5 text-slate-600">{{ $book->pengarang }}</td>
                                    <td class="py-4 px-5 text-slate-600">{{ $book->penerbit }}</td>
                                    <td class="py-4 px-5 text-center">
                                        <span class="px-2.5 py-1 text-xs font-medium bg-slate-100 text-slate-700 rounded-md">
                                            {{ $book->tahun_terbit }}
                                        </span>
                                    </td>
                                    <td class="py-4 px-5 text-center">
                                        @if(($book->stok ?? 1) > 0)
                                            <span class="px-2.5 py-1 text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200 rounded-full">
                                                {{ $book->stok ?? 1 }} Tersedia
                                            </span>
                                        @else
                                            <span class="px-2.5 py-1 text-xs font-semibold bg-rose-50 text-rose-700 border border-rose-200 rounded-full">
                                                Habis
                                            </span>
                                        @endif
                                    </td>
                                    @if(in_array($role ?? 'superadmin', ['superadmin', 'staf']))
                                    <td class="py-4 px-5 text-center whitespace-nowrap">
                                        <div class="inline-flex items-center gap-1.5">
                                            <button type="button"
                                                onclick="openModalEdit({{ json_encode($book) }})"
                                                class="px-2.5 py-1.5 text-xs font-semibold text-amber-700 bg-amber-50 hover:bg-amber-100 border border-amber-200/70 rounded-lg transition cursor-pointer">
                                                Edit
                                            </button>
                                            <form action="{{ route('books.destroy', $book->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus buku {{ $book->judul }}?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="px-2.5 py-1.5 text-xs font-semibold text-rose-600 bg-rose-50 hover:bg-rose-100 border border-rose-200/70 rounded-lg transition cursor-pointer">
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                    @endif
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="text-center py-12 text-slate-400">
                                        Data buku belum ditemukan.
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination (10 per halaman, sisanya per slide halaman) -->
                    @if($books->hasPages())
                    <div class="px-6 py-4 bg-slate-50/80 border-t border-slate-100 flex flex-col sm:flex-row items-center justify-between gap-4">
                        <p class="text-xs text-slate-500">
                            Menampilkan <span class="font-semibold text-slate-700">{{ $books->firstItem() }}</span>
                            sampai <span class="font-semibold text-slate-700">{{ $books->lastItem() }}</span>
                            dari <span class="font-semibold text-slate-700">{{ $books->total() }}</span> entri
                        </p>
                        <div>
                            {{ $books->withQueryString()->links() }}
                        </div>
                    </div>
                    @endif
                </div>
            </main>
        </div>
    </div>

    <!-- Modal Form Tambah / Edit Buku (Langsung Simpan ke Database Laravel) -->
    <div id="bookModal" class="fixed inset-0 bg-slate-900/50 backdrop-blur-[1px] hidden flex items-center justify-center z-50 p-4">
        <div class="bg-white rounded-2xl w-full max-w-lg p-6 shadow-xl border border-slate-100">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3 mb-4">
                <h3 id="modalTitle" class="text-lg font-bold text-slate-800">Tambah Buku Baru</h3>
                <button type="button" onclick="closeModal()" class="text-slate-400 hover:text-slate-600 text-xl font-bold">&times;</button>
            </div>

            <form id="formBuku" action="{{ route('books.store') }}" method="POST">
                @csrf
                <div id="methodField"></div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Kode Buku</label>
                        <input type="text" name="kode_buku" id="inputKode" required class="w-full border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm focus:outline-none focus:border-teal-600" placeholder="BK-0031">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Stok Eksemplar</label>
                        <input type="number" name="stok" id="inputStok" min="0" value="5" required class="w-full border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm focus:outline-none focus:border-teal-600">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Judul Buku</label>
                        <input type="text" name="judul" id="inputJudul" required class="w-full border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm focus:outline-none focus:border-teal-600" placeholder="Masukkan judul buku">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Pengarang</label>
                        <input type="text" name="pengarang" id="inputPengarang" required class="w-full border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm focus:outline-none focus:border-teal-600" placeholder="Nama pengarang">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Penerbit</label>
                        <input type="text" name="penerbit" id="inputPenerbit" required class="w-full border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm focus:outline-none focus:border-teal-600" placeholder="Nama penerbit">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Tahun Terbit</label>
                        <input type="number" name="tahun_terbit" id="inputTahun" required class="w-full border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm focus:outline-none focus:border-teal-600" placeholder="2026">
                    </div>
                </div>

                <div class="mt-6 flex justify-end gap-2.5 pt-4 border-t border-slate-100">
                    <button type="button" onclick="closeModal()" class="px-4 py-2 text-sm font-medium text-slate-600 hover:bg-slate-100 rounded-xl transition cursor-pointer">Batal</button>
                    <button type="submit" class="px-5 py-2 text-sm font-semibold text-white bg-teal-600 hover:bg-teal-700 rounded-xl shadow-sm transition cursor-pointer">Simpan Data</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openModalTambah() {
            document.getElementById('modalTitle').innerText = 'Tambah Buku Baru';
            const form = document.getElementById('formBuku');
            form.action = "{{ route('books.store') }}";
            form.reset();
            document.getElementById('methodField').innerHTML = '';
            document.getElementById('bookModal').classList.remove('hidden');
        }

        function openModalEdit(book) {
            document.getElementById('modalTitle').innerText = 'Edit Data Buku';
            const form = document.getElementById('formBuku');
            form.action = `/books/${book.id}`;
            document.getElementById('methodField').innerHTML = '@method("PUT")';

            document.getElementById('inputKode').value = book.kode_buku || '';
            document.getElementById('inputStok').value = book.stok ?? 0;
            document.getElementById('inputJudul').value = book.judul || '';
            document.getElementById('inputPengarang').value = book.pengarang || '';
            document.getElementById('inputPenerbit').value = book.penerbit || '';
            document.getElementById('inputTahun').value = book.tahun_terbit || '';

            document.getElementById('bookModal').classList.remove('hidden');
        }

        function closeModal() {
            document.getElementById('bookModal').classList.add('hidden');
        }
    </script>
</body>
</html>