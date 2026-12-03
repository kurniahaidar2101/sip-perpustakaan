<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Peminjaman - SIP PERPUS</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans">
    <div class="flex min-h-screen">
        <!-- Sidebar Navigation -->
        <aside class="w-64 bg-[#0f172a] text-white flex flex-col p-6 min-h-screen flex-shrink-0">
            <h2 class="text-2xl font-bold tracking-wider mb-2 text-white px-2">SIP PERPUS</h2>
            <span class="text-xs px-2 mb-6 text-indigo-400 font-semibold uppercase tracking-wider">ROLE: {{ strtoupper(session('user_role', 'SUPER ADMIN')) }}</span>
            <nav class="space-y-3 flex-1">
                <a href="{{ route('dashboard') }}" class="block px-4 py-3 rounded-lg text-gray-400 hover:text-white">Dashboard</a>
                <a href="{{ route('books.index') }}" class="block px-4 py-3 rounded-lg text-gray-400 hover:text-white">Data Buku</a>
                @if(session('user_role', 'superadmin') === 'superadmin')
                <a href="{{ route('members.index') }}" class="block px-4 py-3 rounded-lg text-gray-400 hover:text-white">Data Anggota</a>
                @endif
                <a href="{{ route('loans.index') }}" class="block px-4 py-3 bg-[#4f46e5] text-white rounded-xl font-medium">Peminjaman</a>
            </nav>
        </aside>

        <!-- Main Content Area -->
        <div class="flex-1 flex flex-col min-w-0">
            <header class="bg-white px-8 py-5 flex justify-between items-center shadow-sm">
                <h1 class="text-2xl font-bold text-gray-900">Transaksi Peminjaman</h1>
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
                        <h2 class="text-lg font-bold text-gray-800">Daftar Transaksi (<span id="total-loans">{{ count($loans) }}</span> Data)</h2>
                        <button onclick="openModalPinjam()" class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold px-4 py-2 rounded-xl text-sm shadow-sm transition">+ Pinjam Buku</button>
                    </div>

                    <!-- Wrapper Scroll Horizontal & Table Min Width -->
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse min-w-[800px]">
                            <thead>
                                <tr class="border-b border-gray-200 text-gray-500 text-xs font-semibold uppercase tracking-wider">
                                    <th class="py-3 px-4">KODE</th>
                                    <th class="py-3 px-4">PEMINJAM</th>
                                    <th class="py-3 px-4">BUKU</th>
                                    <th class="py-3 px-4">TGL PINJAM</th>
                                    <th class="py-3 px-4">TGL KEMBALI</th>
                                    <th class="py-3 px-4 text-center">STATUS</th>
                                    <th class="py-3 px-4 text-center">AKSI</th>
                                </tr>
                            </thead>
                            <tbody id="table-loans" class="divide-y divide-gray-100 text-sm">
                                @forelse($loans as $loan)
                                <tr class="hover:bg-gray-50 transition duration-150">
                                    <td class="py-3 px-4 font-medium text-indigo-600 col-kode whitespace-nowrap">{{ $loan->kode }}</td>
                                    <td class="py-3 px-4 font-semibold text-gray-900 col-peminjam whitespace-nowrap">{{ $loan->peminjam }}</td>
                                    <td class="py-3 px-4 text-gray-600 col-buku">{{ $loan->buku }}</td>
                                    <td class="py-3 px-4 text-gray-500 col-tgl-pinjam whitespace-nowrap">{{ $loan->tgl_pinjam }}</td>
                                    <td class="py-3 px-4 text-gray-500 col-tgl-kembali whitespace-nowrap">{{ $loan->tgl_kembali }}</td>
                                    <td class="py-3 px-4 text-center col-status whitespace-nowrap">
                                        <span class="px-3 py-1 text-xs font-semibold rounded-full {{ $loan->status === 'Dipinjam' ? 'bg-yellow-100 text-yellow-800' : 'bg-green-100 text-green-800' }}">
                                            {{ $loan->status }}
                                        </span>
                                    </td>
                                    <td class="py-3 px-4 text-center whitespace-nowrap">
                                        <button onclick="toggleStatus(this)" class="text-indigo-600 hover:text-indigo-900 font-semibold mr-3">Ubah Status</button>
                                        <button onclick="hapusLoan(this)" class="text-red-600 hover:text-red-900 font-semibold">Hapus</button>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="text-center py-6 text-gray-500">Data peminjaman belum tersedia.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <!-- Modal Form Tambah Peminjaman -->
    <div id="loanModal" class="fixed inset-0 bg-gray-900 bg-opacity-50 hidden flex items-center justify-center z-50">
        <div class="bg-white rounded-2xl w-full max-w-md p-6 shadow-xl">
            <h3 class="text-xl font-bold text-gray-800 mb-4">Tambah Transaksi Peminjaman</h3>
            <form id="formLoan" onsubmit="simpanLoan(event)">
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Nama Peminjam</label>
                        <input type="text" id="inputPeminjam" required class="w-full border border-gray-300 rounded-lg p-2.5 text-sm focus:ring-indigo-500 focus:border-indigo-500" placeholder="Masukkan nama mahasiswa/peminjam">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Judul Buku</label>
                        <input type="text" id="inputBuku" required class="w-full border border-gray-300 rounded-lg p-2.5 text-sm focus:ring-indigo-500 focus:border-indigo-500" placeholder="Judul buku yang dipinjam">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Pinjam</label>
                        <input type="date" id="inputTglPinjam" required class="w-full border border-gray-300 rounded-lg p-2.5 text-sm focus:ring-indigo-500 focus:border-indigo-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Kembali</label>
                        <input type="date" id="inputTglKembali" required class="w-full border border-gray-300 rounded-lg p-2.5 text-sm focus:ring-indigo-500 focus:border-indigo-500">
                    </div>
                </div>

                <div class="mt-6 flex justify-end space-x-3">
                    <button type="button" onclick="closeModal()" class="px-4 py-2 text-sm font-medium text-gray-600 hover:bg-gray-100 rounded-lg">Batal</button>
                    <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 rounded-lg shadow-sm">Simpan Peminjaman</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openModalPinjam() {
            document.getElementById('formLoan').reset();
            const today = new Date().toISOString().split('T')[0];
            document.getElementById('inputTglPinjam').value = today;
            document.getElementById('loanModal').classList.remove('hidden');
        }

        function closeModal() {
            document.getElementById('loanModal').classList.add('hidden');
        }

        function simpanLoan(e) {
            e.preventDefault();
            const peminjam = document.getElementById('inputPeminjam').value;
            const buku = document.getElementById('inputBuku').value;
            const tglPinjam = document.getElementById('inputTglPinjam').value;
            const tglKembali = document.getElementById('inputTglKembali').value;
            const tbody = document.getElementById('table-loans');

            const totalRows = tbody.querySelectorAll('tr').length + 1;
            const kode = 'TRX-2026' + String(totalRows).padStart(3, '0');

            const tr = document.createElement('tr');
            tr.className = "hover:bg-gray-50 transition duration-150";
            tr.innerHTML = `
                <td class="py-3 px-4 font-medium text-indigo-600 col-kode whitespace-nowrap">${kode}</td>
                <td class="py-3 px-4 font-semibold text-gray-900 col-peminjam whitespace-nowrap">${peminjam}</td>
                <td class="py-3 px-4 text-gray-600 col-buku">${buku}</td>
                <td class="py-3 px-4 text-gray-500 col-tgl-pinjam whitespace-nowrap">${tglPinjam}</td>
                <td class="py-3 px-4 text-gray-500 col-tgl-kembali whitespace-nowrap">${tglKembali}</td>
                <td class="py-3 px-4 text-center col-status whitespace-nowrap">
                    <span class="px-3 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-800">
                        Dipinjam
                    </span>
                </td>
                <td class="py-3 px-4 text-center whitespace-nowrap">
                    <button onclick="toggleStatus(this)" class="text-indigo-600 hover:text-indigo-900 font-semibold mr-3">Ubah Status</button>
                    <button onclick="hapusLoan(this)" class="text-red-600 hover:text-red-900 font-semibold">Hapus</button>
                </td>
            `;
            tbody.prepend(tr);
            updateTotal();
            closeModal();
        }

        function toggleStatus(btn) {
            const tr = btn.closest('tr');
            const statusTd = tr.querySelector('.col-status');
            const currentBadge = statusTd.querySelector('span');

            if (currentBadge.innerText.trim() === 'Dipinjam') {
                statusTd.innerHTML = '<span class="px-3 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">Kembali</span>';
            } else {
                statusTd.innerHTML = '<span class="px-3 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-800">Dipinjam</span>';
            }
        }

        function hapusLoan(btn) {
            const tr = btn.closest('tr');
            const kode = tr.querySelector('.col-kode').innerText;
            if (confirm(`Hapus transaksi peminjaman ${kode}?`)) {
                tr.remove();
                updateTotal();
            }
        }

        function updateTotal() {
            const rows = document.querySelectorAll('#table-loans tr');
            document.getElementById('total-loans').innerText = rows.length;
        }
    </script>
</body>
</html>