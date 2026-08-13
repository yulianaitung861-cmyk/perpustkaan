<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi - Perpustakaan Digital</title>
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
        .card-custom {
            background: rgba(30, 8, 11, 0.85);
            border: 1px solid rgba(212, 160, 23, 0.25);
            backdrop-filter: blur(10px);
            border-radius: 16px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.6);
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
        .form-control {
            background-color: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(212, 160, 23, 0.3);
            color: #fceee9;
        }
        .form-control:focus {
            background-color: rgba(255, 255, 255, 0.1);
            border-color: #ffd700;
            color: #fff;
            box-shadow: 0 0 10px rgba(212, 160, 23, 0.3);
        }
        .text-gold {
            color: #d4a017;
        }
        a.text-gold:hover {
            color: #ffd700;
            text-decoration: underline !important;
        }
    </style>
</head>
<body class="d-flex align-items-center justify-content-center p-3">
    <div class="container my-4">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card card-custom p-4">
                    <div class="text-center mb-4">
                        <h2 class="serif-font fw-bold text-gold mb-1">Registrasi Siswa</h2>
                        <p class="text-white-50 small text-uppercase tracking-wider">Bergabung dengan Perpustakaan Digital</p>
                    </div>

                    @if($errors->any())
                        <div class="alert alert-danger bg-transparent text-danger border-danger">
                            <ul class="mb-0 small">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('register.post') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label text-gold small fw-semibold">NAMA LENGKAP</label>
                            <input type="text" name="nama" class="form-control" placeholder="Nama siswa" required value="{{ old('nama') }}">
                        </div>

                        <div class="mb-3">
                            <label class="form-label text-gold small fw-semibold">KELAS</label>
                            <input type="text" name="kelas" class="form-control" placeholder="Contoh: XII RPL 1" required value="{{ old('kelas') }}">
                        </div>

                        <div class="mb-3">
                            <label class="form-label text-gold small fw-semibold">USERNAME</label>
                            <input type="text" name="username" class="form-control" placeholder="Pilih username" required value="{{ old('username') }}">
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label text-gold small fw-semibold">PASSWORD</label>
                                <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                            </div>
                            <div class="col-md-6 mb-4">
                                <label class="form-label text-gold small fw-semibold">KONFIRMASI PASSWORD</label>
                                <input type="password" name="password_confirmation" class="form-control" placeholder="••••••••" required>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-crimson w-100 py-2 rounded-3 text-uppercase fw-bold">Register Now</button>
                    </form>

                    <div class="text-center mt-4 pt-3 border-top border-secondary">
                        <span class="text-white-50 small">Sudah memiliki akun?</span> 
                        <a href="{{ route('login') }}" class="text-gold text-decoration-none small fw-bold">Login Sekarang</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>