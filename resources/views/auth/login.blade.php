<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - SIP PERPUS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="min-h-screen bg-[#f4f7f6] text-slate-800 antialiased flex items-center justify-center p-4 sm:p-6">

    <div class="w-full max-w-5xl bg-white rounded-[2rem] shadow-2xl shadow-slate-900/10 border border-slate-200/80 overflow-hidden grid grid-cols-1 lg:grid-cols-12">

        <!-- Panel Kiri -->
        <div class="lg:col-span-6 relative bg-gradient-to-br from-emerald-700 via-teal-700 to-slate-900 text-white p-8 sm:p-10 flex flex-col justify-between overflow-hidden">
            <img
                src="https://images.unsplash.com/photo-1521587760476-6c12a4b040da?auto=format&fit=crop&w=1200&q=80"
                alt="Perpustakaan Modern"
                onerror="this.style.display='none'"
                class="absolute inset-0 w-full h-full object-cover opacity-20"
            >
            <div class="absolute inset-0 bg-gradient-to-br from-emerald-800/90 via-teal-900/85 to-slate-950/90"></div>

            <div class="relative z-10 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-11 h-11 rounded-2xl bg-white/15 backdrop-blur-xs border border-white/25 flex items-center justify-center text-emerald-300 text-xl shadow-sm">
                        <i class="fa-solid fa-book-open-reader"></i>
                    </div>
                    <div>
                        <span class="text-lg font-extrabold tracking-wide block leading-none">SIP <span class="text-emerald-300">PERPUS</span></span>
                        <span class="text-[11px] text-emerald-100/80">Sistem Perpustakaan Digital</span>
                    </div>
                </div>
                <span class="px-3 py-1 rounded-full text-[11px] font-semibold bg-emerald-400/20 text-emerald-200 border border-emerald-300/30">
                    Multi-Role Access
                </span>
            </div>

            <div class="relative z-10 my-10 space-y-5">
                <h2 class="text-3xl sm:text-4xl font-extrabold leading-tight tracking-tight">
                    Akses Koleksi &amp; Sirkulasi Buku Lebih Cepat.
                </h2>
                <p class="text-sm text-emerald-100/90 leading-relaxed max-w-md">
                    Mendukung akses khusus untuk <strong class="text-white">Admin</strong>, <strong class="text-white">Staf</strong>, dan <strong class="text-white">Mahasiswa</strong> dalam satu portal perpustakaan.
                </p>

                <div class="space-y-3 pt-2 text-xs sm:text-sm">
                    <div class="flex items-center gap-3 bg-white/10 backdrop-blur-xs border border-white/15 rounded-2xl px-4 py-3">
                        <div class="w-8 h-8 rounded-xl bg-emerald-400/20 text-emerald-300 flex items-center justify-center shrink-0">
                            <i class="fa-solid fa-user-shield"></i>
                        </div>
                        <div>
                            <p class="font-bold text-white">Admin &amp; Staf Perpustakaan</p>
                            <p class="text-xs text-emerald-100/75">Kelola koleksi buku, anggota, dan sirkulasi peminjaman</p>
                        </div>
                    </div>

                    <div class="flex items-center gap-3 bg-white/10 backdrop-blur-xs border border-white/15 rounded-2xl px-4 py-3">
                        <div class="w-8 h-8 rounded-xl bg-emerald-400/20 text-emerald-300 flex items-center justify-center shrink-0">
                            <i class="fa-solid fa-graduation-cap"></i>
                        </div>
                        <div>
                            <p class="font-bold text-white">Mahasiswa</p>
                            <p class="text-xs text-emerald-100/75">Cek katalog buku, status peminjaman, dan informasi layanan</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="relative z-10 flex items-center justify-between text-xs text-emerald-100/75 border-t border-white/15 pt-4">
                <span>Layanan Kampus &amp; Akademik</span>
                <span>&copy; {{ date('Y') }} SIP PERPUS</span>
            </div>
        </div>

        <!-- Panel Kanan: Form Login -->
        <div class="lg:col-span-6 p-8 sm:p-10 flex flex-col justify-center bg-white">
            <div class="max-w-md w-full mx-auto">
                <div class="mb-6">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200/80 mb-3">
                        <i class="fa-solid fa-key text-[11px]"></i> Autentikasi Akun
                    </span>
                    <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                        Selamat Datang Kembali
                    </h1>
                    <p class="text-sm text-slate-500 mt-1">
                        Pilih role dan masuk menggunakan email atau username Anda.
                    </p>
                </div>

                @if($errors->any())
                <div class="mb-5 p-3.5 rounded-2xl bg-rose-50 border border-rose-200 text-rose-700 text-xs flex items-start gap-2.5">
                    <i class="fa-solid fa-circle-exclamation text-rose-500 mt-0.5 shrink-0"></i>
                    <div class="space-y-0.5">
                        @foreach($errors->all() as $error)
                            <p class="font-medium">{{ $error }}</p>
                        @endforeach
                    </div>
                </div>
                @endif

                <form action="{{ route('login.post') }}" method="POST" class="space-y-4">
                    @csrf

                    <!-- Pilihan Role -->
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                            Masuk Sebagai Role
                        </label>
                        @php $selectedRole = old('role', 'admin'); @endphp
                        <div class="grid grid-cols-3 gap-2.5">
                            <label class="cursor-pointer">
                                <input type="radio" name="role" value="admin" class="peer sr-only" {{ $selectedRole === 'admin' ? 'checked' : '' }} onchange="syncRoleHint('admin')">
                                <div class="py-2.5 px-3 rounded-xl border border-slate-200 bg-slate-50 text-center text-xs font-bold text-slate-600 peer-checked:bg-emerald-50 peer-checked:border-emerald-600 peer-checked:text-emerald-700 transition">
                                    <i class="fa-solid fa-user-shield block text-sm mb-1"></i>
                                    Admin
                                </div>
                            </label>

                            <label class="cursor-pointer">
                                <input type="radio" name="role" value="staf" class="peer sr-only" {{ $selectedRole === 'staf' ? 'checked' : '' }} onchange="syncRoleHint('staf')">
                                <div class="py-2.5 px-3 rounded-xl border border-slate-200 bg-slate-50 text-center text-xs font-bold text-slate-600 peer-checked:bg-emerald-50 peer-checked:border-emerald-600 peer-checked:text-emerald-700 transition">
                                    <i class="fa-solid fa-id-badge block text-sm mb-1"></i>
                                    Staf
                                </div>
                            </label>

                            <label class="cursor-pointer">
                                <input type="radio" name="role" value="mahasiswa" class="peer sr-only" {{ $selectedRole === 'mahasiswa' ? 'checked' : '' }} onchange="syncRoleHint('mahasiswa')">
                                <div class="py-2.5 px-3 rounded-xl border border-slate-200 bg-slate-50 text-center text-xs font-bold text-slate-600 peer-checked:bg-emerald-50 peer-checked:border-emerald-600 peer-checked:text-emerald-700 transition">
                                    <i class="fa-solid fa-graduation-cap block text-sm mb-1"></i>
                                    Mahasiswa
                                </div>
                            </label>
                        </div>
                    </div>

                    <div>
                        <label for="email" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                            Email / Username
                        </label>
                        <div class="relative">
                            <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-sm">
                                <i class="fa-regular fa-envelope"></i>
                            </span>
                            <input
                                type="text"
                                id="email"
                                name="email"
                                value="{{ old('email', 'admin@perpus.ac.id') }}"
                                required
                                autofocus
                                placeholder="admin@perpus.ac.id"
                                class="w-full pl-10 pr-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 placeholder:text-slate-400 focus:bg-white focus:outline-none focus:border-emerald-600 focus:ring-4 focus:ring-emerald-600/10 transition"
                            >
                        </div>
                    </div>

                    <div>
                        <div class="flex items-center justify-between mb-1.5">
                            <label for="password" class="block text-xs font-bold uppercase tracking-wider text-slate-600">
                                Password
                            </label>
                            <span id="roleAccountHint" class="text-[11px] text-slate-400">
                                Demo: admin@perpus.ac.id / password123
                            </span>
                        </div>
                        <div class="relative">
                            <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-sm">
                                <i class="fa-solid fa-lock"></i>
                            </span>
                            <input
                                type="password"
                                id="password"
                                name="password"
                                required
                                placeholder="••••••••"
                                class="w-full pl-10 pr-11 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 placeholder:text-slate-400 focus:bg-white focus:outline-none focus:border-emerald-600 focus:ring-4 focus:ring-emerald-600/10 transition"
                            >
                            <button
                                type="button"
                                onclick="togglePassword()"
                                title="Tampilkan / Sembunyikan Password"
                                class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-emerald-700 p-1.5 rounded-lg cursor-pointer transition"
                            >
                                <i id="eyeIcon" class="fa-regular fa-eye text-sm"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Tombol Isi Cepat Akun Demo per Role -->
                    <div class="pt-1">
                        <p class="text-[11px] font-semibold text-slate-500 mb-1.5">Isi cepat akun uji coba (password: <code class="text-emerald-700">password123</code>):</p>
                        <div class="flex flex-wrap gap-1.5">
                            <button type="button" onclick="fillDemo('admin', 'admin@perpus.ac.id', 'password123')" class="px-2.5 py-1 rounded-lg bg-slate-100 hover:bg-emerald-50 text-slate-700 hover:text-emerald-700 text-[11px] font-semibold transition cursor-pointer">
                                Akun Admin
                            </button>
                            <button type="button" onclick="fillDemo('staf', 'staf@perpus.ac.id', 'password123')" class="px-2.5 py-1 rounded-lg bg-slate-100 hover:bg-emerald-50 text-slate-700 hover:text-emerald-700 text-[11px] font-semibold transition cursor-pointer">
                                Akun Staf
                            </button>
                            <button type="button" onclick="fillDemo('mahasiswa', 'mahasiswa@perpus.ac.id', 'password123')" class="px-2.5 py-1 rounded-lg bg-slate-100 hover:bg-emerald-50 text-slate-700 hover:text-emerald-700 text-[11px] font-semibold transition cursor-pointer">
                                Akun Mahasiswa
                            </button>
                        </div>
                    </div>

                    <button
                        type="submit"
                        class="w-full mt-2 py-3.5 px-5 rounded-xl bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-700 hover:to-teal-700 text-white font-bold text-sm shadow-lg shadow-emerald-600/25 flex items-center justify-center gap-2 transition cursor-pointer"
                    >
                        <span>Masuk ke Dashboard</span>
                        <i class="fa-solid fa-arrow-right text-xs"></i>
                    </button>
                </form>

                <div class="mt-6 pt-5 border-t border-slate-100 flex flex-wrap items-center justify-between gap-2 text-xs">
                    <a href="{{ route('home') }}" class="text-slate-500 hover:text-emerald-700 font-semibold inline-flex items-center gap-1.5 transition">
                        <i class="fa-solid fa-arrow-left"></i>
                        <span>Kembali ke Landing Page</span>
                    </a>
                    <span class="text-slate-400 inline-flex items-center gap-1">
                        <i class="fa-solid fa-shield-check text-emerald-600"></i> Role: Admin • Staf • Mahasiswa
                    </span>
                </div>
            </div>
        </div>

    </div>

    <script>
        const demoMap = {
            admin: { email: 'admin@perpus.ac.id', hint: 'Demo: admin@perpus.ac.id / password123' },
            staf: { email: 'staf@perpus.ac.id', hint: 'Demo: staf@perpus.ac.id / password123' },
            mahasiswa: { email: 'mahasiswa@perpus.ac.id', hint: 'Demo: mahasiswa@perpus.ac.id / password123' },
        };

        function togglePassword() {
            const input = document.getElementById('password');
            const icon = document.getElementById('eyeIcon');
            if (!input || !icon) return;

            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }

        function syncRoleHint(role) {
            const info = demoMap[role] || demoMap.admin;
            const hintEl = document.getElementById('roleAccountHint');
            if (hintEl) hintEl.textContent = info.hint;
        }

        function fillDemo(role, email, password) {
            const radio = document.querySelector(`input[name="role"][value="${role}"]`);
            if (radio) radio.checked = true;
            document.getElementById('email').value = email;
            document.getElementById('password').value = password;
            syncRoleHint(role);
        }
    </script>
</body>
</html>