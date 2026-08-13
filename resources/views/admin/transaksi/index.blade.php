<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Transaksi - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;800&family=Plus+Jakarta+Sans:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body { background: #120204; font-family: 'Plus Jakarta Sans', sans-serif; color: #fceee9; }
        .serif-font { font-family: 'Playfair Display', serif; }
        .card-custom { background: rgba(30, 8, 11, 0.9); border: 1px solid rgba(212, 160, 23, 0.3); border-radius: 12px; }
        .text-gold { color: #d4a017; }
        .btn-crimson { background: linear-gradient(45deg, #800e13, #ad121a); color: #fff; border: 1px solid #d4a017; }
        .table-dark-custom { background-color: transparent; color: #fceee9; }
        .table-dark-custom th { color: #d4a017; border-bottom: 2px solid rgba(212, 160, 23, 0.3); }
        .table-dark-custom td { border-bottom: 1px solid rgba(255, 255, 255, 0.05); }
    </style>
</head>
<body class="p-4">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="serif-font text-gold">Kelola Transaksi Peminjaman</h2>
            <a href="{{ route('dashboard.admin') }}" class="btn btn-outline-light btn-sm">Dashboard</a>
        </div>

        @if(session('success'))
            <div class="alert alert-success bg-transparent text-success border-success mb-4">{{ session('success') }}</div>
        @endif

        <div class="card card-custom p-4">
            <div class="table-responsive">
                <table class="table table-dark-custom align-middle">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Siswa</th>
                            <th>Judul Buku</th>
                            <th>Tgl Pinjam</th>
                            <th>Tgl Kembali</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($transaksi as $index => $item)
                        <tr>
                            <td>{{ $transaksi->firstItem() + $index }}</td>
                            <td>{{ $item->anggota->nama ?? '-' }}</td>
                            <td>{{ $item->buku->judul_buku ?? '-' }}</td>
                            <td>{{ $item->tanggal_pinjam }}</td>
                            <td>{{ $item->tanggal_kembali }}</td>
                            <td>
                                @if($item->status === 'Dipinjam')
                                    <span class="badge bg-danger">Dipinjam</span>
                                @else
                                    <span class="badge bg-success">Dikembalikan</span>
                                @endif
                            </td>
                            <td>
                                @if($item->status === 'Dipinjam')
                                    <form action="{{ route('admin.transaksi.kembalikan', $item->id_transaksi) }}" method="POST">
                                        @csrf
                                        <button class="btn btn-sm btn-outline-warning">Proses Kembali</button>
                                    </form>
                                @else
                                    <span class="text-white-50 small">-</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center text-white-50 py-4">Belum ada transaksi.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-3">
                {{ $transaksi->links() }}
            </div>
        </div>
    </div>
</body>
</html>