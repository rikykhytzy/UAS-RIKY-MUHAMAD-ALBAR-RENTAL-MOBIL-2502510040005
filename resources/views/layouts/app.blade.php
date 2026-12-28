<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') — DriveFleet</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --bg-canvas: #f3f6fb;
            --surface: #ffffff;
            --ink-primary: #0f172a;
            --ink-muted: #64748b;
            --border-subtle: rgba(15, 23, 42, 0.08);
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            background:
                radial-gradient(960px 440px at 8% -12%, rgba(37, 99, 235, 0.10), transparent 60%),
                radial-gradient(760px 400px at 94% -5%, rgba(6, 182, 212, 0.09), transparent 55%),
                var(--bg-canvas);
            color: var(--ink-primary);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* Navbar komersial */
        .saas-navbar {
            background: rgba(11, 18, 34, 0.94);
            backdrop-filter: blur(14px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            padding-top: 0.7rem;
            padding-bottom: 0.7rem;
        }

        .brand-mark {
            width: 36px;
            height: 36px;
            border-radius: 11px;
            background: linear-gradient(135deg, #2563eb 0%, #06b6d4 100%);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: 1.05rem;
            box-shadow: 0 8px 20px rgba(37, 99, 235, 0.38);
            flex-shrink: 0;
        }

        .brand-badge {
            font-size: 0.65rem;
            letter-spacing: 0.06em;
            padding: 0.22rem 0.52rem;
            border-radius: 999px;
            background: rgba(56, 189, 248, 0.16);
            color: #7dd3fc;
            border: 1px solid rgba(56, 189, 248, 0.28);
            font-weight: 700;
        }

        .nav-pill-group {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 14px;
            padding: 0.25rem;
        }

        .saas-navbar .nav-link {
            color: rgba(255, 255, 255, 0.72);
            font-weight: 500;
            font-size: 0.88rem;
            border-radius: 10px;
            padding: 0.48rem 0.9rem;
            display: inline-flex;
            align-items: center;
            gap: 0.42rem;
            white-space: nowrap;
            transition: all 0.16s ease;
        }

        .saas-navbar .nav-link:hover {
            color: #fff;
            background: rgba(255, 255, 255, 0.08);
        }

        .saas-navbar .nav-link.active {
            color: #fff;
            background: linear-gradient(135deg, #2563eb 0%, #0284c7 100%);
            box-shadow: 0 6px 16px rgba(37, 99, 235, 0.35);
        }

        .user-chip {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            max-width: 210px;
            padding: 0.42rem 0.8rem;
            border-radius: 11px;
            background: rgba(255, 255, 255, 0.07);
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: #e2e8f0;
            font-size: 0.84rem;
            font-weight: 500;
            white-space: nowrap;
        }

        .btn-logout {
            border-radius: 11px;
            padding: 0.44rem 0.85rem;
            font-size: 0.84rem;
            font-weight: 600;
            border: 1px solid rgba(248, 113, 113, 0.35);
            background: rgba(239, 68, 68, 0.12);
            color: #fca5a5;
            white-space: nowrap;
            transition: all 0.16s ease;
        }

        .btn-logout:hover {
            background: #ef4444;
            border-color: #ef4444;
            color: #fff;
        }

        .saas-card {
            background: var(--surface);
            border: 1px solid var(--border-subtle);
            border-radius: 20px;
            box-shadow: 0 12px 32px -14px rgba(15, 23, 42, 0.09);
        }

        .saas-footer {
            border-top: 1px solid var(--border-subtle);
            color: var(--ink-muted);
            font-size: 0.82rem;
        }
    </style>
    @stack('styles')
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark saas-navbar sticky-top mb-4">
        <div class="container-xl">
            <a class="navbar-brand d-flex align-items-center gap-2.5 fw-bold m-0" href="{{ route('dashboard') }}">
                <span class="brand-mark"><i class="bi bi-car-front-fill"></i></span>
                <span>Rental Mobil</span>
                <span class="brand-badge d-none d-sm-inline">Tzy</span>
            </a>

            <button class="navbar-toggler border-0 px-2" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="mainNav">
                @auth
                    <div class="navbar-nav nav-pill-group mx-lg-auto my-3 my-lg-0 gap-1">
                        <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                            <i class="bi bi-grid-1x2-fill"></i> Dashboard
                        </a>
                        <a class="nav-link {{ request()->routeIs('rental.*') ? 'active' : '' }}" href="{{ route('rental.index') }}">
                            <i class="bi bi-receipt-cutoff"></i> Rental
                        </a>
                        <a class="nav-link {{ request()->routeIs('mobil.*') ? 'active' : '' }}" href="{{ route('mobil.index') }}">
                            <i class="bi bi-car-front"></i> Mobil
                        </a>
                        <a class="nav-link {{ request()->routeIs('pelanggan.*') ? 'active' : '' }}" href="{{ route('pelanggan.index') }}">
                            <i class="bi bi-people"></i> Pelanggan
                        </a>
                    </div>

                    <div class="d-flex align-items-center gap-2">
                        <span class="user-chip" title="{{ auth()->user()->nama }}">
                            <i class="bi bi-person-check-fill text-info flex-shrink-0"></i>
                            <span class="text-truncate">{{ auth()->user()->nama }}</span>
                        </span>
                        <form action="{{ route('logout') }}" method="POST" class="m-0">
                            @csrf
                            <button type="submit" class="btn-logout">
                                <i class="bi bi-box-arrow-right me-1"></i>Logout
                            </button>
                        </form>
                    </div>
                @endauth
            </div>
        </div>
    </nav>

    <main class="container-xl pb-5 flex-grow-1">
        @if (session('success'))
            <div class="alert alert-success border-0 shadow-sm rounded-4 alert-dismissible fade show d-flex align-items-center gap-2" role="alert">
                <i class="bi bi-check-circle-fill fs-5 flex-shrink-0"></i>
                <div>{{ session('success') }}</div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger border-0 shadow-sm rounded-4 alert-dismissible fade show d-flex align-items-start gap-2.5" role="alert">
                <i class="bi bi-exclamation-triangle-fill fs-5 flex-shrink-0 mt-0.5"></i>
                <div class="flex-grow-1">
                    <div class="fw-semibold small mb-1">Periksa kembali input berikut:</div>
                    <ul class="mb-0 small">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @yield('content')
    </main>



    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>