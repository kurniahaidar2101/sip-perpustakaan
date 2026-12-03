<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

// 1. Landing Page Publik + Katalog Buku
Route::get('/', function () {
    $titles = [
        'Pemrograman Web dengan Laravel', 'Belajar Database MySQL', 'Algoritma & Struktur Data',
        'Dasar-Dasar Python untuk Pemula', 'Rekayasa Perangkat Lunak', 'Jaringan Komputer Modern',
        'Kecerdasan Buatan (AI)', 'Desain UI/UX dengan Figma', 'Keamanan Informasi & Siber',
        'Sistem Operasi Konsep & Praktik', 'Pengembangan Mobile Flutter', 'Cloud Computing & DevOps',
        'Data Science dengan Python', 'Internet of Things (IoT) Praktis', 'Manajemen Proyek TI',
        'Pemrograman Java OOP', 'Arsitektur Komputer Modern', 'Pengantar Git & GitHub',
        'Kriptografi & Keamanan Data', 'Machine Learning untuk Pemula', 'Pengembangan API Node.js',
        'Basis Data NoSQL', 'Metode Penelitian Komputer', 'Desain Grafis & Vektor',
        'Deep Learning & Neural Net', 'Administrasi Jaringan Linux', 'Microservices Architecture',
        'Software Testing & QA', 'Etika Profesi & Hukum Siber', 'Blockchain & Cryptography'
    ];

    $books = collect();
    foreach ($titles as $index => $judul) {
        $books->push((object)[
            'judul'        => $judul,
            'pengarang'    => 'Penulis Buku ' . ($index + 1),
            'penerbit'     => 'Informatika Press',
            'tahun_terbit' => (string)(2020 + ($index % 5))
        ]);
    }

    return view('welcome', compact('books'));
})->name('home');

// 2. Auth Login (Otomatis cek database & deteksi role)
Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::post('/login', function (Request $request) {
    $request->validate([
        'email'    => 'required|string',
        'password' => 'required|string',
    ]);

    $loginInput = trim($request->input('email'));
    $password   = $request->input('password');

    // Cari user di database berdasarkan email atau nama
    $user = User::where('email', $loginInput)
                ->orWhere('name', $loginInput)
                ->first();

    // Cek apakah user terdaftar di database dan password cocok
    if ($user && Hash::check($password, $user->password)) {
        
        // Simpan data user & role dari database ke dalam session
        session([
            'user_logged_in' => true,
            'user_id'        => $user->id,
            'user_role'      => $user->role,
            'user_name'      => $user->name,
        ]);

        // Arahkan sesuai role masing-masing
        if ($user->role === 'superadmin') {
            return redirect('/dashboard');
        } elseif ($user->role === 'staf') {
            return redirect('/dashboard');
        } elseif ($user->role === 'mahasiswa') {
            return redirect('/dashboard');
        }

        // Jika role di database tidak dikenali
        $request->session()->flush();
        return back()->withErrors(['email' => 'Role akun tidak terdaftar di sistem.']);
    }

    return back()->withErrors([
        'email' => 'Email/Username atau password salah.',
    ])->onlyInput('email');
})->name('login.post');

// 3. Modul Dashboard
Route::get('/dashboard', function () {
    $role = session('user_role', 'superadmin');
    return view('dashboard', compact('role'));
})->name('dashboard');

Route::get('/admin/dashboard', function () {
    return redirect()->route('dashboard');
});

// 4. Modul Data Buku (30 Data)
Route::get('/books', function () {
    $role = session('user_role', 'superadmin');
    
    $titles = [
        'Pemrograman Web dengan Laravel', 'Belajar Database MySQL', 'Algoritma & Struktur Data',
        'Dasar-Dasar Python untuk Pemula', 'Rekayasa Perangkat Lunak', 'Jaringan Komputer Modern',
        'Kecerdasan Buatan (AI)', 'Desain UI/UX dengan Figma', 'Keamanan Informasi & Siber',
        'Sistem Operasi Konsep & Praktik', 'Pengembangan Mobile Flutter', 'Cloud Computing & DevOps',
        'Data Science dengan Python', 'Internet of Things (IoT) Praktis', 'Manajemen Proyek TI',
        'Pemrograman Java OOP', 'Arsitektur Komputer Modern', 'Pengantar Git & GitHub',
        'Kriptografi & Keamanan Data', 'Machine Learning untuk Pemula', 'Pengembangan API Node.js',
        'Basis Data NoSQL', 'Metode Penelitian Komputer', 'Desain Grafis & Vektor',
        'Deep Learning & Neural Net', 'Administrasi Jaringan Linux', 'Microservices Architecture',
        'Software Testing & QA', 'Etika Profesi & Hukum Siber', 'Blockchain & Cryptography'
    ];

    $books = collect();
    foreach ($titles as $index => $judul) {
        $books->push((object)[
            'judul'        => $judul,
            'pengarang'    => 'Penulis Buku ' . ($index + 1),
            'penerbit'     => 'Informatika Press',
            'tahun_terbit' => (string)(2020 + ($index % 5))
        ]);
    }

    return view('books.index', compact('books', 'role'));
})->name('books.index');

Route::get('/admin/books', function () {
    return redirect()->route('books.index');
});

// 5. Modul Data Anggota (20 Data)
Route::get('/members', function () {
    $role = session('user_role', 'superadmin');

    $names = [
        'Ahmad Fauzi', 'Siti Nurhaliza', 'Budi Santoso', 'Dewi Lestari', 'Eko Prasetyo',
        'Fajar Ramadhan', 'Gita Gutawa', 'Hendra Wijaya', 'Indah Permata', 'Joko Widodo',
        'Kiki Amalia', 'Lutfi Hakim', 'Maya Indah', 'Naufal Rizky', 'Olivia Zalianty',
        'Putri Titian', 'Qori Sandioriva', 'Rian D\'Masiv', 'Siska Kohl', 'Taufik Hidayat'
    ];
    $majors = ['Teknik Informatika', 'Sistem Informasi', 'Teknik Elektro', 'Manajemen Informatika'];

    $members = collect();
    foreach ($names as $index => $nama) {
        $members->push((object)[
            'nim'     => '20230' . str_pad($index + 1, 2, '0', STR_PAD_LEFT),
            'nama'    => $nama,
            'jurusan' => $majors[$index % count($majors)],
            'no_hp'   => '0812345678' . str_pad($index + 10, 2, '0', STR_PAD_LEFT)
        ]);
    }

    return view('members.index', compact('members', 'role'));
})->name('members.index');

Route::get('/admin/members', function () {
    return redirect()->route('members.index');
});

// 6. Modul Peminjaman (20 Data)
Route::get('/loans', function () {
    $role = session('user_role', 'superadmin');

    $borrowers = [
        'Ahmad Fauzi', 'Siti Nurhaliza', 'Budi Santoso', 'Dewi Lestari', 'Eko Prasetyo',
        'Fajar Ramadhan', 'Gita Gutawa', 'Hendra Wijaya', 'Indah Permata', 'Joko Widodo',
        'Kiki Amalia', 'Lutfi Hakim', 'Maya Indah', 'Naufal Rizky', 'Olivia Zalianty',
        'Putri Titian', 'Qori Sandioriva', 'Rian D\'Masiv', 'Siska Kohl', 'Taufik Hidayat'
    ];
    $bookTitles = [
        'Pemrograman Web dengan Laravel', 'Belajar Database MySQL', 'Algoritma & Struktur Data',
        'Dasar-Dasar Python untuk Pemula', 'Rekayasa Perangkat Lunak'
    ];

    $loans = collect();
    foreach ($borrowers as $index => $peminjam) {
        $loans->push((object)[
            'kode'        => 'TRX-2026' . str_pad($index + 1, 3, '0', STR_PAD_LEFT),
            'peminjam'    => $peminjam,
            'buku'        => $bookTitles[$index % count($bookTitles)],
            'tgl_pinjam'  => '2026-11-0' . (($index % 5) + 1),
            'tgl_kembali' => '2026-11-' . (($index % 5) + 8),
            'status'      => ($index % 2 == 0) ? 'Dipinjam' : 'Kembali'
        ]);
    }

    return view('borrowings.index', compact('loans', 'role'));
})->name('loans.index');

Route::get('/admin/loans', function () {
    return redirect()->route('loans.index');
});

// 7. Logout Aman (Mencakup GET dan POST tanpa Auth Facade)
Route::match(['get', 'post'], '/logout', function (Request $request) {
    $request->session()->flush();
    return redirect('/login');
})->name('logout');