<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Data Buku - SIP PERPUS</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans">
    <div class="flex min-h-screen">
        <!-- Sidebar Navigation -->
        <aside class="w-64 bg-[#0f172a] text-white flex flex-col p-6 min-h-screen">
            <h2 class="text-2xl font-bold tracking-wider mb-2 text-white px-2">SIP PERPUS</h2>
            <span class="text-xs px-2 mb-6 text-indigo-400 font-semibold uppercase tracking-wider">Role: {{ session('user_name', 'User') }}</span>
            <nav class="space-y-3 flex-1">
                <a href="{{ route('dashboard') }}" class="block px-4 py-3 rounded-lg text-gray-400 hover:text-white">Dashboard</a>
                <a href="{{ route('books.index') }}" class="block px-4 py-3 bg-[#4f46e5] text-white rounded-xl font-medium">Data Buku</a>
                @if(in_array($role ?? 'superadmin', ['superadmin']))
                <a href="{{ route('members.index') }}" class="block px-4 py-3 rounded-lg text-gray-400 hover:text-white">Data Anggota</a>
                @endif
                <a href="{{ route('loans.index') }}" class="block px-4 py-3 rounded-lg text-gray-400 hover:text-white">Peminjaman</a>
            </nav>
        </aside>

        <!-- Main Content Area -->
        <div class="flex-1 flex flex-col">
            <header class="bg-white px-8 py-5 flex justify-between items-center shadow-sm">
                <h1 class="text-2xl font-bold text-gray-900">Kelola Data Buku</h1>
                
                <!-- Form Logout Berfungsi Penuh -->
                <form action="{{ route('logout') }}" method="POST" class="m-0 p-0">
                    @csrf
                    <button type="submit" class="bg-red-500 hover:bg-red-600 text-white font-semibold px-5 py-2 rounded-xl text-sm shadow-sm transition duration-150 cursor-pointer">
                        Logout
                    </button>
                </form>
            </header>

            <main class="p-8">
                <div class="bg-white rounded-2xl shadow-sm p-6">
                    <div class="flex justify-between items-center mb-6">
                        <h2 class="text-lg font-bold text-gray-800">Daftar Buku (<span id="total-books">{{ count($books) }}</span> Data)</h2>
                        @if(in_array($role ?? 'superadmin', ['superadmin', 'staf']))
                        <button onclick="openModalTambah()" class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold px-4 py-2 rounded-xl text-sm shadow-sm transition">+ Tambah Buku</button>
                        @endif
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="border-b border-gray-200 text-gray-500 text-xs font-semibold uppercase tracking-wider">
                                    <th class="py-3 px-4">NO</th>
                                    <th class="py-3 px-4">JUDUL BUKU</th>
                                    <th class="py-3 px-4">PENGARANG</th>
                                    <th class="py-3 px-4">PENERBIT</th>
                                    <th class="py-3 px-4">TAHUN</th>
                                    @if(in_array($role ?? 'superadmin', ['superadmin', 'staf']))
                                    <th class="py-3 px-4 text-center">AKSI</th>
                                    @endif
                                </tr>
                            </thead>
                            <tbody id="table-books" class="divide-y divide-gray-100 text-sm">
                                @forelse($books as $index =>$book)
                                <tr class="hover:bg-gray-50 transition duration-150">
                                    <td class="py-3 px-4 text-gray-500 row-no">{{ $index + 1 }}</td>
                                    <td class="py-3 px-4 font-medium text-gray-900 col-judul">{{ $book->judul }}</td>
                                    <td class="py-3 px-4 text-gray-600 col-pengarang">{{ $book->pengarang }}</td>
                                    <td class="py-3 px-4 text-gray-600 col-penerbit">{{ $book->penerbit }}</td>
                                    <td class="py-3 px-4 text-gray-600 col-tahun">{{ $book->tahun_terbit }}</td>
                                    @if(in_array($role ?? 'superadmin', ['superadmin', 'staf']))
                                    <td class="py-3 px-4 text-center">
                                        <button onclick="openModalEdit(this)" class="text-indigo-600 hover:text-indigo-900 font-semibold mr-3">Edit</button>
                                        <button onclick="hapusBuku(this)" class="text-red-600 hover:text-red-900 font-semibold">Hapus</button>
                                    </td>
                                    @endif
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="text-center py-6 text-gray-500">Data buku belum tersedia.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <!-- Modal Form Tambah / Edit Buku -->
    <div id="bookModal" class="fixed inset-0 bg-gray-900 bg-opacity-50 hidden flex items-center justify-center z-50">
        <div class="bg-white rounded-2xl w-full max-w-md p-6 shadow-xl">
            <h3 id="modalTitle" class="text-xl font-bold text-gray-800 mb-4">Tambah Buku Baru</h3>
            <form id="formBuku" onsubmit="simpanBuku(event)">
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Judul Buku</label>
                        <input type="text" id="inputJudul" required class="w-full border border-gray-300 rounded-lg p-2.5 text-sm" placeholder="Masukkan judul buku">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Pengarang</label>
                        <input type="text" id="inputPengarang" required class="w-full border border-gray-300 rounded-lg p-2.5 text-sm" placeholder="Nama pengarang">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Penerbit</label>
                        <input type="text" id="inputPenerbit" required class="w-full border border-gray-300 rounded-lg p-2.5 text-sm" placeholder="Nama penerbit">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Tahun Terbit</label>
                        <input type="number" id="inputTahun" required class="w-full border border-gray-300 rounded-lg p-2.5 text-sm" placeholder="2026">
                    </div>
                </div>

                <div class="mt-6 flex justify-end space-x-3">
                    <button type="button" onclick="closeModal()" class="px-4 py-2 text-sm font-medium text-gray-600 hover:bg-gray-100 rounded-lg">Batal</button>
                    <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 rounded-lg shadow-sm">Simpan Data</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        let selectedRow = null;

        function openModalTambah() {
            selectedRow = null;
            document.getElementById('modalTitle').innerText = 'Tambah Buku Baru';
            document.getElementById('formBuku').reset();
            document.getElementById('bookModal').classList.remove('hidden');
        }

        function openModalEdit(btn) {
            selectedRow = btn.closest('tr');
            document.getElementById('modalTitle').innerText = 'Edit Data Buku';
            document.getElementById('inputJudul').value = selectedRow.querySelector('.col-judul').innerText;
            document.getElementById('inputPengarang').value = selectedRow.querySelector('.col-pengarang').innerText;
            document.getElementById('inputPenerbit').value = selectedRow.querySelector('.col-penerbit').innerText;
            document.getElementById('inputTahun').value = selectedRow.querySelector('.col-tahun').innerText;
            document.getElementById('bookModal').classList.remove('hidden');
        }

        function closeModal() {
            document.getElementById('bookModal').classList.add('hidden');
        }

        function simpanBuku(e) {
            e.preventDefault();
            const judul = document.getElementById('inputJudul').value;
            const pengarang = document.getElementById('inputPengarang').value;
            const penerbit = document.getElementById('inputPenerbit').value;
            const tahun = document.getElementById('inputTahun').value;
            const tbody = document.getElementById('table-books');

            if (selectedRow) {
                selectedRow.querySelector('.col-judul').innerText = judul;
                selectedRow.querySelector('.col-pengarang').innerText = pengarang;
                selectedRow.querySelector('.col-penerbit').innerText = penerbit;
                selectedRow.querySelector('.col-tahun').innerText = tahun;
            } else