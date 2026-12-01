<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Kata Sandi - Klinik Rawat Jalan</title>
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
            <div class="col-md-5">
                <div class="auth-left">
                    <div>
                        <div class="d-inline-flex align-items-center justify-content-center bg-success text-white rounded-3 mb-4" style="width:44px;height:44px;">
                            <i class="bi bi-shield-lock-fill fs-5"></i>
                        </div>
                        <h4 class="fw-bold text-dark mb-2">Pemulihan Akses Akun</h4>
                        <p class="text-secondary small mb-0">
                            Atur ulang kata sandi akun petugas klinik Anda dengan cepat dan aman.
                        </p>
                    </div>
                    <div>
                        <a href="{{ route('login') }}" class="btn btn-sm btn-light rounded-3 fw-semibold">
                            <i class="bi bi-arrow-left me-1"></i> Kembali ke Halaman Login
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-md-7 p-4 p-md-5">
                <h4 class="fw-bold mb-1">Reset Kata Sandi</h4>
                <p class="text-muted small mb-4">Masukkan email terdaftar dan buat kata sandi baru.</p>

                @if($errors->any())
                    <div class="alert alert-danger small py-2">
                        <ul class="mb-0 ps-3">
                            @foreach($errors->all() as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('password.update') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Email Terdaftar</label>
                        <input type="email" name="email" value="{{ old('email') }}" class="form-control py-2" placeholder="admin@klinik.test" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Kata Sandi Baru</label>
                        <input type="password" name="password" class="form-control py-2" placeholder="Minimal 6 karakter" required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label small fw-semibold">Konfirmasi Kata Sandi Baru</label>
                        <input type="password" name="password_confirmation" class="form-control py-2" placeholder="Ulangi kata sandi baru" required>
                    </div>

                    <button type="submit" class="btn btn-emerald w-100">Simpan Kata Sandi Baru</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>