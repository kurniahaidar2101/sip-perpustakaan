<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Anggota - SIP PERPUS</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans">
    <div class="flex min-h-screen">
        <!-- Sidebar Navigation -->
        <aside class="w-64 bg-[#0f172a] text-white flex flex-col p-6 min-h-screen">
            <h2 class="text-2xl font-bold tracking-wider mb-2 text-white px-2">SIP PERPUS</h2>
            <span class="text-xs px-2 mb-6 text-indigo-400 font-semibold uppercase tracking-wider">ROLE: {{ strtoupper(session('user_role', 'SUPER ADMIN')) }}</span>
            <nav class="space-y-3 flex-1">
                <a href="{{ route('dashboard') }}" class="block px-4 py-3 rounded-lg text-gray-400 hover:text-white">Dashboard</a>
                <a href="{{ route('books.index') }}" class="block px-4 py-3 rounded-lg text-gray-400 hover:text-white">Data Buku</a>
                <a href="{{ route('members.index') }}" class="block px-4 py-3 bg-[#4f46e5] text-white rounded-xl font-medium">Data Anggota</a>
                <a href="{{ route('loans.index') }}" class="block px-4 py-3 rounded-lg text-gray-400 hover:text-white">Peminjaman</a>
            </nav>
        </aside>

        <!-- Main Content Area -->
        <div class="flex-1 flex flex-col">
            <header class="bg-white px-8 py-5 flex justify-between items-center shadow-sm">
                <h1 class="text-2xl font-bold text-gray-900">Kelola Data Anggota</h1>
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
                        <h2 class="text-lg font-bold text-gray-800">Daftar Anggota (<span id="total-members">{{ count($members) }}</span> Data)</h2>
                        <button onclick="openModalTambah()" class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold px-4 py-2 rounded-xl text-sm shadow-sm transition">+ Tambah Anggota</button>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="border-b border-gray-200 text-gray-500 text-xs font-semibold uppercase tracking-wider">
                                    <th class="py-3 px-4">NO</th>
                                    <th class="py-3 px-4">NIM</th>
                                    <th class="py-3 px-4">NAMA LENGKAP</th>
                                    <th class="py-3 px-4">JURUSAN</th>
                                    <th class="py-3 px-4">NO HP</th>
                                    <th class="py-3 px-4 text-center">AKSI</th>
                                </tr>
                            </thead>
                            <tbody id="table-members" class="divide-y divide-gray-100 text-sm">
                                @forelse($members as $index => $member)
                                <tr class="hover:bg-gray-50 transition duration-150">
                                    <td class="py-3 px-4 text-gray-500 row-no">{{ $index + 1 }}</td>
                                    <td class="py-3 px-4 font-medium text-gray-900 col-nim">{{ $member->nim }}</td>
                                    <td class="py-3 px-4 text-gray-900 font-semibold col-nama">{{ $member->nama }}</td>
                                    <td class="py-3 px-4 text-gray-600 col-jurusan">{{ $member->jurusan }}</td>
                                    <td class="py-3 px-4 text-gray-600 col-nohp">{{ $member->no_hp }}</td>
                                    <td class="py-3 px-4 text-center">
                                        <button onclick="openModalEdit(this)" class="text-indigo-600 hover:text-indigo-900 font-semibold mr-3">Edit</button>
                                        <button onclick="hapusAnggota(this)" class="text-red-600 hover:text-red-900 font-semibold">Hapus</button>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="text-center py-6 text-gray-500">Data anggota belum tersedia.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <!-- Modal Form Tambah / Edit Anggota -->
    <div id="memberModal" class="fixed inset-0 bg-gray-900 bg-opacity-50 hidden flex items-center justify-center z-50">
        <div class="bg-white rounded-2xl w-full max-w-md p-6 shadow-xl">
            <h3 id="modalTitle" class="text-xl font-bold text-gray-800 mb-4">Tambah Anggota Baru</h3>
            <form id="formAnggota" onsubmit="simpanAnggota(event)">
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">NIM</label>
                        <input type="text" id="inputNim" required class="w-full border border-gray-300 rounded-lg p-2.5 text-sm focus:ring-indigo-500 focus:border-indigo-500" placeholder="Contoh: 2023021">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
                        <input type="text" id="inputNama" required class="w-full border border-gray-300 rounded-lg p-2.5 text-sm focus:ring-indigo-500 focus:border-indigo-500" placeholder="Nama mahasiswa">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Jurusan</label>
                        <select id="inputJurusan" required class="w-full border border-gray-300 rounded-lg p-2.5 text-sm focus:ring-indigo-500 focus:border-indigo-500">
                            <option value="Teknik Informatika">Teknik Informatika</option>
                            <option value="Sistem Informasi">Sistem Informasi</option>
                            <option value="Teknik Elektro">Teknik Elektro</option>
                            <option value="Manajemen Informatika">Manajemen Informatika</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">No HP / WhatsApp</label>
                        <input type="text" id="inputNoHp" required class="w-full border border-gray-300 rounded-lg p-2.5 text-sm focus:ring-indigo-500 focus:border-indigo-500" placeholder="081234567890">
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
            document.getElementById('modalTitle').innerText = 'Tambah Anggota Baru';
            document.getElementById('formAnggota').reset();
            document.getElementById('memberModal').classList.remove('hidden');
        }

        function openModalEdit(btn) {
            selectedRow = btn.closest('tr');
            document.getElementById('modalTitle').innerText = 'Edit Data Anggota';
            document.getElementById('inputNim').value = selectedRow.querySelector('.col-nim').innerText;
            document.getElementById('inputNama').value = selectedRow.querySelector('.col-nama').innerText;
            document.getElementById('inputJurusan').value = selectedRow.querySelector('.col-jurusan').innerText;
            document.getElementById('inputNoHp').value = selectedRow.querySelector('.col-nohp').innerText;
            document.getElementById('memberModal').classList.remove('hidden');
        }

        function closeModal() {
            document.getElementById('memberModal').classList.add('hidden');
        }

        function simpanAnggota(e) {
            e.preventDefault();
            const nim = document.getElementById('inputNim').value;
            const nama = document.getElementById('inputNama').value;
            const jurusan = document.getElementById('inputJurusan').value;
            const nohp = document.getElementById('inputNoHp').value;
            const tbody = document.getElementById('table-members');

            if (selectedRow) {
                selectedRow.querySelector('.col-nim').innerText = nim;
                selectedRow.querySelector('.col-nama').innerText = nama;
                selectedRow.querySelector('.col-jurusan').innerText = jurusan;
                selectedRow.querySelector('.col-nohp').innerText = nohp;
            } else {
                const tr = document.createElement('tr');
                tr.className = "hover:bg-gray-50 transition duration-150";
                tr.innerHTML = `
                    <td class="py-3 px-4 text-gray-500 row-no">1</td>
                    <td class="py-3 px-4 font-medium text-gray-900 col-nim">${nim}</td>
                    <td class="py-3 px-4 text-gray-900 font-semibold col-nama">${nama}</td>
                    <td class="py-3 px-4 text-gray-600 col-jurusan">${jurusan}</td>
                    <td class="py-3 px-4 text-gray-600 col-nohp">${nohp}</td>
                    <td class="py-3 px-4 text-center">
                        <button onclick="openModalEdit(this)" class="text-indigo-600 hover:text-indigo-900 font-semibold mr-3">Edit</button>
                        <button onclick="hapusAnggota(this)" class="text-red-600 hover:text-red-900 font-semibold">Hapus</button>
                    </td>
                `;
                tbody.prepend(tr);
                updateNomorDanTotal();
            }
            closeModal();
        }

        function hapusAnggota(btn) {
            const tr = btn.closest('tr');
            const nama = tr.querySelector('.col-nama').innerText;
            if (confirm(`Apakah Anda yakin ingin menghapus anggota "${nama}"?`)) {
                tr.remove();
                updateNomorDanTotal();
            }
        }

        function updateNomorDanTotal() {
            const rows = document.querySelectorAll('#table-members tr');
            document.getElementById('total-members').innerText = rows.length;
            rows.forEach((row, idx) => {
                const noCol = row.querySelector('.row-no');
                if (noCol) noCol.innerText = idx + 1;
            });
        }
    </script>
</body>
</html>