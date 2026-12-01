<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - Sistem Informasi Klinik Rawat Jalan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        @font-face {
            font-family: 'PetrovSans';
            src: url("{{ asset('Fonts/petrov_sans/PetrovSans-Regular.ttf') }}") format('truetype');
            font-weight: 400;
        }
        @font-face {
            font-family: 'PetrovSans';
            src: url("{{ asset('Fonts/petrov_sans/PetrovSans-Bold.ttf') }}") format('truetype');
            font-weight: 700;
        }
        body {
            font-family: 'PetrovSans', system-ui, sans-serif;
            background-color: #EFF3F6;
            min-height: 100vh;
            display: grid;
            place-items: center;
            padding: 1.5rem;
        }
        .auth-card {
            max-width: 860px;
            width: 100%;
            background: #fff;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 20px 40px rgba(15, 23, 42, 0.07);
        }
        .auth-left {
            background: linear-gradient(160deg, #E8F8F2 0%, #D4F3E7 100%);
            padding: 2.75rem 2.25rem;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            height: 100%;
        }
        .btn-emerald {
            background-color: #10B981;
            border-color: #10B981;
            color: #fff;
            font-weight: 600;
            padding: 0.65rem;
            border-radius: 10px;
        }
        .btn-emerald:hover {
            background-color: #059669;
            color: #fff;
        }
    </style>
</head>
<body>
    <div class="auth-card">
        <div class="row g-0">
            <!-- Panel Kiri Mint Green -->
            <div class="col-md-5">
                <div class="auth-left">
                    <div>
                        <div class="d-inline-flex align-items-center justify-content-center bg-success text-white rounded-3 mb-4" style="width:44px;height:44px;">
                            <i class="bi bi-heart-pulse-fill fs-5"></i>
                        </div>
                        <h4 class="fw-bold text-dark mb-2">Sistem Informasi Klinik Rawat Jalan</h4>
                        <p class="text-secondary small mb-0">
                            Platform terpadu pengelolaan direktori tenaga medis, pasien, farmasi, dan poliklinik.
                        </p>
                    </div>
                    <div class="bg-white bg-opacity-75 rounded-3 p-3 mt-4 small">
                        <div class="fw-semibold text-dark mb-1">Akun Demo Modul B:</div>
                        <div class="text-muted">Email: <code>admin@klinik.test</code></div>
                        <div class="text-muted">Sandi: <code>password</code></div>
                    </div>
                </div>
            </div>

            <!-- Panel Kanan Form Login -->
            <div class="col-md-7 p-4 p-md-5">
                <h4 class="fw-bold mb-1">Selamat Datang Kembali</h4>
                <p class="text-muted small mb-4">Masuk menggunakan akun petugas klinik untuk mengelola data.</p>

                @if(session('status'))
                    <div class="alert alert-success small py-2">{{ session('status') }}</div>
                @endif

                @if($errors->any())
                    <div class="alert alert-danger small py-2">{{ $errors->first() }}</div>
                @endif

                <form action="{{ route('login.post') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Alamat Email</label>
                        <input type="email" name="email" value="{{ old('email', 'admin@klinik.test') }}" class="form-control py-2" placeholder="nama@klinik.test" required autofocus>
                    </div>

                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <label class="form-label small fw-semibold mb-0">Kata Sandi</label>
                            <a href="{{ route('password.request') }}" class="small text-success text-decoration-none fw-semibold">
                                Lupa Password?
                            </a>
                        </div>
                        <input type="password" name="password" class="form-control py-2" placeholder="••••••••" required>
                    </div>

                    <div class="form-check mb-4">
                        <input class="form-check-input" type="checkbox" name="remember" id="remember">
                        <label class="form-check-label small text-muted" for="remember">Ingat sesi saya</label>
                    </div>

                    <button type="submit" class="btn btn-emerald w-100">Masuk ke Dashboard</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
