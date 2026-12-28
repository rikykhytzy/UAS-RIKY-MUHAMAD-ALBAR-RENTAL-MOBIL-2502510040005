<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Petugas — Rental Mobil</title>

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
                    <i class="bi bi-car-front-fill"></i>
                </div>
                <span class="badge rounded-pill px-3 py-1.5 mb-3" style="background: rgba(255,255,255,0.16); color: #e0f2fe;">
                    DriveFleet SaaS
                </span>
                <h3 class="fw-bold mb-2">Kelola armada &amp; rental lebih cepat.</h3>
                <p class="text-white-50 small mb-0">
                    Pantau status mobil, pelanggan, dan transaksi harian dalam satu dashboard terpusat.
                </p>
            </div>
            <div class="small text-white-50 mt-4 pt-3 border-top border-white border-opacity-15">
                Panel khusus petugas &amp; admin terverifikasi.
            </div>
        </div>

        <div class="col-lg-7 p-4 p-sm-5 d-flex flex-column justify-content-center">
            <div class="mb-4">
                <h4 class="fw-bold mb-1">Masuk ke Akun</h4>
                <p class="text-secondary small mb-0">Masukkan email dan password petugas Anda.</p>
            </div>

            @if (session('success'))
                <div class="alert alert-success border-0 rounded-3 small py-2">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger border-0 rounded-3 small py-2">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('login.post') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label for="email" class="form-label small fw-semibold">Email Petugas</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0"><i class="bi bi-envelope"></i></span>
                        <input type="email"
                               id="email"
                               name="email"
                               class="form-control border-start-0 bg-light"
                               value="{{ old('email') }}"
                               placeholder="admin@rental.com"
                               required
                               autofocus>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label small fw-semibold">Password</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0"><i class="bi bi-lock"></i></span>
                        <input type="password"
                               id="password"
                               name="password"
                               class="form-control border-start-0 border-end-0 bg-light"
                               placeholder="••••••••"
                               required>
                        <button type="button" class="input-group-text bg-light border-start-0 text-secondary" id="togglePwd" aria-label="Tampilkan password">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div class="form-check m-0">
                        <input class="form-check-input" type="checkbox" name="remember" id="remember">
                        <label class="form-check-label small text-secondary" for="remember">
                            Ingat saya
                        </label>
                    </div>
                    <a href="{{ route('register') }}" class="small fw-semibold text-decoration-none">
                        Daftar petugas baru
                    </a>
                </div>

                <button type="submit" class="btn btn-brand w-100">
                    <i class="bi bi-box-arrow-in-right me-1"></i> Masuk
                </button>
            </form>
        </div>
    </div>

    <script>
        const togglePwd = document.getElementById('togglePwd');
        const pwdInput = document.getElementById('password');
        togglePwd?.addEventListener('click', () => {
            const isPwd = pwdInput.type === 'password';
            pwdInput.type = isPwd ? 'text' : 'password';
            togglePwd.innerHTML = isPwd ? '<i class="bi bi-eye-slash"></i>' : '<i class="bi bi-eye"></i>';
        });
    </script>
</body>
</html>