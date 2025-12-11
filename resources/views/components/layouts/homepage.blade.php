<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Homepage Sekolah' }}</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: url('{{ asset('bg-sekolah.jpeg') }}') center/cover no-repeat fixed;
            background-attachment: fixed;
        }

        body::before {
            content: "";
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.55);
            z-index: -1;
        }

        .hero {
            position: relative;
            min-height: 55vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: white;
            padding-bottom: 10px;
        }

        .hero > * {
            position: relative;
            z-index: 2;
        }

        .typing {
            margin-top: 40px;
            font-size: 2rem;
            font-weight: 700;
            border-right: 3px solid white;
            white-space: nowrap;
            overflow: hidden;
            width: 0;
            display: inline-block;
            animation: typing 4s steps(52) forwards, blink .8s infinite;
        }

        @keyframes typing {
            from { width: 0; }
            to { width: 52ch; }
        }

        @keyframes blink {
            0%, 100% { border-color: transparent; }
            50% { border-color: white; }
        }

        .hero-logo {
            width: 160px;
            filter: drop-shadow(0 0 5px black);
            margin-bottom: 15px;
        }

    </style>
</head>

<body>

    {{-- NAVBAR --}}
<nav class="navbar navbar-expand-lg navbar-dark shadow-sm" style="background-color: #009e60;">
        <div class="container">
            <a class="navbar-brand fw-bold" href="/">SMA Negeri 7 Depok</a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item"><a class="nav-link" href="/">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link" href="/biodata">Biodata</a></li>
                    <li class="nav-item"><a class="nav-link" href="/sejarah">Sejarah</a></li>
                    <li class="nav-item"><a class="nav-link" href="/contact">Kontak</a></li>
                </ul>

                <a href="/login" class="btn btn-light btn-sm">Login</a>
            </div>
        </div>
    </nav>

    {{-- HERO --}}
  <section class="hero text-center">
    <img src="{{ asset('logo-sekolah.png') }}" class="hero-logo" alt="Logo Sekolah">

    <div class="hero-title" style="color: #FFD700; font-size: 38px; font-weight: 700;">
        Selamat Datang di Website
    </div>

    <div class="hero-subtitle" style="color:  #00FF66; font-size: 48px; font-weight: 800; margin-top: -5px;">
        SMA Negeri 7 Depok
    </div>
</section>


    {{-- KONTEN --}}
    <main class="bg-transparent mt-n5">
        {{ $slot }}
    </main>

 <footer class="text-light text-center py-3 mt-5" style="background-color: #009e60;">
        <small>© {{ date('Y') }} SMA Negeri 7 Depok — Semua Hak Dilindungi</small>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
