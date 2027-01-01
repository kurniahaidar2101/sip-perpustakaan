<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Sirkulasi Peminjaman - SIP PERPUS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-[#faf8f4] text-slate-800 antialiased">
    @php
        $currentRole = strtolower((string) ($role ?? session('user_role', 'admin')));
        $canManage = in_array($currentRole, ['admin', 'superadmin', 'staf']);
        $totalAll = $totalTransaksi ?? (method_exists($loans, 'total') ? $loans->total() : count($loans));
        $dipinjamCount = $totalDipinjam ?? collect(method_exists($loans, 'items') ? $loans->items() : $loans)->where('status', 'Dipinjam')->count();
        $kembaliCount = $totalKembali ?? collect(method_exists($loans, 'items') ? $loans->items() : $loans)->where('status', 'Kembali')->count();

        $bookOptions = [
            'Pemrograman Web dengan Laravel',
            'Belajar Database MySQL',
            'Algoritma & Struktur Data',
            'Dasar-Dasar Python untuk Pemula',
            'Rekayasa Perangkat Lunak',
            'Jaringan Komputer Modern',
            'Kecerdasan Buatan (AI)',
            'Desain UI/UX dengan Figma',
            'Keamanan Informasi & Siber',
            'Sistem Operasi Konsep & Praktik',
            'Pengembangan Mobile Flutter',
            'Cloud Computing & DevOps',
            'Data Science dengan Python',
            'Internet of Things (IoT) Praktis',
            'Manajemen Proyek TI',
        ];
    @endphp

    <div id="toastContainer" class="fixed top-5 right-5 z-[60] space-y-2.5 max-w-sm w-full pointer-events-none"></div>

    <div class="flex min-h-screen">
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
                                Role: {{ strtoupper($currentRole) }}
                            </span>
                        </div>
                    </div>
                </div>

                <nav class="p-4 space-y-1.5">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-medium text-slate-400 hover:bg-slate-800/70 hover:text-white transition">
                        Dashboard
                    </a>
                    <a href="{{ route('books.index') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-medium text-slate-400 hover:bg-slate-800/70 hover:text-white transition">
                        Data Buku
                    </a>
                    @if(in_array($currentRole, ['admin', 'superadmin', 'staf']))
                    <a href="{{ route('members.index') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-medium text-slate-400 hover:bg-slate-800/70 hover:text-white transition">
                        Data Anggota
                    </a>
                    @endif
                    <a href="{{ route('loans.index') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-semibold bg-teal-600 text-white shadow-sm">
                        Peminjaman
                    </a>
                    <a href="{{ route('home') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-medium text-slate-400 hover:bg-slate-800/70 hover:text-white transition">
                        Lihat Portal Publik
                    </a>
                </nav>
            </div>

            <div class="p-4 border-t border-slate-800 text-[11px] text-slate-500 text-center">
                &copy; {{ date('Y') }} SIP PERPUS
            </div>
        </aside>

        <div class="flex-1 flex flex-col min-w-0">
            <header class="bg-white border-b border-stone-200/80 px-8 py-4 flex flex-wrap items-center justify-between gap-4 sticky top-0 z-10">
                <div>
                    <h1 class="text-xl font-bold text-slate-900">Sirkulasi Peminjaman</h1>
                </div>

                <div class="flex items-center gap-2.5">
                    <button type="button" onclick="toggleNotifDrawer()" class="px-3.5 py-2 rounded-xl border border-stone-200 bg-stone-50 hover:bg-stone-100 text-xs font-semibold text-slate-700 flex items-center gap-2 transition cursor-pointer">
                        <span>Notifikasi</span>
                        <span id="unreadBadge" class="px-2 py-0.5 rounded-full text-[11px] font-bold bg-amber-600 text-white">2</span>
                    </button>

                    <button type="button" onclick="openModalPinjam()" class="bg-teal-700 hover:bg-teal-800 text-white font-semibold px-4 py-2 rounded-xl text-sm shadow-sm transition cursor-pointer">
                        + Pinjam Cepat
                    </button>

                    <form action="{{ route('logout') }}" method="POST" class="m-0">
                        @csrf
                        <button type="submit" class="bg-rose-500 hover:bg-rose-600 text-white font-semibold px-3.5 py-2 rounded-xl text-sm transition cursor-pointer">
                            Logout
                        </button>
                    </form>
                </div>
            </header>

            <main class="p-8 space-y-6">
                <div class="bg-amber-50/90 border border-amber-200/90 rounded-2xl px-4 py-3 flex flex-wrap items-center justify-between gap-2 text-xs text-amber-900">
                    <div>
                        <strong>Peringatan:</strong> Masa pinjam 7 hari. Notifikasi pinjam/kembali &amp; peringatan staf dapat diteruskan ke <strong>WhatsApp &amp; Email</strong> peminjam.
                    </div>
                    <button type="button" onclick="toggleNotifDrawer()" class="font-semibold text-amber-800 underline hover:text-amber-950 cursor-pointer">
                        Lihat Notifikasi Masuk
                    </button>
                </div>

                <div id="notifDrawer" class="bg-white rounded-2xl border border-stone-200/80 p-4 shadow-2xs space-y-3">
                    <div class="flex items-center justify-between gap-2 border-b border-stone-100 pb-2.5">
                        <h2 class="text-xs font-bold uppercase tracking-wider text-slate-700">Notifikasi Masuk (Peminjam &amp; Staf)</h2>
                        <div class="flex items-center gap-2">
                            <button type="button" onclick="markAllNotifRead()" class="text-xs font-semibold text-teal-700 hover:underline cursor-pointer">Tandai Dibaca</button>
                            <span class="text-slate-300">|</span>
                            <button type="button" onclick="clearNotifications()" class="text-xs font-semibold text-slate-500 hover:underline cursor-pointer">Bersihkan</button>
                        </div>
                    </div>

                    <div id="notificationFeed" class="grid grid-cols-1 md:grid-cols-2 gap-2.5">
                        <div class="notif-item unread p-3 rounded-xl border border-amber-200 bg-amber-50/60 text-xs space-y-0.5" data-read="0">
                            <span class="inline-block px-2 py-0.5 rounded font-bold bg-amber-200/80 text-amber-900 text-[10px]">KE STAF PERPUSTAKAAN</span>
                            <p class="font-semibold text-slate-800 pt-0.5">Pengingat Sirkulasi: Ahmad Fauzi (TRX-2026001)</p>
                            <p class="text-slate-600">Buku <em>Pemrograman Web dengan Laravel</em> sedang dipinjam.</p>
                        </div>

                        <div class="notif-item unread p-3 rounded-xl border border-teal-200 bg-teal-50/50 text-xs space-y-0.5" data-read="0">
                            <span class="inline-block px-2 py-0.5 rounded font-bold bg-teal-200/80 text-teal-900 text-[10px]">KE PEMINJAM • WA &amp; EMAIL</span>
                            <p class="font-semibold text-slate-800 pt-0.5">Konfirmasi Kembali: Siti Nurhaliza (TRX-2026002)</p>
                            <p class="text-slate-600">Buku <em>Belajar Database MySQL</em> sudah tercatat kembali.</p>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    <div class="bg-white rounded-2xl border border-stone-200/80 p-4 shadow-2xs">
                        <div class="flex items-center gap-2 text-xs font-medium text-slate-500 mb-1.5">
                            <span class="text-teal-700 font-bold">■</span>
                            <span>Total Transaksi</span>
                        </div>
                        <div class="text-2xl font-bold text-slate-900">
                            {{ $totalAll }} <span class="text-sm font-medium text-slate-500">Data</span>
                        </div>
                    </div>

                    <div class="bg-white rounded-2xl border border-stone-200/80 p-4 shadow-2xs">
                        <div class="flex items-center gap-2 text-xs font-medium text-slate-500 mb-1.5">
                            <span class="text-amber-500 font-bold">■</span>
                            <span>Sedang Dipinjam</span>
                        </div>
                        <div class="text-2xl font-bold text-amber-600">
                            <span id="countDipinjam">{{ $dipinjamCount }}</span> <span class="text-sm font-medium text-slate-500">Buku</span>
                        </div>
                    </div>

                    <div class="bg-white rounded-2xl border border-stone-200/80 p-4 shadow-2xs">
                        <div class="flex items-center gap-2 text-xs font-medium text-slate-500 mb-1.5">
                            <span class="text-emerald-600 font-bold">■</span>
                            <span>Sudah Kembali</span>
                        </div>
                        <div class="text-2xl font-bold text-emerald-700">
                            <span id="countKembali">{{ $kembaliCount }}</span> <span class="text-sm font-medium text-slate-500">Buku</span>
                        </div>
                    </div>

                    <div class="bg-white rounded-2xl border border-stone-200/80 p-4 shadow-2xs">
                        <div class="flex items-center gap-2 text-xs font-medium text-slate-500 mb-1.5">
                            <span class="text-slate-600 font-bold">■</span>
                            <span>Tampilan Halaman</span>
                        </div>
                        <div class="text-2xl font-bold text-slate-900">
                            10 <span class="text-sm font-medium text-slate-500">Data / Slide</span>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-2xl border border-stone-200/80 p-4 shadow-2xs">
                    <form id="filterForm" action="{{ route('loans.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-12 gap-3 items-end">
                        <div class="md:col-span-6">
                            <label class="block text-xs font-semibold text-slate-600 mb-1">Cari Kode / Peminjam / Judul Buku</label>
                            <input type="text" id="filterSearch" name="search" value="{{ request('search') }}" placeholder="Contoh: TRX-2026001, Ahmad, Laravel..."
                                class="w-full bg-stone-50 border border-stone-200 rounded-xl px-3.5 py-2 text-sm focus:outline-none focus:border-teal-600">
                        </div>
                        <div class="md:col-span-3">
                            <label class="block text-xs font-semibold text-slate-600 mb-1">Status</label>
                            <select id="filterStatus" name="status" class="w-full bg-stone-50 border border-stone-200 rounded-xl px-3 py-2 text-sm focus:outline-none focus:border-teal-600">
                                <option value="">Semua Status</option>
                                <option value="Dipinjam" {{ request('status') == 'Dipinjam' ? 'selected' : '' }}>Dipinjam</option>
                                <option value="Kembali" {{ request('status') == 'Kembali' ? 'selected' : '' }}>Kembali</option>
                            </select>
                        </div>
                        <div class="md:col-span-3 flex gap-2">
                            <button type="submit" class="flex-1 bg-teal-700 hover:bg-teal-800 text-white font-semibold py-2 px-4 rounded-xl text-sm transition cursor-pointer">
                                Filter
                            </button>
                            <a href="{{ route('loans.index') }}" onclick="resetFilterForm(event)" class="px-3.5 py-2 bg-stone-100 hover:bg-stone-200 text-slate-700 font-semibold rounded-xl text-sm transition text-center">
                                Reset
                            </a>
                        </div>
                    </form>
                </div>

                <div class="bg-white rounded-2xl border border-stone-200/80 shadow-2xs overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-stone-50/90 border-b border-stone-200/80 text-slate-600 text-xs font-semibold">
                                    <th class="py-3.5 px-4 w-14 text-center">No</th>
                                    <th class="py-3.5 px-4">Kode</th>
                                    <th class="py-3.5 px-4">Peminjam</th>
                                    <th class="py-3.5 px-4">Buku</th>
                                    <th class="py-3.5 px-4 text-center">Tgl Pinjam</th>
                                    <th class="py-3.5 px-4 text-center">Tgl Kembali</th>
                                    <th class="py-3.5 px-4 text-center">Status</th>
                                    <th class="py-3.5 px-4 text-center w-52">Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="table-loans" class="divide-y divide-stone-100 text-sm">
                                @forelse($loans as $index => $loan)
                                @php
                                    $noUrut = method_exists($loans, 'firstItem') ? $loans->firstItem() + $index : $index + 1;
                                    $isDipinjam = ($loan->status ?? '') === 'Dipinjam';
                                    $defaultPhone = '0812' . str_pad((string) (10000000 + (($index + 1) * 1379) % 89999999), 8, '0', STR_PAD_LEFT);
                                    $defaultEmail = strtolower(preg_replace('/[^a-zA-Z0-9]/', '.', (string) ($loan->peminjam ?? 'mahasiswa'))) . '@mhs.ac.id';
                                @endphp
                                <tr
                                    class="hover:bg-stone-50/80 transition duration-150"
                                    data-phone="{{ $loan->no_hp ?? $defaultPhone }}"
                                    data-email="{{ $loan->email ?? $defaultEmail }}"
                                >
                                    <td class="py-3.5 px-4 text-center text-slate-500 font-medium">
                                        {{ $noUrut }}
                                    </td>
                                    <td class="py-3.5 px-4 font-semibold text-teal-700 whitespace-nowrap col-kode">
                                        {{ $loan->kode }}
                                    </td>
                                    <td class="py-3.5 px-4 font-medium text-slate-900 col-peminjam">
                                        {{ $loan->peminjam }}
                                    </td>
                                    <td class="py-3.5 px-4 text-slate-600 col-buku">
                                        {{ $loan->buku }}
                                    </td>
                                    <td class="py-3.5 px-4 text-center text-slate-600 whitespace-nowrap col-pinjam">
                                        {{ $loan->tgl_pinjam }}
                                    </td>
                                    <td class="py-3.5 px-4 text-center text-slate-600 whitespace-nowrap col-kembali">
                                        {{ $loan->tgl_kembali }}
                                    </td>
                                    <td class="py-3.5 px-4 text-center col-status">
                                        @if($isDipinjam)
                                            <span class="inline-block px-2.5 py-1 text-xs font-semibold bg-amber-50 text-amber-700 border border-amber-200/80 rounded-full">
                                                Dipinjam
                                            </span>
                                        @else
                                            <span class="inline-block px-2.5 py-1 text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200/80 rounded-full">
                                                Kembali
                                            </span>
                                        @endif
                                    </td>
                                    <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                        @if($isDipinjam)
                                            <button type="button" onclick="openReturnWarning(this)" class="px-2.5 py-1 text-xs font-semibold text-emerald-700 bg-emerald-50 hover:bg-emerald-100 border border-emerald-200 rounded-lg mr-1 transition cursor-pointer">
                                                Kembalikan
                                            </button>
                                        @else
                                            <button type="button" onclick="openBorrowAgainWarning(this)" class="px-2.5 py-1 text-xs font-semibold text-teal-700 bg-teal-50 hover:bg-teal-100 border border-teal-200 rounded-lg mr-1 transition cursor-pointer">
                                                Pinjam Lagi
                                            </button>
                                        @endif

                                        @if($canManage)
                                            <button type="button" onclick="openStaffAlertModal(this)" class="px-2.5 py-1 text-xs font-semibold text-amber-800 bg-amber-50 hover:bg-amber-100 border border-amber-200 rounded-lg mr-1 transition cursor-pointer">
                                                Peringatan
                                            </button>
                                            <button type="button" onclick="hapusTrx(this)" class="px-2 py-1 text-xs font-semibold text-rose-600 bg-rose-50 hover:bg-rose-100 rounded-lg transition cursor-pointer">
                                                Hapus
                                            </button>
                                        @endif
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="8" class="text-center py-10 text-slate-400">Data transaksi tidak ditemukan.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    @if(method_exists($loans, 'hasPages'))
                    <div class="px-6 py-4 bg-white border-t border-stone-100 flex flex-col sm:flex-row items-center justify-between gap-4">
                        <p class="text-xs text-slate-500">
                            Menampilkan {{ $loans->firstItem() ?? 0 }}-{{ $loans->lastItem() ?? 0 }} dari {{ $loans->total() }} transaksi
                        </p>
                        @if($loans->hasPages())
                        <div>
                            {{ $loans->withQueryString()->links() }}
                        </div>
                        @endif
                    </div>
                    @endif
                </div>
            </main>
        </div>
    </div>

    <div id="pinjamModal" class="fixed inset-0 bg-slate-900/50 hidden flex items-center justify-center z-50 p-4">
        <div class="bg-white rounded-2xl w-full max-w-md p-6 shadow-xl border border-stone-200">
            <h3 class="text-lg font-bold text-slate-800 mb-3">Pinjam Buku Cepat</h3>
            <form id="formPinjam" onsubmit="tambahTrx(event)">
                <div class="space-y-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Peminjam</label>
                        <input type="text" id="inputPeminjam" value="{{ $currentRole === 'mahasiswa' ? session('user_name', 'Mahasiswa Anggota') : '' }}" required class="w-full border border-stone-300 rounded-xl p-2.5 text-sm" placeholder="Nama mahasiswa">
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1">No. WhatsApp</label>
                            <input type="text" id="inputPhone" placeholder="081234567890" class="w-full border border-stone-300 rounded-xl p-2.5 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1">Email Peminjam</label>
                            <input type="email" id="inputEmail" placeholder="email@contoh.com" class="w-full border border-stone-300 rounded-xl p-2.5 text-sm">
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Pilih Buku</label>
                        <select id="inputBukuTrx" required class="w-full border border-stone-300 rounded-xl p-2.5 text-sm bg-white">
                            @foreach($bookOptions as $title)
                                <option value="{{ $title }}">{{ $title }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1">Tgl Pinjam</label>
                            <input type="date" id="inputTglPinjam" value="2026-12-08" onchange="syncDueDate()" required class="w-full border border-stone-300 rounded-xl p-2.5 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1">Tgl Kembali (+7 hari)</label>
                            <input type="date" id="inputTglKembali" value="2026-12-15" required class="w-full border border-stone-300 rounded-xl p-2.5 text-sm">
                        </div>
                    </div>
                </div>
                <div class="mt-5 flex justify-end gap-2">
                    <button type="button" onclick="closeModalPinjam()" class="px-4 py-2 text-sm font-medium text-slate-600 hover:bg-stone-100 rounded-xl cursor-pointer">Batal</button>
                    <button type="submit" class="px-4 py-2 text-sm font-semibold text-white bg-teal-700 hover:bg-teal-800 rounded-xl cursor-pointer">Simpan &amp; Kirim Notif</button>
                </div>
            </form>
        </div>
    </div>

    <div id="warningModal" class="fixed inset-0 bg-slate-900/50 hidden flex items-center justify-center z-50 p-4">
        <div class="bg-white rounded-2xl w-full max-w-md p-6 shadow-xl border border-stone-200">
            <h3 id="warningTitle" class="text-lg font-bold text-slate-800 mb-2">Konfirmasi Sirkulasi</h3>
            <p id="warningMessage" class="text-sm text-slate-600 leading-relaxed mb-5"></p>
            <div class="flex justify-end gap-2">
                <button type="button" onclick="closeWarningModal()" class="px-4 py-2 text-sm font-medium text-slate-600 hover:bg-stone-100 rounded-xl cursor-pointer">Batal</button>
                <button type="button" id="confirmWarningBtn" class="px-4 py-2 text-sm font-semibold text-white bg-emerald-700 hover:bg-emerald-800 rounded-xl cursor-pointer">Konfirmasi</button>
            </div>
        </div>
    </div>

    <div id="staffAlertModal" class="fixed inset-0 bg-slate-900/50 hidden flex items-center justify-center z-50 p-4">
        <div class="bg-white rounded-2xl w-full max-w-md p-6 shadow-xl border border-stone-200">
            <h3 class="text-lg font-bold text-slate-800 mb-1">Kirim Peringatan ke Peminjam</h3>
            <p id="alertTargetInfo" class="text-xs text-slate-500 mb-3"></p>
            <form id="formStaffAlert" onsubmit="submitStaffAlert(event)" class="space-y-3">
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">No. WhatsApp</label>
                        <input type="text" id="alertPhone" required class="w-full border border-stone-300 rounded-xl p-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Email Peminjam</label>
                        <input type="email" id="alertEmail" required class="w-full border border-stone-300 rounded-xl p-2 text-sm">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Saluran Pengiriman</label>
                    <select id="alertChannel" class="w-full border border-stone-300 rounded-xl p-2 text-sm bg-white">
                        <option value="both">WhatsApp &amp; Email</option>
                        <option value="wa">WhatsApp Saja</option>
                        <option value="email">Email Saja</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Pesan Peringatan Staf</label>
                    <textarea id="alertNote" rows="2" placeholder="Contoh: Mohon segera mengembalikan buku sesuai jadwal." class="w-full border border-stone-300 rounded-xl p-2 text-sm"></textarea>
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" onclick="closeStaffAlertModal()" class="px-4 py-2 text-sm font-medium text-slate-600 hover:bg-stone-100 rounded-xl cursor-pointer">Batal</button>
                    <button type="submit" class="px-4 py-2 text-sm font-semibold text-white bg-amber-600 hover:bg-amber-700 rounded-xl cursor-pointer">Kirim Peringatan</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const canManageRole = {{ $canManage ? 'true' : 'false' }};
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
        let targetRowForAction = null;
        let pendingActionType = null;
        let alertRowTarget = null;

        function toggleNotifDrawer() {
            document.getElementById('notifDrawer')?.classList.toggle('hidden');
        }

        function syncDueDate() {
            const startInput = document.getElementById('inputTglPinjam');
            const dueInput = document.getElementById('inputTglKembali');
            if (!startInput || !dueInput || !startInput.value) return;
            const d = new Date(startInput.value + 'T00:00:00');
            if (Number.isNaN(d.getTime())) return;
            d.setDate(d.getDate() + 7);
            dueInput.value = d.toISOString().slice(0, 10);
        }

        function updateUnreadCounter() {
            const count = document.querySelectorAll('#notificationFeed .notif-item.unread').length;
            const badge = document.getElementById('unreadBadge');
            if (!badge) return;
            badge.textContent = String(count);
            badge.className = count > 0
                ? 'px-2 py-0.5 rounded-full text-[11px] font-bold bg-amber-600 text-white'
                : 'px-2 py-0.5 rounded-full text-[11px] font-bold bg-emerald-100 text-emerald-800';
        }

        function pushToast(title, subtitle, tone = 'amber') {
            const container = document.getElementById('toastContainer');
            if (!container) return;
            const colors = tone === 'emerald'
                ? 'bg-emerald-900 text-white border-emerald-700'
                : 'bg-slate-900 text-white border-amber-500/60';
            const toast = document.createElement('div');
            toast.className = `pointer-events-auto rounded-2xl border p-3.5 shadow-xl text-xs ${colors}`;
            toast.innerHTML = `<p class="font-bold text-sm">${title}</p><p class="text-slate-200 mt-0.5">${subtitle}</p>`;
            container.prepend(toast);
            setTimeout(() => toast.remove(), 5000);
        }

        function sendExternalNotification(payload) {
            fetch("{{ route('loans.notify') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                },
                body: JSON.stringify(payload),
            })
            .then(res => res.json())
            .then(data => {
                const via = (data.sent_to && data.sent_to.length) ? data.sent_to.join(' & ') : 'Aplikasi';
                const errText = (data.errors && data.errors.length) ? ` (${data.errors.join(', ')})` : '';
                pushToast(
                    payload.type === 'warning' ? 'Peringatan Staf' : 'Status Notifikasi',
                    `${payload.peminjam} (${payload.kode}) → ${via}${errText}`,
                    (data.errors && data.errors.length) ? 'amber' : (payload.type === 'return' ? 'emerald' : 'amber')
                );
            })
            .catch(() => {
                pushToast('Notifikasi Dicatat', `${payload.peminjam} (${payload.kode}) masuk ke feed aplikasi.`, 'amber');
            });
        }

        function addDualNotification(kode, peminjam, buku, type, extra = {}) {
            const feed = document.getElementById('notificationFeed');
            if (!feed) return;

            const isReturn = type === 'return';
            const isWarning = type === 'warning';

            const card1 = document.createElement('div');
            card1.className = 'notif-item unread p-3 rounded-xl border border-teal-200 bg-teal-50/50 text-xs space-y-0.5';
            card1.dataset.read = '0';
            card1.innerHTML = `
                <span class="inline-block px-2 py-0.5 rounded font-bold bg-teal-200/80 text-teal-900 text-[10px]">KE PEMINJAM • WA &amp; EMAIL</span>
                <p class="font-semibold text-slate-800 pt-0.5">${isWarning ? 'Peringatan dari Staf' : (isReturn ? 'Pengembalian Tercatat' : 'Peringatan Pinjam Buku')} (${kode})</p>
                <p class="text-slate-600">${peminjam} — <em>${buku}</em>${extra.note ? ' • "' + extra.note + '"' : ''}</p>
            `;

            const card2 = document.createElement('div');
            card2.className = 'notif-item unread p-3 rounded-xl border border-amber-200 bg-amber-50/60 text-xs space-y-0.5';
            card2.dataset.read = '0';
            card2.innerHTML = `
                <span class="inline-block px-2 py-0.5 rounded font-bold bg-amber-200/80 text-amber-900 text-[10px]">KE STAF PERPUSTAKAAN</span>
                <p class="font-semibold text-slate-800 pt-0.5">${isWarning ? 'Staf Mengirim Peringatan' : (isReturn ? 'Buku Dikembalikan' : 'Pinjaman Baru Masuk')} (${kode})</p>
                <p class="text-slate-600">${peminjam} — <em>${buku}</em></p>
            `;

            feed.prepend(card2);
            feed.prepend(card1);
            updateUnreadCounter();

            sendExternalNotification({
                kode,
                peminjam,
                buku,
                tgl_kembali: extra.tgl_kembali || '',
                channel: extra.channel || 'both',
                email: extra.email || '',
                phone: extra.phone || '',
                type,
                custom_note: extra.note || '',
            });
        }

        function markAllNotifRead() {
            document.querySelectorAll('#notificationFeed .notif-item').forEach(el => {
                el.classList.remove('unread');
                el.dataset.read = '1';
            });
            updateUnreadCounter();
        }

        function clearNotifications() {
            const feed = document.getElementById('notificationFeed');
            if (feed) feed.innerHTML = '';
            updateUnreadCounter();
        }

        function resetFilterForm(e) {
            e.preventDefault();
            document.getElementById('filterSearch').value = '';
            document.getElementById('filterStatus').value = '';
            window.location.href = "{{ route('loans.index') }}";
        }

        function openModalPinjam() {
            document.getElementById('formPinjam').reset();
            @if($currentRole === 'mahasiswa')
                document.getElementById('inputPeminjam').value = @json(session('user_name', 'Mahasiswa Anggota'));
            @endif
            document.getElementById('inputTglPinjam').value = '2026-12-08';
            syncDueDate();
            document.getElementById('pinjamModal').classList.remove('hidden');
        }

        function closeModalPinjam() {
            document.getElementById('pinjamModal').classList.add('hidden');
        }

        function openReturnWarning(btn) {
            targetRowForAction = btn.closest('tr');
            pendingActionType = 'return';
            const kode = targetRowForAction.querySelector('.col-kode').innerText.trim();
            const peminjam = targetRowForAction.querySelector('.col-peminjam').innerText.trim();
            const buku = targetRowForAction.querySelector('.col-buku').innerText.trim();

            document.getElementById('warningTitle').innerText = 'Konfirmasi Pengembalian';
            document.getElementById('warningMessage').innerHTML =
                `Tandai <strong>${buku}</strong> (${kode}) atas nama <strong>${peminjam}</strong> sebagai <strong>Kembali</strong> dan kirim notifikasi ke peminjam (WA/Email) &amp; staf?`;
            document.getElementById('warningModal').classList.remove('hidden');
        }

        function openBorrowAgainWarning(btn) {
            targetRowForAction = btn.closest('tr');
            pendingActionType = 'borrow';
            const kode = targetRowForAction.querySelector('.col-kode').innerText.trim();
            const peminjam = targetRowForAction.querySelector('.col-peminjam').innerText.trim();
            const buku = targetRowForAction.querySelector('.col-buku').innerText.trim();

            document.getElementById('warningTitle').innerText = 'Konfirmasi Pinjam Lagi';
            document.getElementById('warningMessage').innerHTML =
                `Pinjam kembali <strong>${buku}</strong> (${kode}) untuk <strong>${peminjam}</strong> dan kirim notifikasi ke peminjam (WA/Email) &amp; staf?`;
            document.getElementById('warningModal').classList.remove('hidden');
        }

        function closeWarningModal() {
            document.getElementById('warningModal').classList.add('hidden');
            targetRowForAction = null;
            pendingActionType = null;
        }

        function openStaffAlertModal(btn) {
            alertRowTarget = btn.closest('tr');
            const kode = alertRowTarget.querySelector('.col-kode').innerText.trim();
            const peminjam = alertRowTarget.querySelector('.col-peminjam').innerText.trim();
            const buku = alertRowTarget.querySelector('.col-buku').innerText.trim();

            document.getElementById('alertTargetInfo').innerText = `${kode} • ${peminjam} — ${buku}`;
            document.getElementById('alertPhone').value = alertRowTarget.dataset.phone || '';
            document.getElementById('alertEmail').value = alertRowTarget.dataset.email || '';
            document.getElementById('alertChannel').value = 'both';
            document.getElementById('alertNote').value = '';
            document.getElementById('staffAlertModal').classList.remove('hidden');
        }

        function closeStaffAlertModal() {
            document.getElementById('staffAlertModal').classList.add('hidden');
            alertRowTarget = null;
        }

        function submitStaffAlert(e) {
            e.preventDefault();
            if (!alertRowTarget) return;

            const kode = alertRowTarget.querySelector('.col-kode').innerText.trim();
            const peminjam = alertRowTarget.querySelector('.col-peminjam').innerText.trim();
            const buku = alertRowTarget.querySelector('.col-buku').innerText.trim();
            const tglKembali = alertRowTarget.querySelector('.col-kembali').innerText.trim();
            const phone = document.getElementById('alertPhone').value.trim();
            const email = document.getElementById('alertEmail').value.trim();
            const channel = document.getElementById('alertChannel').value;
            const note = document.getElementById('alertNote').value.trim();

            alertRowTarget.dataset.phone = phone;
            alertRowTarget.dataset.email = email;

            addDualNotification(kode, peminjam, buku, 'warning', {
                phone,
                email,
                channel,
                note,
                tgl_kembali: tglKembali,
            });
            closeStaffAlertModal();
        }

        document.getElementById('confirmWarningBtn').addEventListener('click', function () {
            if (!targetRowForAction || !pendingActionType) return;
            const tr = targetRowForAction;
            const kode = tr.querySelector('.col-kode').innerText.trim();
            const peminjam = tr.querySelector('.col-peminjam').innerText.trim();
            const buku = tr.querySelector('.col-buku').innerText.trim();
            const tglKembali = tr.querySelector('.col-kembali').innerText.trim();
            const phone = tr.dataset.phone || '';
            const email = tr.dataset.email || '';
            const statusCell = tr.querySelector('.col-status');
            const actionCell = tr.lastElementChild;
            const staffBtnsHtml = canManageRole
                ? `<button type="button" onclick="openStaffAlertModal(this)" class="px-2.5 py-1 text-xs font-semibold text-amber-800 bg-amber-50 hover:bg-amber-100 border border-amber-200 rounded-lg mr-1 transition cursor-pointer">Peringatan</button>
                   <button type="button" onclick="hapusTrx(this)" class="px-2 py-1 text-xs font-semibold text-rose-600 bg-rose-50 hover:bg-rose-100 rounded-lg transition cursor-pointer">Hapus</button>`
                : '';

            if (pendingActionType === 'return') {
                statusCell.innerHTML = '<span class="inline-block px-2.5 py-1 text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200/80 rounded-full">Kembali</span>';
                actionCell.innerHTML = `
                    <button type="button" onclick="openBorrowAgainWarning(this)" class="px-2.5 py-1 text-xs font-semibold text-teal-700 bg-teal-50 hover:bg-teal-100 border border-teal-200 rounded-lg mr-1 transition cursor-pointer">Pinjam Lagi</button>
                    ${staffBtnsHtml}
                `;
                addDualNotification(kode, peminjam, buku, 'return', { phone, email, tgl_kembali: tglKembali });
            } else {
                statusCell.innerHTML = '<span class="inline-block px-2.5 py-1 text-xs font-semibold bg-amber-50 text-amber-700 border border-amber-200/80 rounded-full">Dipinjam</span>';
                actionCell.innerHTML = `
                    <button type="button" onclick="openReturnWarning(this)" class="px-2.5 py-1 text-xs font-semibold text-emerald-700 bg-emerald-50 hover:bg-emerald-100 border border-emerald-200 rounded-lg mr-1 transition cursor-pointer">Kembalikan</button>
                    ${staffBtnsHtml}
                `;
                addDualNotification(kode, peminjam, buku, 'borrow', { phone, email, tgl_kembali: tglKembali });
            }

            closeWarningModal();
        });

        function hapusTrx(btn) {
            if (confirm('Yakin ingin menghapus transaksi ini?')) {
                btn.closest('tr').remove();
            }
        }

        function tambahTrx(e) {
            e.preventDefault();
            const peminjam = document.getElementById('inputPeminjam').value.trim();
            const phone = document.getElementById('inputPhone').value.trim();
            const email = document.getElementById('inputEmail').value.trim();
            const buku = document.getElementById('inputBukuTrx').value.trim();
            const tglPinjam = document.getElementById('inputTglPinjam').value;
            const tglKembali = document.getElementById('inputTglKembali').value;

            const tbody = document.getElementById('table-loans');
            const nextNo = tbody.querySelectorAll('tr').length + 1;
            const kodeBaru = 'TRX-2026' + String(100 + nextNo);
            const staffBtnsHtml = canManageRole
                ? `<button type="button" onclick="openStaffAlertModal(this)" class="px-2.5 py-1 text-xs font-semibold text-amber-800 bg-amber-50 hover:bg-amber-100 border border-amber-200 rounded-lg mr-1 transition cursor-pointer">Peringatan</button>
                   <button type="button" onclick="hapusTrx(this)" class="px-2 py-1 text-xs font-semibold text-rose-600 bg-rose-50 hover:bg-rose-100 rounded-lg transition cursor-pointer">Hapus</button>`
                : '';

            const tr = document.createElement('tr');
            tr.className = 'hover:bg-stone-50/80 transition duration-150';
            tr.dataset.phone = phone;
            tr.dataset.email = email;
            tr.innerHTML = `
                <td class="py-3.5 px-4 text-center text-slate-500 font-medium">${nextNo}</td>
                <td class="py-3.5 px-4 font-semibold text-teal-700 whitespace-nowrap col-kode">${kodeBaru}</td>
                <td class="py-3.5 px-4 font-medium text-slate-900 col-peminjam">${peminjam}</td>
                <td class="py-3.5 px-4 text-slate-600 col-buku">${buku}</td>
                <td class="py-3.5 px-4 text-center text-slate-600 whitespace-nowrap col-pinjam">${tglPinjam}</td>
                <td class="py-3.5 px-4 text-center text-slate-600 whitespace-nowrap col-kembali">${tglKembali}</td>
                <td class="py-3.5 px-4 text-center col-status">
                    <span class="inline-block px-2.5 py-1 text-xs font-semibold bg-amber-50 text-amber-700 border border-amber-200/80 rounded-full">Dipinjam</span>
                </td>
                <td class="py-3.5 px-4 text-center whitespace-nowrap">
                    <button type="button" onclick="openReturnWarning(this)" class="px-2.5 py-1 text-xs font-semibold text-emerald-700 bg-emerald-50 hover:bg-emerald-100 border border-emerald-200 rounded-lg mr-1 transition cursor-pointer">Kembalikan</button>
                    ${staffBtnsHtml}
                </td>
            `;
            tbody.prepend(tr);
            addDualNotification(kodeBaru, peminjam, buku, 'borrow', { phone, email, tgl_kembali: tglKembali });
            closeModalPinjam();
        }
    </script>
</body>
</html>