<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Buku - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;800&family=Plus+Jakarta+Sans:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body { background: #120204; font-family: 'Plus Jakarta Sans', sans-serif; color: #fceee9; min-height: 100vh; }
        .serif-font { font-family: 'Playfair Display', serif; }
        .card-custom { background: rgba(30, 8, 11, 0.9); border: 1px solid rgba(212, 160, 23, 0.3); border-radius: 12px; }
        .text-gold { color: #d4a017; }
        .btn-crimson { background: linear-gradient(45deg, #800e13, #ad121a); color: #fff; border: 1px solid #d4a017; }
        .form-control { background-color: rgba(255,255,255,0.05); border: 1px solid rgba(212,160,23,0.3); color: #fff; }
        .form-control:focus { background-color: rgba(255,255,255,0.1); color: #fff; }
    </style>
</head>
<body class="p-4">
    <div class="container" style="max-width: 600px;">
        <div class="card card-custom p-4">
            <h3 class="serif-font text-gold mb-4 text-center">Edit Data Buku</h3>
            <form action="{{ route('admin.buku.update', $buku->id_buku) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label class="form-label text-gold small">JUDUL BUKU</label>
                    <input type="text" name="judul_buku" class="form-control" value="{{ $buku->judul_buku }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label text-gold small">PENGARANG</label>
                    <input type="text" name="pengarang" class="form-control" value="{{ $buku->pengarang }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label text-gold small">PENERBIT</label>
                    <input type="text" name="penerbit" class="form-control" value="{{ $buku->penerbit }}" required>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label text-gold small">TAHUN TERBIT</label>
                        <input type="number" name="tahun_terbit" class="form-control" value="{{ $buku->tahun_terbit }}" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label text-gold small">STOK</label>
                        <input type="number" name="stok" class="form-control" value="{{ $buku->stok }}" required>
                    </div>
                </div>
                <div class="d-flex justify-content-between mt-4">
                    <a href="{{ route('admin.buku.index') }}" class="btn btn-outline-secondary">Batal</a>
                    <button type="submit" class="btn btn-crimson">Perbarui Buku</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>