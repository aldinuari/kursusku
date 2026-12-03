<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'KursusKu')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root {
            --kk-dark: #202746;
            --kk-purple: #7056df;
            --kk-purple-light: #f1edff;
            --kk-text: #39435f;
            --kk-muted: #77809a;
        }

        body {
            margin: 0;
            background: #f6f7fc;
            color: var(--kk-dark);
            font-family: Arial, sans-serif;
        }

        /* NAVBAR */
        .kk-navbar {
            position: sticky;
            top: 0;
            z-index: 1000;
            background: linear-gradient(100deg, #171d3b, #302766, #5942a5);
            padding: 9px 0;
            border-bottom: 1px solid rgba(255,255,255,.12);
            box-shadow: 0 4px 16px rgba(24,25,60,.2);
        }

        .kk-nav-container {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
        }

        /* LOGO */
        .kk-brand {
            display: flex;
            align-items: center;
            gap: 9px;
            color: white;
            font-size: 22px;
            font-weight: 800;
            text-decoration: none;
            white-space: nowrap;
            flex-shrink: 0;
        }

        .kk-brand:hover {
            color: white;
        }

        .kk-brand-icon {
            display: flex;
            width: 38px;
            height: 38px;
            align-items: center;
            justify-content: center;
            border-radius: 11px;
            background: linear-gradient(135deg,#a18aff,#55a9ff);
            color: white;
        }

        .kk-brand-name span {
            color: #bcaeff;
        }

        /* MENU NAVIGASI */
        .kk-nav-menu {
            display: flex;
            align-items: center;
            gap: 3px;
            flex-wrap: nowrap;
        }

        .kk-nav-link {
            display: inline-block;
            padding: 8px 9px !important;
            border-radius: 8px;
            color: #eeeeff !important;
            font-size: 12px;
            font-weight: 600;
            text-decoration: none;
            white-space: nowrap;
            transition: .2s;
        }

        .kk-nav-link:hover {
            background: rgba(255,255,255,.13);
            color: #c9bbff !important;
        }

        /* MENU LAPORAN */
        .kk-nav-report {
            background: rgba(255,255,255,.12);
            border: 1px solid rgba(255,255,255,.18);
        }

        /* TOMBOL */
        .kk-nav-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 9px 13px;
            border: none;
            border-radius: 8px;
            background: linear-gradient(135deg,#8065f5,#638cff);
            color: white;
            font-size: 12px;
            font-weight: 700;
            text-decoration: none;
            white-space: nowrap;
        }

        .kk-nav-login {
            color: white;
            background: rgba(255,255,255,.13);
            border: 1px solid rgba(255,255,255,.25);
        }

        .kk-nav-logout {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 8px 12px;
            border: 1px solid rgba(255,255,255,.2);
            border-radius: 8px;
            background: #252d50;
            color: white;
            font-size: 12px;
            font-weight: 700;
            white-space: nowrap;
            cursor: pointer;
            transition: .2s;
        }

        .kk-nav-logout:hover {
            background: #151c38;
        }

        .kk-nav-menu form {
            margin: 0;
        }

        /* TOMBOL MENU HP */
        .kk-navbar .navbar-toggler {
            border: 1px solid rgba(255,255,255,.45);
            padding: 7px 10px;
        }

        .kk-navbar .navbar-toggler:focus {
            box-shadow: 0 0 0 .2rem rgba(255,255,255,.2);
        }

        .kk-navbar .navbar-toggler-icon {
            filter: invert(1);
        }

        /* KONTEN */
        .kk-main {
            min-height: 70vh;
        }

        /* TABLET DAN HP */
        @media (max-width: 991px) {
            .kk-nav-container {
                flex-wrap: wrap;
            }

            .kk-nav-menu {
                width: 100%;
                align-items: flex-start;
                flex-wrap: wrap;
                gap: 5px;
                padding-top: 10px;
            }

            .kk-nav-menu .nav-item {
                width: 100%;
            }

            .kk-nav-menu .nav-link {
                display: block;
                width: 100%;
            }

            .kk-nav-menu form {
                width: 100%;
            }

            .kk-nav-menu .kk-nav-logout {
                width: 100%;
                justify-content: flex-start;
            }

            .kk-nav-menu .kk-nav-button {
                width: 100%;
                justify-content: flex-start;
            }
        }

        @media (max-width: 575px) {
            .kk-brand {
                font-size: 20px;
            }

            .kk-nav-link {
                padding: 8px 10px !important;
                font-size: 13px;
            }
        }
    </style>
</head>

<body>

    <!-- NAVBAR UTAMA -->
    <nav class="navbar navbar-expand-lg kk-navbar">
        <div class="container kk-nav-container">

            <!-- LOGO -->
            <a class="kk-brand" href="{{ route('home') }}">
                <span class="kk-brand-icon">K</span>
                <span class="kk-brand-name">Kursus<span>Ku</span></span>
            </a>

            <!-- TOMBOL MENU HP -->
            <button class="navbar-toggler" type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#navbarKursusKu"
                    aria-controls="navbarKursusKu"
                    aria-expanded="false"
                    aria-label="Buka menu navigasi">
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- MENU NAVIGASI -->
            <div class="collapse navbar-collapse" id="navbarKursusKu">
                <ul class="navbar-nav ms-auto align-items-lg-center kk-nav-menu">

                    <li class="nav-item">
                        <a class="nav-link kk-nav-link" href="{{ route('home') }}">
                            Beranda
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link kk-nav-link" href="{{ route('courses.index') }}">
                            📚 Kursus
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link kk-nav-link" href="{{ route('participants.create') }}">
                            Pendaftaran
                        </a>
                    </li>

                    @auth

                        <li class="nav-item">
                            <a class="nav-link kk-nav-link" href="{{ route('dashboard') }}">
                                Dashboard
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link kk-nav-link" href="{{ route('profile') }}">
                                Profil
                            </a>
                        </li>

                        @if (auth()->user()->role === 'admin')
                            <li class="nav-item">
                                <a class="nav-link kk-nav-link kk-nav-report"
                                   href="{{ route('reports.registrations') }}">
                                    📊 Laporan
                                </a>
                            </li>
                        @endif

                        <li class="nav-item">
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="kk-nav-logout">
                                    Logout
                                </button>
                            </form>
                        </li>

                    @else

                        <li class="nav-item">
                            <a class="kk-nav-button kk-nav-login"
                               href="{{ route('login') }}">
                                Login
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="kk-nav-button"
                               href="{{ route('participants.create') }}">
                                Daftar →
                            </a>
                        </li>

                    @endauth

                </ul>
            </div>

        </div>
    </nav>

    <!-- KONTEN HALAMAN -->
    <main class="kk-main">

        @if (session('success'))
            <div class="container pt-4">
                <div class="alert alert-success alert-dismissible fade show"
                     role="alert">
                    {{ session('success') }}

                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="alert"
                            aria-label="Tutup"></button>
                </div>
            </div>
        @endif

        @yield('content')

    </main>

</body>
</html>