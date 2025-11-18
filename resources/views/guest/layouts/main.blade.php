<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SMKN 4 Bogor</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        /* Font dan Warna Dasar */
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f8f9fa;
            margin: 0;
            padding: 0;
        }

        /* Navbar */
        .site-navbar {
            background: linear-gradient(90deg, #2e86de 0%, #00c49a 100%);
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            padding: 0.8rem 0;
        }

        .navbar-brand {
            display: flex;
            align-items: center;
        }

        .navbar-brand img {
            height: 55px;
            border-radius: 50%;
            margin-right: 10px;
        }

        .navbar-brand span {
            color: #fff;
            font-weight: 600;
            font-size: 1.1rem;
            letter-spacing: 0.5px;
        }

        .navbar-nav .nav-link {
            color: #eef6ff !important;
            font-weight: 500;
            margin: 0 10px;
            position: relative;
            transition: color 0.3s ease, transform 0.2s ease;
        }

        .navbar-nav .nav-link.active,
        .navbar-nav .nav-link:hover {
            color: #ffd166 !important;
            transform: translateY(-2px);
        }

        /* Tombol Masuk */
        .btn-login {
            background-color: #ffffff;
            color: #2e86de;
            border-radius: 50px;
            padding: 0.45rem 1.1rem;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            transition: transform .25s ease, box-shadow .25s ease, background-color .25s ease, color .25s ease;
            text-decoration: none;
            box-shadow: 0 3px 6px rgba(0, 0, 0, 0.1);
            will-change: transform;
        }

        .btn-login:hover {
            background-color: #f0f0f0;
            color: #1e73c9;
            transform: translateY(-2px) scale(1.02);
            box-shadow: 0 8px 16px rgba(0,0,0,.15);
        }

        /* Responsive Navbar */
        @media (max-width: 991px) {
            .navbar-collapse {
                background: linear-gradient(90deg, #2e86de, #00c49a);
                padding: 1rem;
                border-radius: 10px;
            }
            .navbar-brand img {
                height: 45px;
            }
        }
    </style>
</head>

<body>
    <!-- Navbar (hidden on login page) -->
    @unless(request()->routeIs('login'))
    <nav class="navbar navbar-expand-lg navbar-light site-navbar">
        <div class="container">
            <!-- Logo Sekolah -->
            <a class="navbar-brand" href="#">
                <img src="{{ asset('images/logo.png') }}" alt="Logo Sekolah">
                <span>SMKN 4 Bogor</span>
            </a>

            <!-- Tombol toggle (mobile) -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- Menu Navigasi -->
            <div class="collapse navbar-collapse justify-content-center" id="navbarNav">
                <ul class="navbar-nav mb-2 mb-lg-0">
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Profil</a></li>
                    <li class="nav-item"><a class="nav-link" href="#agenda">Agenda</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('gallery') ? 'active' : '' }}" href="{{ route('gallery') }}">Galeri</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Prestasi</a></li>
                </ul>
            </div>

            <!-- Auth Button -->
            <div class="d-flex">
                @auth
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn-login" style="background:#ef4444;color:#facc15;">
                            <i class="bi bi-box-arrow-right me-1"></i> LOGOUT
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn-login">
                        <i class="bi bi-lock-fill me-1"></i> Masuk
                    </a>
                @endauth
            </div>
        </div>
    </nav>
    @endunless

    <!-- Konten halaman -->
    <main>
        @yield('content')
    </main>

    <!-- Script Bootstrap -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
      window.csrf = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    </script>
</body>
</html>
