<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') | Off the Clock Coffee</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .coffee-nav-links .nav-link {
            color: #f8f3eb;
            padding: 9px 15px;
            border-radius: 30px;
            font-size: 15px;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .coffee-nav-links .nav-link:hover {
            background-color: #f8f3eb;
            color: #35251e;
        }

        .navbar-brand {
            letter-spacing: 0.3px;
        }
    </style>
</head>
<body style="background-color: #f8f3eb; color: #35251e;">
    <nav class="navbar navbar-dark py-3"
        style="background-color: #35251e;">
        <div class="container d-flex justify-content-between align-items-center flex-wrap gap-3">

            <a class="navbar-brand fw-bold fs-5 mb-0" href="/">
                Off the Clock Coffee
            </a>
            @unless(request()->is('admin/*'))
            <div class="navbar-nav coffee-nav-links ms-auto flex-row flex-wrap align-items-center gap-1">
                <a class="nav-link" href="/">Beranda</a>
                <a class="nav-link" href="/menu-kopi">Menu</a>
                <a class="nav-link" href="{{ route('articles.index') }}">Artikel</a>
                <a class="nav-link" href="/tentang">Tentang Kami</a>
                <a class="nav-link" href="/kontak">Kontak</a>
            </div>
            @endunless
        </div>
    </nav>
    <main>
        @yield('content')
    </main>

    <footer class="text-center py-4 mt-5 text-light"
            style="background-color: #35251e;">
        <p class="mb-1">Off the Clock Coffee</p>
        <small>Take a break. Enjoy your coffee.</small>

        <div class="mt-3">
            <a href="/login"
               class="text-light text-decoration-none"
               style="font-size: 12px; opacity: 0.7;">
                Admin
            </a>
        </div>
    </footer>

</body>
</html>
