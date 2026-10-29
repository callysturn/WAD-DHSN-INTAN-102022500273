<!DOCTYPE html>
<html lang="id">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'PAW Store')</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

<header class="topbar">
    <a href="{{ route('produks.index') }}" class="brand">
        <span class="brand-icon">P</span>
        <span>
            <strong>PAW Store</strong>
            <small>PRODUCT CATALOG</small>
        </span>
    </a>
    <div class="admin"><span class="admin-dot">A</span> Admin</div>
</header>

<main class="container">
    @if(session('success'))
        <div class="notice" style="margin-bottom: 20px;">{{ session('success') }}</div>
    @endif

    @yield('content')
</main>

</body>
</html>