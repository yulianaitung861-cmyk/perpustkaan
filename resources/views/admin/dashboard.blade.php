<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Perpustakaan Digital</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,600;0,800;1,400&family=Plus+Jakarta+Sans:wght@300;400;600&display=swap" rel="stylesheet">
    
    <style>
        body {
            background: linear-gradient(135deg, #1f0508 0%, #4a0d13 50%, #120204 100%);
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: #fceee9;
            min-height: 100vh;
        }
        .serif-font {
            font-family: 'Playfair Display', serif;
        }
        .navbar-custom {
            background: rgba(30, 8, 11, 0.95);
            border-bottom: 1px solid rgba(212, 160, 23, 0.3);
            backdrop-filter: blur(10px);
        }
        .card-custom {
            background: rgba(30, 8, 11, 0.85);
            border: 1px solid rgba(212, 160, 23, 0.25);
            backdrop-filter: blur(10px);
            border-radius: 16px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.5);
            transition: transform 0.3s ease, border-color 0.3s ease;
        }
        .card-custom:hover {
            transform: translateY(-5px);
            border-color: rgba(212, 160, 23, 0.6);
        }
        .btn-crimson {
            background: linear-gradient(45deg, #800e13, #ad121a);
            color: #fff;
            border: 1px solid #d4a017;
            font-family: 'Playfair Display', serif;
            letter-spacing: 1px;
            transition: all 0.3s ease;
        }
        .btn-crimson:hover {
            background: linear-gradient(45deg, #ad121a, #640d14);
            color: #ffd700;
            box-shadow: 0 0 15px rgba(173, 18, 26, 0.6);
        }
        .btn-outline-gold {
            color: #d4a017;
            border-color: #d4a017;
        }
        .btn-outline-gold:hover {
            background-color: #d4a017;
            color: #120204;
        }
        .text-gold {
            color: #d4a017;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-custom mb-5 py-3">
        <div class="container">
            <a class="navbar-brand serif-font fw-bold text-gold fs-4" href="#">Perpustakaan Digital</a>
            <div class="d-flex align-items-center">
                <span class="text-white-50 me-3 small">Logged in as: <strong class="text-gold">{{ session('username') }}</strong></span>
                <form action="{{ route('logout') }}" method="POST" class="m-0">
                    @csrf
                    <button type="submit" class="btn btn-crimson btn-sm px-3 rounded-3">Logout</button>
                </form>
            </div>
        </div>
    </nav>

    <div class="container">
        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="serif-font fw-bold text-gold mb-1">Admin Dashboard</h2>
                <p class="text-white-50 small">Ringkasan statistik & menu pengolahan data perpustakaan</p>
            </div>
            <div>
                <a href="{{ route('admin.buku.index') }}" class="btn btn-crimson px-4 py-2 rounded-3 text-uppercase fw-bold">
                    Kelola Buku
                </a>
            </div>
        </div>

        @if(session('success'))
            <div class="alert alert-success bg-transparent text-success border-success mb-4">{{ session('success') }}</div>
        @endif

        <!-- Cards Metrics -->
        <div class="row g-4 mb-5">
            <div class="col-md-3">
                <div class="card card-custom p-4 text-center">
                    <p class="text-gold small fw-semibold text-uppercase tracking-wider mb-2">Total Koleksi Buku</p>
                    <h1 class="serif-font fw-bold display-5 text-white mb-0">{{ $totalBuku }}</h1>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card card-custom p-4 text-center">
                    <p class="text-gold small fw-semibold text-uppercase tracking-wider mb-2">Total Anggota Siswa</p>
                    <h1 class="serif-font fw-bold display-5 text-white mb-0">{{ $totalAnggota }}</h1>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card card-custom p-4 text-center">
                    <p class="text-gold small fw-semibold text-uppercase tracking-wider mb-2">Sedang Dipinjam</p>
                    <h1 class="serif-font fw-bold display-5 text-white mb-0">{{ $bukuDipinjam }}</h1>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card card-custom p-4 text-center">
                    <p class="text-gold small fw-semibold text-uppercase tracking-wider mb-2">Total Transaksi</p>
                    <h1 class="serif-font fw-bold display-5 text-white mb-0">{{ $totalTransaksi }}</h1>
                </div>
            </div>
        </div>

        <!-- Quick Access Menu -->
        <div class="card card-custom p-4">
            <h4 class="serif-font text-gold mb-3">Akses Cepat Modul</h4>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('admin.buku.index') }}" class="btn btn-outline-gold">Data Buku</a>
                <a href="{{ route('admin.anggota.index') }}" class="btn btn-outline-gold">Data Anggota</a>
                <a href="{{ route('admin.transaksi.index') }}" class="btn btn-outline-gold">Transaksi Peminjaman</a>
            </div>
        </div>
    </div>
</body>
</html>