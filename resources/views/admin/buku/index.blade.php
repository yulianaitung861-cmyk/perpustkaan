<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Data Buku - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;800&family=Plus+Jakarta+Sans:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body { background: #120204; font-family: 'Plus Jakarta Sans', sans-serif; color: #fceee9; }
        .serif-font { font-family: 'Playfair Display', serif; }
        .card-custom { background: rgba(30, 8, 11, 0.9); border: 1px solid rgba(212, 160, 23, 0.3); border-radius: 12px; }
        .text-gold { color: #d4a017; }
        .btn-crimson { background: linear-gradient(45deg, #800e13, #ad121a); color: #fff; border: 1px solid #d4a017; }
        .btn-crimson:hover { color: #ffd700; }
        .table-dark-custom { background-color: transparent; color: #fceee9; }
        .table-dark-custom th { color: #d4a017; border-bottom: 2px solid rgba(212, 160, 23, 0.3); }
        .table-dark-custom td { border-bottom: 1px solid rgba(255, 255, 255, 0.05); }
        .form-control { background-color: rgba(255,255,255,0.05); border: 1px solid rgba(212,160,23,0.3); color: #fff; }
        .form-control:focus { background-color: rgba(255,255,255,0.1); color: #fff; }
    </style>
</head>
<body class="p-4">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="serif-font text-gold">Kelola Data Buku</h2>
            <div>
                <a href="{{ route('dashboard.admin') }}" class="btn btn-outline-light btn-sm me-2">Dashboard</a>
                <a href="{{ route('admin.buku.create') }}" class="btn btn-crimson btn-sm">+ Tambah Buku</a>
            </div>
        </div>

        @if(session('success'))
            <div class="alert alert-success bg-transparent text-success border-success">{{ session('success') }}</div>
        @endif

        <div class="card card-custom p-4">
            <form action="{{ route('admin.buku.index') }}" method="GET" class="mb-4">
                <div class="input-group">
                    <input type="text" name="search" class="form-control" placeholder="Cari judul, pengarang, atau penerbit..." value="{{ $search }}">
                    <button class="btn btn-crimson" type="submit">Cari</button>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-dark-custom align-middle">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Judul Buku</th>
                            <th>Pengarang</th>
                            <th>Penerbit</th>
                            <th>Tahun</th>
                            <th>Stok</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($buku as $index => $item)
                        <tr>
                            <td>{{ $buku->firstItem() + $index }}</td>
                            <td class="fw-bold">{{ $item->judul_buku }}</td>
                            <td>{{ $item->pengarang }}</td>
                            <td>{{ $item->penerbit }}</td>
                            <td>{{ $item->tahun_terbit }}</td>
                            <td><span class="badge bg-warning text-dark">{{ $item->stok }}</span></td>
                            <td>
                                <a href="{{ route('admin.buku.edit', $item->id_buku) }}" class="btn btn-sm btn-outline-warning">Edit</a>
                                <form action="{{ route('admin.buku.destroy', $item->id_buku) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus buku ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger">Hapus</button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center text-white-50 py-4">Data buku tidak ditemukan.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-3">
                {{ $buku->links() }}
            </div>
        </div>
    </div>
</body>
</html>