<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perpustakaan Digital - Selamat Datang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;800&family=Plus+Jakarta+Sans:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #1f0508 0%, #4a0d13 50%, #120204 100%);
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: #fceee9;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        .serif-font {
            font-family: 'Playfair Display', serif;
        }
        .text-gold {
            color: #d4a017;
        }
        .navbar-custom {
            background: rgba(30, 8, 11, 0.85);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(212, 160, 23, 0.2);
        }
        .btn-gold {
            background: linear-gradient(45deg, #d4a017, #b8860b);
            color: #1a0507;
            font-weight: 600;
            border: none;
            transition: all 0.3s ease;
        }
        .btn-gold:hover {
            background: linear-gradient(45deg, #ffd700, #d4a017);
            color: #000;
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(212, 160, 23, 0.4);
        }
        .btn-outline-gold {
            border: 1px solid #d4a017;
            color: #d4a017;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        .btn-outline-gold:hover {
            background: rgba(212, 160, 23, 0.15);
            color: #ffd700;
            border-color: #ffd700;
        }
        .hero-card {
            background: rgba(30, 8, 11, 0.7);
            border: 1px solid rgba(212, 160, 23, 0.25);
            border-radius: 16px;
            backdrop-filter: blur(12px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.5);
        }
        .feature-icon {
            width: 50px;
            height: 50px;
            background: rgba(212, 160, 23, 0.1);
            border: 1px solid rgba(212, 160, 23, 0.3);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #d4a017;
            font-size: 1.25rem;
            margin-bottom: 1rem;
        }
    </style>
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-custom py-3">
        <div class="container">
            <a class="navbar-brand serif-font fw-bold text-gold fs-3" href="#">Perpustakaan Digital</a>
            <div>
                <a href="{{ route('login') }}" class="btn btn-outline-gold btn-sm px-4 me-2 rounded-3">Masuk</a>
                <a href="{{ route('register') }}" class="btn btn-gold btn-sm px-4 rounded-3">Daftar</a>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <div class="container my-auto py-5">
        <div class="row align-items-center g-5">
            <div class="col-lg-7 text-center text-lg-start">
                <span class="badge bg-outline-gold text-gold border border-warning px-3 py-2 rounded-pill mb-3">
                    Akses Literasi Tanpa Batas
                </span>
                <h1 class="display-4 serif-font fw-bold text-white mb-3">
                    Jelajahi Dunia Pengetahuan Dalam <span class="text-gold">Satu Genggaman</span>
                </h1>
                <p class="lead text-white-50 mb-4 me-lg-5">
                    Platform perpustakaan digital modern untuk memudahkan siswa dan anggota dalam meminjam, membaca, serta mengelola koleksi buku secara praktis dan efisien.
                </p>
                <div class="d-flex flex-wrap justify-content-center justify-content-lg-start gap-3">
                    <a href="{{ route('login') }}" class="btn btn-gold btn-lg px-4 py-2 rounded-3 fs-6">Mulai Pinjam Buku</a>
                    <a href="{{ route('register') }}" class="btn btn-outline-gold btn-lg px-4 py-2 rounded-3 fs-6">Buat Akun Siswa</a>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="hero-card p-4 p-md-5">
                    <h3 class="serif-font text-gold mb-4">Keunggulan Layanan</h3>
                    
                    <div class="mb-4 d-flex align-items-start gap-3">
                        <div class="feature-icon flex-shrink-0">📚</div>
                        <div>
                            <h6 class="fw-bold text-white mb-1">Koleksi Lengkap</h6>
                            <p class="small text-white-50 m-0">Akses ratusan buku pelajaran, fiksi, dan ilmu pengetahuan dengan stok ter-update.</p>
                        </div>
                    </div>

                    <div class="mb-4 d-flex align-items-start gap-3">
                        <div class="feature-icon flex-shrink-0">⚡</div>
                        <div>
                            <h6 class="fw-bold text-white mb-1">Peminjaman Cepat</h6>
                            <p class="small text-white-50 m-0">Proses peminjaman otomatis via sistem tanpa perlu antre di ruang perpustakaan.</p>
                        </div>
                    </div>

                    <div class="d-flex align-items-start gap-3">
                        <div class="feature-icon flex-shrink-0">🔄</div>
                        <div>
                            <h6 class="fw-bold text-white mb-1">Pantau Riwayat Realtime</h6>
                            <p class="small text-white-50 m-0">Cek status peminjaman, batas waktu, dan pengembalian langsung dari dashboard kamu.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="text-center py-3 border-top border-secondary border-opacity-25 text-white-50 small">
        &copy; {{ date('Y') }} Perpustakaan Digital. All rights reserved.
    </footer>

</body>
</html>