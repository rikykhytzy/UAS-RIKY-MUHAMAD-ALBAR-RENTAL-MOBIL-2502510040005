<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Petugas — Rental Mobil</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
            min-height: 100vh;
            background:
                radial-gradient(900px 500px at 15% 10%, rgba(37, 99, 235, 0.28), transparent 60%),
                radial-gradient(700px 450px at 85% 90%, rgba(6, 182, 212, 0.22), transparent 55%),
                #0b1222;
            display: grid;
            place-items: center;
            padding: 1.5rem;
        }

        .auth-shell {
            width: 100%;
            max-width: 920px;
            background: #ffffff;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 28px 70px -18px rgba(0, 0, 0, 0.55);
        }

        .auth-side {
            background: linear-gradient(155deg, #0f172a 0%, #1d4ed8 60%, #0284c7 100%);
            color: #fff;
            padding: 3rem 2.5rem;
        }

        .brand-mark {
            width: 46px;
            height: 46px;
            border-radius: 13px;
            background: rgba(255, 255, 255, 0.16);
            border: 1px solid rgba(255, 255, 255, 0.24);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.35rem;
        }

        .btn-brand {
            background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
            border: none;
            color: #fff;
            font-weight: 600;
            padding: 0.72rem;
            border-radius: 12px;
        }

        .btn-brand:hover {
            color: #fff;
            filter: brightness(1.06);
        }
    </style>
</head>
<body>
    <div class="auth-shell row g-0">
        <div class="col-lg-5 auth-side d-flex flex-column justify-content-between">
            <div>
                <div class="brand-mark mb-4">
                    <i class="bi bi-person-plus-fill"></i>
                </div>
                <span class="badge rounded-pill px-3 py-1.5 mb-3" style="background: rgba(255,255,255,0.16); color: #e0f2fe;">
                    Onboarding Petugas
                </span>
                <h3 class="fw-bold mb-2">Buat akun operasional baru.</h3>
                <p class="text-white-50 small mb-0">
                    Daftarkan petugas untuk mencatat transaksi rental, memperbarui status mobil, dan mengelola pelanggan.
                </p>
            </div>
            <div class="small text-white-50 mt-4 pt-3 border-top border-white border-opacity-15">
                Password minimal 8 karakter &amp; disimpan ter-enkripsi.
            </div>
        </div>

        <div class="col-lg-7 p-4 p-sm-5 d-flex flex-column justify-content-center">
            <div class="mb-4">
                <h4 class="fw-bold mb-1">Registrasi Petugas</h4>
                <p class="text-secondary small mb-0">Lengkapi data di bawah ini untuk membuat akun.</p>
            </div>

            @if ($errors->any())
                <div class="alert alert-danger border-0 rounded-3 small py-2">
                    <ul class="mb-0 ps-3">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('register.post') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label for="nama" class="form-label small fw-semibold">Nama Lengkap</label>
                    <input type="text"
                           id="nama"
                           name="nama"
                           class="form-control bg-light"
                           value="{{ old('nama') }}"
                           placeholder="Contoh: Riky Muhamad Albar"
                           required
                           autofocus>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label for="email" class="form-label small fw-semibold">Email</label>
                        <input type="email"
                               id="email"
                               name="email"
                               class="form-control bg-light"
                               value="{{ old('email') }}"
                               placeholder="petugas@rental.com"
                               required>
                    </div>
                    <div class="col-md-6">
                        <label for="keterangan" class="form-label small fw-semibold">Keterangan / Jabatan</label>
                        <input type="text"
                               id="keterangan"
                               name="keterangan"
                               class="form-control bg-light"
                               value="{{ old('keterangan') }}"
                               placeholder="Admin / Kasir Shift Pagi">
                    </div>
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label for="password" class="form-label small fw-semibold">Password</label>
                        <input type="password"
                               id="password"
                               name="password"
                               class="form-control bg-light"
                               placeholder="Minimal 8 karakter"
                               required>
                    </div>
                    <div class="col-md-6">
                        <label for="password_confirmation" class="form-label small fw-semibold">Konfirmasi Password</label>
                        <input type="password"
                               id="password_confirmation"
                               name="password_confirmation"
                               class="form-control bg-light"
                               placeholder="Ulangi password"
                               required>
                    </div>
                </div>

                <button type="submit" class="btn btn-brand w-100 mb-3">
                    <i class="bi bi-check2-circle me-1"></i> Daftar &amp; Masuk
                </button>

                <div class="text-center small text-secondary">
                    Sudah punya akun?
                    <a href="{{ route('login') }}" class="fw-semibold text-decoration-none">Masuk di sini</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>