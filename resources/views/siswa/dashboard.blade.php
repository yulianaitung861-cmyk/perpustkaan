<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Siswa - Perpustakaan Digital</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;800&family=Plus+Jakarta+Sans:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body { background: linear-gradient(135deg, #1f0508 0%, #4a0d13 50%, #120204 100%); font-family: 'Plus Jakarta Sans', sans-serif; color: #fceee9; min-height: 100vh; }
        .serif-font { font-family: 'Playfair Display', serif; }
        .navbar-custom { background: rgba(30, 8, 11, 0.95); border-bottom: 1px solid rgba(212, 160, 23, 0.3); }
        .card-custom { background: rgba(30, 8, 11, 0.85); border: 1px solid rgba(212, 160, 23, 0.25); border-radius: 12px; }
        .text-gold { color: #d4a017; }
        .btn-crimson { background: linear-gradient(45deg, #800e13, #ad121a); color: #fff; border: 1px solid #d4a017; }
        .btn-crimson:hover { color: #ffd700; }
        .table-dark-custom { background-color: transparent; color: #fceee9; }
        .table-dark-custom th { color: #d4a017; border-bottom: 2px solid rgba(212, 160, 23, 0.3); }
        .table-dark-custom td { border-bottom: 1px solid rgba(255, 255, 255, 0.05); }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-custom mb-4 py-3">
        <div class="container">
            <a class="navbar-brand serif-font fw-bold text-gold fs-4" href="#">Perpustakaan Digital</a>
            <div class="d-flex align-items-center">
                <span class="text-white-50 me-3 small">Selamat Datang, <strong class="text-gold">{{ session('nama') }}</strong></span>
                <form action="{{ route('logout') }}" method="POST" class="m-0">
                    @csrf
                    <button type="submit" class="btn btn-crimson btn-sm px-3 rounded-3">Logout</button>
                </form>
            </div>
        </div>
    </nav>

    <div class="container">
        @if(session('success'))
            <div class="alert alert-success bg-transparent text-success border-success mb-4">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger bg-transparent text-danger border-danger mb-4">{{ session('error') }}</div>
        @endif

        <!-- Daftar Buku Tersedia -->
        <div class="card card-custom p-4 mb-5">
            <h4 class="serif-font text-gold mb-3">Daftar Buku Tersedia</h4>
            <div class="table-responsive">
                <table class="table table-dark-custom align-middle">
                    <thead>
                        <tr>
                            <th>Judul Buku</th>
                            <th>Pengarang</th>
                            <th>Penerbit</th>
                            <th>Stok</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($buku as $item)
                        <tr>
                            <td class="fw-bold">{{ $item->judul_buku }}</td>
                            <td>{{ $item->pengarang }}</td>
                            <td>{{ $item->penerbit }}</td>
                            <td><span class="badge bg-warning text-dark">{{ $item->stok }}</span></td>
                            <td>
                                @if($item->stok > 0)
                                    <form action="{{ route('siswa.pinjam', $item->id_buku) }}" method="POST">
                                        @csrf
                                        <button class="btn btn-sm btn-crimson">Pinjam Buku</button>
                                    </form>
                                @else
                                    <button class="btn btn-sm btn-secondary" disabled>Stok Habis</button>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center text-white-50 py-3">Belum ada buku tersedia.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Riwayat Peminjaman -->
        <div class="card card-custom p-4 mb-5">
            <h4 class="serif-font text-gold mb-3">Riwayat Peminjaman Anda</h4>
            <div class="table-responsive">
                <table class="table table-dark-custom align-middle">
                    <thead>
                        <tr>
                            <th>Judul Buku</th>
                            <th>Tanggal Pinjam</th>
                            <th>Batas Kembali</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($riwayatPeminjaman as $trans)
                        <tr>
                            <td>{{ $trans->buku->judul_buku ?? 'Buku Dihapus' }}</td>
                            <td>{{ $trans->tanggal_pinjam }}</td>
                            <td>{{ $trans->tanggal_kembali }}</td>
                            <td>
                                @if($trans->status === 'Dipinjam')
                                    <span class="badge bg-danger">Dipinjam</span>
                                @else
                                    <span class="badge bg-success">Dikembalikan</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center text-white-50 py-3">Belum ada riwayat peminjaman.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>