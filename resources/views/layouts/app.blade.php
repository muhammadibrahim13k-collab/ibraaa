<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Toko Kita')</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <header>
        <h1>Toko Kita</h1>
        <nav>
            <a href="/">Home</a>
            <a href="/tentang">Tentang</a>
            <a href="/produk">Produk</a>
            <a href="/kontak">Kontak</a>
        </nav>
    </header>

    <main>
        @yield('content')
    </main>

    <footer>
        <p>&copy; 2026 Toko Kita. Semua hak dilindungi.</p>
    </footer>
</body>
</html>