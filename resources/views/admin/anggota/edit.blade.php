<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Anggota - Admin</title>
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
            <h3 class="serif-font text-gold mb-4 text-center">Edit Data Anggota</h3>
            <form action="{{ route('admin.anggota.update', $anggota->id_anggota) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label class="form-label text-gold small">NAMA LENGKAP</label>
                    <input type="text" name="nama" class="form-control" value="{{ $anggota->nama }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label text-gold small">KELAS</label>
                    <input type="text" name="kelas" class="form-control" value="{{ $anggota->kelas }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label text-gold small">USERNAME</label>
                    <input type="text" name="username" class="form-control" value="{{ $anggota->username }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label text-gold small">PASSWORD BARU (Opsional)</label>
                    <input type="password" name="password" class="form-control" placeholder="Kosongkan jika tidak ingin mengubah password">
                </div>
                <div class="d-flex justify-content-between mt-4">
                    <a href="{{ route('admin.anggota.index') }}" class="btn btn-outline-secondary">Batal</a>
                    <button type="submit" class="btn btn-crimson">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>