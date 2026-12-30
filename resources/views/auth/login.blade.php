<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — Layanan Aduan Stok</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center min-vh-100">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-4">
                <div class="card shadow-sm border-0">
                    <div class="card-body p-4">
                        <h4 class="fw-bold text-center mb-1">AduanStok</h4>
                        <p class="text-muted text-center small mb-4">Sistem Informasi Layanan Aduan Stok Barang</p>

                        @if ($errors->any())
                            <div class="alert alert-danger py-2 small">{{ $errors->first() }}</div>
                        @endif

                        <form method="POST" action="{{ route('login.post') }}">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" value="{{ old('email') }}" class="form-control" required autofocus>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Password</label>
                                <input type="password" name="password" class="form-control" required>
                            </div>
                            <button class="btn btn-primary w-100">Masuk</button>
                        </form>
                        <p class="text-center small mt-3 mb-0">
                            Belum punya akun? <a href="{{ route('register') }}">Daftar</a>
                        </p>
                    </div>
                </div>
                <p class="text-muted text-center small mt-3">
                    Demo Admin: <code>admin@perusahaan.com</code> / <code>password</code><br>
                    Demo Karyawan: <code>karyawan@perusahaan.com</code> / <code>password</code>
                </p>
            </div>
        </div>
    </div>
</body>
</html>
