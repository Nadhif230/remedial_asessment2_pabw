<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'JobFinder') - JobFinder Bandung</title>
</head>
<body>
    <header>
        <h1>JobFinder – Portal Lowongan Kerja Kabupaten Bandung</h1>
    </header>

    @auth
        @include('partials.navbar')
    @endauth

    <main>
        @if (session('success'))
            <p role="status">{{ session('success') }}</p>
        @endif

        @yield('content')
    </main>

    <footer>
        <p>© 2025 JobFinder Bandung</p>
    </footer>
</body>
</html>
