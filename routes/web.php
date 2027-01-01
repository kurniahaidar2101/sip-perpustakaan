<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Http;
use Illuminate\Pagination\LengthAwarePaginator;
use App\Models\User;

function paginateCollection($items, $perPage = 10, ?Request $request = null)
{
    $request = $request ?? request();
    $page = LengthAwarePaginator::resolveCurrentPage();
    $items = $items instanceof \Illuminate\Support\Collection ? $items : collect($items);

    return new LengthAwarePaginator(
        $items->forPage($page, $perPage)->values(),
        $items->count(),
        $perPage,
        $page,
        [
            'path'  => $request->url(),
            'query' => $request->query(),
        ]
    );
}

function getMasterBooks()
{
    $images = [
        'https://images.unsplash.com/photo-1517694712202-14dd9538aa97?auto=format&fit=crop&w=800&q=80',
        'https://images.unsplash.com/photo-1507842217343-583bb7270b66?auto=format&fit=crop&w=800&q=80',
        'https://images.unsplash.com/photo-1555066931-4365d14bab8c?auto=format&fit=crop&w=800&q=80',
        'https://images.unsplash.com/photo-1526374965328-7f61d4dc18c5?auto=format&fit=crop&w=800&q=80',
        'https://images.unsplash.com/photo-1461749280684-dccba630e2f6?auto=format&fit=crop&w=800&q=80',
    ];

    $data = [
        ['judul' => 'Pemrograman Web dengan Laravel', 'pengarang' => 'Sandhika Galih, S.T., M.T.', 'penerbit' => 'Informatika Bandung', 'tahun' => '2024', 'kategori' => 'Web Development', 'halaman' => 340, 'isbn' => '978-623-7131-81-1', 'deskripsi' => 'Panduan lengkap membangun aplikasi web modern menggunakan Laravel, mulai dari routing, Blade, Eloquent ORM, hingga autentikasi multi-role.'],
        ['judul' => 'Belajar Database MySQL', 'pengarang' => 'Abdul Kadir', 'penerbit' => 'Andi Publisher', 'tahun' => '2023', 'kategori' => 'Basis Data', 'halaman' => 290, 'isbn' => '978-623-01-3412-8', 'deskripsi' => 'Membahas perancangan ERD, normalisasi tabel, query SQL tingkat lanjut, stored procedure, serta optimasi indeks pada MySQL.'],
        ['judul' => 'Algoritma & Struktur Data', 'pengarang' => 'Rinaldi Munir', 'penerbit' => 'Informatika Bandung', 'tahun' => '2023', 'kategori' => 'Ilmu Komputer', 'halaman' => 410, 'isbn' => '978-623-7131-45-3', 'deskripsi' => 'Konsep fundamental array, linked list, stack, queue, tree, graph, serta analisis kompleksitas waktu dan algoritma sorting/searching.'],
        ['judul' => 'Dasar-Dasar Python untuk Pemula', 'pengarang' => 'Budi Raharjo', 'penerbit' => 'Modula', 'tahun' => '2024', 'kategori' => 'Pemrograman', 'halaman' => 275, 'isbn' => '978-602-8759-64-9', 'deskripsi' => 'Pengenalan sintaks Python, struktur kontrol, fungsi, pemrograman berorientasi objek, hingga pengolahan file secara praktis.'],
        ['judul' => 'Rekayasa Perangkat Lunak', 'pengarang' => 'Rosa A. S. & M. Shalahuddin', 'penerbit' => 'Informatika Bandung', 'tahun' => '2022', 'kategori' => 'Software Engineering', 'halaman' => 360, 'isbn' => '978-602-6232-65-6', 'deskripsi' => 'Membahas siklus hidup pengembangan perangkat lunak (SDLC), metode Agile/Scrum, pemodelan UML, dan pengujian sistem.'],
        ['judul' => 'Jaringan Komputer Modern', 'pengarang' => 'Iwan Sofana', 'penerbit' => 'Informatika Bandung', 'tahun' => '2023', 'kategori' => 'Jaringan & Infrastruktur', 'halaman' => 395, 'isbn' => '978-623-7131-52-1', 'deskripsi' => 'Kupas tuntas arsitektur TCP/IP, subnetting IPv4/IPv6, routing dinamis, VLAN, dan konfigurasi perangkat jaringan kampus.'],
        ['judul' => 'Kecerdasan Buatan (AI)', 'pengarang' => 'Suyanto, S.T., M.Sc.', 'penerbit' => 'Informatika Bandung', 'tahun' => '2024', 'kategori' => 'Artificial Intelligence', 'halaman' => 320, 'isbn' => '978-623-7131-70-5', 'deskripsi' => 'Pengantar metode pencarian heuristik, logika fuzzy, sistem pakar, jaringan saraf tiruan, dan implementasi AI modern.'],
        ['judul' => 'Desain UI/UX dengan Figma', 'pengarang' => 'Adi Nugroho', 'penerbit' => 'Elex Media Komputindo', 'tahun' => '2024', 'kategori' => 'Desain Produk', 'halaman' => 240, 'isbn' => '978-623-00-5120-3', 'deskripsi' => 'Langkah demi langkah membuat wireframe, design system, komponen interaktif, dan prototipe aplikasi mobile/web di Figma.'],
        ['judul' => 'Keamanan Informasi & Siber', 'pengarang' => 'Onno W. Purbo', 'penerbit' => 'Andi Publisher', 'tahun' => '2023', 'kategori' => 'Cyber Security', 'halaman' => 310, 'isbn' => '978-623-01-2988-9', 'deskripsi' => 'Teknik mengamankan server, pencegahan serangan OWASP Top 10, enkripsi jaringan, dan dasar-dasar ethical hacking.'],
        ['judul' => 'Sistem Operasi Konsep & Praktik', 'pengarang' => 'Bambang Hariyanto', 'penerbit' => 'Informatika Bandung', 'tahun' => '2022', 'kategori' => 'Sistem Komputer', 'halaman' => 380, 'isbn' => '978-602-6232-88-5', 'deskripsi' => 'Penjelasan mendalam mengenai manajemen proses, penjadwalan CPU, manajemen memori virtual, deadlock, dan sistem berkas.'],
        ['judul' => 'Pengembangan Mobile Flutter', 'pengarang' => 'Erico Darmawan Handoyo', 'penerbit' => 'Andi Publisher', 'tahun' => '2024', 'kategori' => 'Mobile Development', 'halaman' => 350, 'isbn' => '978-623-01-3890-4', 'deskripsi' => 'Membangun aplikasi Android dan iOS sekaligus menggunakan bahasa Dart, state management, dan integrasi REST API.'],
        ['judul' => 'Cloud Computing & DevOps', 'pengarang' => 'Imam Machfud', 'penerbit' => 'Gramedia Pustaka', 'tahun' => '2024', 'kategori' => 'Cloud & Server', 'halaman' => 305, 'isbn' => '978-602-06-7112-2', 'deskripsi' => 'Implementasi kontainerisasi Docker, orkestrasi Kubernetes, dan pipeline CI/CD otomatis untuk deployment aplikasi skala besar.'],
        ['judul' => 'Data Science dengan Python', 'pengarang' => 'Dian Kusumawardani', 'penerbit' => 'Informatika Bandung', 'tahun' => '2024', 'kategori' => 'Data Science', 'halaman' => 330, 'isbn' => '978-623-7131-88-0', 'deskripsi' => 'Analisis data eksploratif, pembersihan dataset, dan visualisasi data menggunakan library Pandas, NumPy, dan Matplotlib.'],
        ['judul' => 'Internet of Things (IoT) Praktis', 'pengarang' => 'Mada Sanjaya W. S.', 'penerbit' => 'Andi Publisher', 'tahun' => '2023', 'kategori' => 'Hardware & IoT', 'halaman' => 285, 'isbn' => '978-623-01-3105-9', 'deskripsi' => 'Proyek mikrokontroler ESP32 dan Arduino yang terhubung ke cloud menggunakan protokol MQTT untuk smart campus.'],
        ['judul' => 'Manajemen Proyek TI', 'pengarang' => 'Indrajit Richardus Eko', 'penerbit' => 'Andi Publisher', 'tahun' => '2022', 'kategori' => 'Manajemen TI', 'halaman' => 260, 'isbn' => '978-623-01-2440-2', 'deskripsi' => 'Perencanaan ruang lingkup, estimasi biaya, manajemen risiko, dan pengendalian jadwal proyek teknologi informasi.'],
        ['judul' => 'Pemrograman Java OOP', 'pengarang' => 'Benny Hermawan', 'penerbit' => 'Informatika Bandung', 'tahun' => '2023', 'kategori' => 'Pemrograman', 'halaman' => 370, 'isbn' => '978-623-7131-39-2', 'deskripsi' => 'Penerapan prinsip enkapsulasi, pewarisan, polimorfisme, interface, dan exception handling dalam pemrograman Java.'],
        ['judul' => 'Arsitektur Komputer Modern', 'pengarang' => 'Syahrul, M.T.', 'penerbit' => 'Informatika Bandung', 'tahun' => '2022', 'kategori' => 'Sistem Komputer', 'halaman' => 345, 'isbn' => '978-602-6232-91-5', 'deskripsi' => 'Struktur internal prosesor, organisasi memori cache, pipelining instruksi, dan arsitektur komputer paralel.'],
        ['judul' => 'Pengantar Git & GitHub', 'pengarang' => 'Petani Kode (Ahmad Muhardian)', 'penerbit' => 'Modula', 'tahun' => '2024', 'kategori' => 'Tools Developer', 'halaman' => 210, 'isbn' => '978-602-8759-71-7', 'deskripsi' => 'Panduan kolaborasi tim developer menggunakan branching, merging, pull request, dan manajemen repositori Git.'],
        ['judul' => 'Kriptografi & Keamanan Data', 'pengarang' => 'Rinaldi Munir', 'penerbit' => 'Informatika Bandung', 'tahun' => '2023', 'kategori' => 'Cyber Security', 'halaman' => 420, 'isbn' => '978-623-7131-60-6', 'deskripsi' => 'Algoritma kriptografi klasik hingga modern seperti AES, RSA, fungsi hash SHA, serta tanda tangan digital.'],
        ['judul' => 'Machine Learning untuk Pemula', 'pengarang' => 'Dr. Widodo Budiharto', 'penerbit' => 'Andi Publisher', 'tahun' => '2024', 'kategori' => 'Artificial Intelligence', 'halaman' => 315, 'isbn' => '978-623-01-3775-4', 'deskripsi' => 'Penerapan regresi, klasifikasi, clustering, dan evaluasi model machine learning menggunakan Scikit-Learn.'],
        ['judul' => 'Pengembangan API Node.js', 'pengarang' => 'Eko Kurniawan Khannedy', 'penerbit' => 'Informatika Bandung', 'tahun' => '2024', 'kategori' => 'Backend Development', 'halaman' => 325, 'isbn' => '978-623-7131-92-7', 'deskripsi' => 'Membangun RESTful API cepat dan aman menggunakan Node.js, Express, JWT authentication, dan dokumentasi OpenAPI.'],
        ['judul' => 'Basis Data NoSQL', 'pengarang' => 'Wahana Komputer', 'penerbit' => 'Andi Publisher', 'tahun' => '2023', 'kategori' => 'Basis Data', 'halaman' => 255, 'isbn' => '978-623-01-3211-7', 'deskripsi' => 'Pemodelan dokumen pada MongoDB, key-value store dengan Redis, serta kapan memilih NoSQL dibanding database relasional.'],
        ['judul' => 'Metode Penelitian Komputer', 'pengarang' => 'Prof. Jogiyanto H. M.', 'penerbit' => 'BPFE Yogyakarta', 'tahun' => '2022', 'kategori' => 'Akademik & Skripsi', 'halaman' => 295, 'isbn' => '978-979-503-612-8', 'deskripsi' => 'Panduan menyusun proposal skripsi, studi literatur, perancangan eksperimen, dan penulisan publikasi ilmiah bidang TI.'],
        ['judul' => 'Desain Grafis & Vektor', 'pengarang' => 'Hendi Hendratman', 'penerbit' => 'Informatika Bandung', 'tahun' => '2023', 'kategori' => 'Desain Grafis', 'halaman' => 355, 'isbn' => '978-623-7131-48-4', 'deskripsi' => 'Prinsip tipografi, komposisi warna, ilustrasi vektor, dan pembuatan identitas visual untuk media cetak maupun digital.'],
        ['judul' => 'Deep Learning & Neural Net', 'pengarang' => 'Suyanto, S.T., M.Sc.', 'penerbit' => 'Informatika Bandung', 'tahun' => '2024', 'kategori' => 'Artificial Intelligence', 'halaman' => 365, 'isbn' => '978-623-7131-85-9', 'deskripsi' => 'Arsitektur Convolutional Neural Network (CNN) untuk visi komputer dan Recurrent Neural Network untuk pemrosesan teks.'],
        ['judul' => 'Administrasi Jaringan Linux', 'pengarang' => 'Abdul Kadir', 'penerbit' => 'Andi Publisher', 'tahun' => '2023', 'kategori' => 'Sistem & Server', 'halaman' => 340, 'isbn' => '978-623-01-3330-5', 'deskripsi' => 'Manajemen user, permission, konfigurasi web server Nginx/Apache, firewall UFW, dan otomasi bash scripting di Linux.'],
        ['judul' => 'Microservices Architecture', 'pengarang' => 'Eko Kurniawan Khannedy', 'penerbit' => 'Informatika Bandung', 'tahun' => '2024', 'kategori' => 'Software Architecture', 'halaman' => 310, 'isbn' => '978-623-7131-95-8', 'deskripsi' => 'Strategi memecah aplikasi monolitik menjadi layanan terdistribusi, API Gateway, service discovery, dan message broker.'],
        ['judul' => 'Software Testing & QA', 'pengarang' => 'Januar Al Amien', 'penerbit' => 'Deepublish', 'tahun' => '2023', 'kategori' => 'Quality Assurance', 'halaman' => 235, 'isbn' => '978-623-02-6411-5', 'deskripsi' => 'Teknik black-box dan white-box testing, penyusunan test case, automated testing, serta pelaporan bug yang efektif.'],
        ['judul' => 'Etika Profesi & Hukum Siber', 'pengarang' => 'Edmon Makarim', 'penerbit' => 'Rajawali Pers', 'tahun' => '2023', 'kategori' => 'Hukum & Etika TI', 'halaman' => 270, 'isbn' => '978-623-372-819-4', 'deskripsi' => 'Tinjauan UU ITE, perlindungan data pribadi (UU PDP), hak kekayaan intelektual perangkat lunak, dan kode etik profesi TI.'],
        ['judul' => 'Blockchain & Cryptography', 'pengarang' => 'Oscar Darmawan', 'penerbit' => 'Elex Media Komputindo', 'tahun' => '2024', 'kategori' => 'Teknologi Terdistribusi', 'halaman' => 280, 'isbn' => '978-623-00-5410-5', 'deskripsi' => 'Cara kerja buku besar terdistribusi (distributed ledger), mekanisme konsensus, dan dasar pengembangan smart contract.'],
    ];

    $extraTopics = [
        ['topik' => 'TypeScript & React Modern', 'kategori' => 'Web Development', 'penulis' => 'Rizky Pratama, M.Kom.', 'penerbit' => 'Informatika Bandung'],
        ['topik' => 'PostgreSQL & Optimasi Query', 'kategori' => 'Basis Data', 'penulis' => 'Nadia Putri, S.Kom.', 'penerbit' => 'Andi Publisher'],
        ['topik' => 'Komputasi Awan & Virtualisasi', 'kategori' => 'Cloud & Server', 'penulis' => 'Bagas Aditya, M.T.', 'penerbit' => 'Gramedia Pustaka'],
        ['topik' => 'Pemrograman Kotlin Android', 'kategori' => 'Mobile Development', 'penulis' => 'Citra Dewi, S.Kom.', 'penerbit' => 'Elex Media Komputindo'],
        ['topik' => 'Manajemen Sistem Informasi', 'kategori' => 'Manajemen TI', 'penulis' => 'Dr. Hendra Kusuma', 'penerbit' => 'BPFE Yogyakarta'],
        ['topik' => 'Visi Komputer & OpenCV', 'kategori' => 'Artificial Intelligence', 'penulis' => 'Fikri Ramadhan, M.Sc.', 'penerbit' => 'Informatika Bandung'],
        ['topik' => 'Sistem Terdistribusi & Kafka', 'kategori' => 'Software Architecture', 'penulis' => 'Yusuf Hakim, M.T.', 'penerbit' => 'Deepublish'],
        ['topik' => 'Analisis Data Bisnis & BI', 'kategori' => 'Data Science', 'penulis' => 'Aulia Rahmah, M.Si.', 'penerbit' => 'Andi Publisher'],
        ['topik' => 'Pentesting & Audit Keamanan', 'kategori' => 'Cyber Security', 'penulis' => 'Dimas Saputra, S.Kom.', 'penerbit' => 'Modula'],
        ['topik' => 'Rancang Bangun Sistem Embedded', 'kategori' => 'Hardware & IoT', 'penulis' => 'Hafiz Nur, M.Eng.', 'penerbit' => 'Rajawali Pers'],
    ];

    $books = collect();
    $baseCount = count($data);

    for ($i = 0; $i < 100; $i++) {
        if ($i < $baseCount) {
            $item = $data[$i];
            $judul = $item['judul'];
            $pengarang = $item['pengarang'];
            $penerbit = $item['penerbit'];
            $tahun = $item['tahun'];
            $kategori = $item['kategori'];
            $halaman = $item['halaman'];
            $isbn = $item['isbn'];
            $deskripsi = $item['deskripsi'];
        } else {
            $offset = $i - $baseCount;
            $topic = $extraTopics[$offset % count($extraTopics)];
            $edisi = intdiv($offset, count($extraTopics)) + 2;
            $judul = $topic['topik'] . ' - Edisi ' . $edisi;
            $pengarang = $topic['penulis'];
            $penerbit = $topic['penerbit'];
            $tahun = (string) (2021 + ($offset % 5));
            $kategori = $topic['kategori'];
            $halaman = 220 + (($offset * 13) % 190);
            $isbn = '978-623-90' . str_pad((string) ($offset + 1), 2, '0', STR_PAD_LEFT) . '-' . str_pad((string) (($offset * 7) % 90 + 10), 2, '0', STR_PAD_LEFT) . '-1';
            $deskripsi = 'Referensi akademik ' . $judul . ' di bidang ' . $kategori . ' untuk menunjang praktikum, tugas kuliah, dan riset mahasiswa.';
        }

        $books->push((object)[
            'id'           => $i + 1,
            'kode_buku'    => 'BK-' . str_pad($i + 1, 3, '0', STR_PAD_LEFT),
            'judul'        => $judul,
            'pengarang'    => $pengarang,
            'penerbit'     => $penerbit,
            'tahun_terbit' => $tahun,
            'kategori'     => $kategori,
            'halaman'      => $halaman,
            'isbn'         => $isbn,
            'deskripsi'    => $deskripsi,
            'stok'         => ($i % 6 === 0) ? 0 : (3 + ($i % 7)),
            'rak'          => 'Rak ' . chr(65 + (intdiv($i, 20) % 5)) . '-' . (($i % 5) + 1),
            'gambar'       => $images[$i % count($images)],
        ]);
    }

    return $books;
}

Route::get('/', function () {
    $books = getMasterBooks();
    return view('welcome', compact('books'));
})->name('home');

Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::post('/login', function (Request $request) {
    $request->validate([
        'email'    => 'required|string',
        'password' => 'required|string',
        'role'     => 'nullable|in:admin,staf,mahasiswa',
    ]);

    $loginInput   = trim($request->input('email'));
    $password     = (string) $request->input('password');
    $selectedRole = $request->input('role');

    $user = User::where('email', $loginInput)
                ->orWhere('name', $loginInput)
                ->first();

    if ($user && Hash::check($password, $user->password)) {
        $dbRole = strtolower((string) $user->role);
        $normalizedRole = $dbRole === 'superadmin' ? 'admin' : $dbRole;

        if (!in_array($normalizedRole, ['admin', 'staf', 'mahasiswa'])) {
            $request->session()->flush();
            return back()->withErrors(['email' => 'Role akun tidak terdaftar di sistem.']);
        }

        if ($selectedRole && $selectedRole !== $normalizedRole) {
            return back()->withErrors([
                'email' => "Akun ini terdaftar sebagai role {$normalizedRole}, bukan {$selectedRole}."
            ])->onlyInput('email', 'role');
        }

        session([
            'user_logged_in' => true,
            'user_id'        => $user->id,
            'user_role'      => $normalizedRole,
            'user_name'      => $user->name,
        ]);

        return redirect('/dashboard');
    }

    $demoAccounts = [
        'admin@perpus.ac.id'     => ['role' => 'admin', 'name' => 'Administrator Perpus'],
        'staf@perpus.ac.id'      => ['role' => 'staf', 'name' => 'Staf Sirkulasi'],
        'mahasiswa@perpus.ac.id' => ['role' => 'mahasiswa', 'name' => 'Mahasiswa Anggota'],
    ];

    $key = strtolower($loginInput);
    if (isset($demoAccounts[$key]) && $password === 'password123') {
        $account = $demoAccounts[$key];
        $finalRole = $selectedRole ?: $account['role'];

        if ($selectedRole && $selectedRole !== $account['role']) {
            return back()->withErrors([
                'email' => "Email {$loginInput} khusus untuk role {$account['role']}."
            ])->onlyInput('email', 'role');
        }

        session([
            'user_logged_in' => true,
            'user_id'        => null,
            'user_role'      => $finalRole,
            'user_name'      => $account['name'],
        ]);

        return redirect('/dashboard');
    }

    return back()->withErrors([
        'email' => 'Email/Username atau password salah.',
    ])->onlyInput('email', 'role');
})->name('login.post');

Route::get('/dashboard', function () {
    $role = session('user_role', 'admin');
    return view('dashboard', compact('role'));
})->name('dashboard');

Route::get('/books', function (Request $request) {
    $role = session('user_role', 'mahasiswa');
    $allBooks = getMasterBooks();
    $penerbits = $allBooks->pluck('penerbit')->unique()->values();

    $search = strtolower(trim((string) $request->query('search', '')));
    $penerbitFilter = trim((string) $request->query('penerbit', ''));

    $filtered = $allBooks->filter(function ($book) use ($search, $penerbitFilter) {
        $matchSearch = true;
        if ($search !== '') {
            $matchSearch = stripos((string) $book->judul, $search) !== false
                || stripos((string) $book->pengarang, $search) !== false
                || stripos((string) $book->kode_buku, $search) !== false
                || stripos((string) $book->kategori, $search) !== false;
        }

        $matchPenerbit = true;
        if ($penerbitFilter !== '') {
            $matchPenerbit = (strcasecmp((string) $book->penerbit, $penerbitFilter) === 0);
        }

        return $matchSearch && $matchPenerbit;
    })->values();

    $books = paginateCollection($filtered, 10, $request);

    return view('books.index', compact('books', 'penerbits', 'role'));
})->name('books.index');

Route::get('/members', function () {
    $role = session('user_role', 'admin');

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

Route::get('/loans', function (Request $request) {
    $role = session('user_role', 'admin');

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

    $allLoans = collect();
    foreach ($borrowers as $index => $peminjam) {
        $allLoans->push((object)[
            'id'          => $index + 1,
            'kode'        => 'TRX-2026' . str_pad($index + 1, 3, '0', STR_PAD_LEFT),
            'peminjam'    => $peminjam,
            'buku'        => $bookTitles[$index % count($bookTitles)],
            'tgl_pinjam'  => '2026-11-0' . (($index % 5) + 1),
            'tgl_kembali' => '2026-11-' . (($index % 5) + 8),
            'status'      => ($index % 2 == 0) ? 'Dipinjam' : 'Kembali'
        ]);
    }

    $totalTransaksi = $allLoans->count();
    $totalDipinjam  = $allLoans->where('status', 'Dipinjam')->count();
    $totalKembali   = $allLoans->where('status', 'Kembali')->count();

    $search = strtolower(trim((string) $request->query('search', '')));
    $statusFilter = trim((string) $request->query('status', ''));

    $filtered = $allLoans->filter(function ($loan) use ($search, $statusFilter) {
        $matchSearch = true;
        if ($search !== '') {
            $matchSearch = stripos((string) $loan->kode, $search) !== false
                || stripos((string) $loan->peminjam, $search) !== false
                || stripos((string) $loan->buku, $search) !== false;
        }

        $matchStatus = true;
        if ($statusFilter !== '' && strtolower($statusFilter) !== 'semua') {
            $matchStatus = (strcasecmp((string) $loan->status, $statusFilter) === 0);
        }

        return $matchSearch && $matchStatus;
    })->values();

    $loans = paginateCollection($filtered, 10, $request);

    return view('borrowings.index', compact(
        'loans',
        'role',
        'totalTransaksi',
        'totalDipinjam',
        'totalKembali'
    ));
})->name('loans.index');

Route::post('/loans/notify', function (Request $request) {
    $data = $request->validate([
        'kode'        => 'required|string|max:50',
        'peminjam'    => 'required|string|max:120',
        'buku'        => 'required|string|max:200',
        'tgl_kembali' => 'nullable|string|max:30',
        'channel'     => 'required|in:both,wa,email',
        'email'       => 'nullable|email',
        'phone'       => 'nullable|string|max:30',
        'type'        => 'required|in:borrow,return,warning',
        'custom_note' => 'nullable|string|max:500',
    ]);

    $dueText = !empty($data['tgl_kembali']) ? "Batas kembali: {$data['tgl_kembali']}." : '';
    $noteText = !empty($data['custom_note']) ? "\nCatatan Staf: {$data['custom_note']}" : '';

    $message = match ($data['type']) {
        'return'  => "[SIP PERPUS] Halo {$data['peminjam']}, pengembalian buku \"{$data['buku']}\" ({$data['kode']}) telah tercatat. Terima kasih.",
        'warning' => "[PERINGATAN SIP PERPUS] Halo {$data['peminjam']}, harap segera memproses/mengembalikan buku \"{$data['buku']}\" ({$data['kode']}). {$dueText}{$noteText}",
        default   => "[SIP PERPUS] Halo {$data['peminjam']}, peminjaman buku \"{$data['buku']}\" ({$data['kode']}) berhasil dicatat. {$dueText} Harap kembalikan tepat waktu.",
    };

    $sentChannels = [];
    $errors = [];

    if (in_array($data['channel'], ['both', 'email']) && !empty($data['email'])) {
        try {
            $mailer = config('mail.default');
            Mail::raw($message, function ($mail) use ($data) {
                $mail->to($data['email'])
                     ->subject("Notifikasi Sirkulasi SIP PERPUS - {$data['kode']}");
            });
            $sentChannels[] = $mailer === 'log' ? 'Email (Log)' : 'Email';
        } catch (\Throwable $e) {
            $errors[] = 'Email gagal: ' . $e->getMessage();
        }
    }

    if (in_array($data['channel'], ['both', 'wa']) && !empty($data['phone'])) {
        $token = env('WA_API_TOKEN');
        $url   = env('WA_API_URL');

        if ($token && $url) {
            try {
                $target = preg_replace('/[^0-9]/', '', $data['phone']);
                if (str_starts_with($target, '0')) {
                    $target = '62' . substr($target, 1);
                }

                $response = Http::withHeaders([
                    'Authorization' => $token,
                ])->post($url, [
                    'target'  => $target,
                    'message' => $message,
                ]);

                if ($response->successful()) {
                    $sentChannels[] = 'WhatsApp';
                } else {
                    $errors[] = 'WA gagal (' . $response->status() . ')';
                }
            } catch (\Throwable $e) {
                $errors[] = 'WA error: ' . $e->getMessage();
            }
        } else {
            $sentChannels[] = 'WhatsApp (Simulasi)';
        }
    }

    return response()->json([
        'ok'      => count($errors) === 0,
        'message' => $message,
        'sent_to' => $sentChannels,
        'errors'  => $errors,
    ]);
})->name('loans.notify');

Route::match(['get', 'post'], '/logout', function (Request $request) {
    $request->session()->flush();
    return redirect('/login');
})->name('logout');