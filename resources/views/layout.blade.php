<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>ConcertLife — Бронирование билетов</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="{{ asset('assets/style.css') }}">
    
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body>

<header class="site-header">
    <div class="container header-inner">
        <a class="logo" href="{{ route('home') }}"><span class="logo-mark"></span> ConcertLife</a>
        <nav class="nav">
            <a href="{{ route('home') }}" class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}">Концерты</a>
            <a href="{{ route('bookings') }}" class="nav-link {{ request()->routeIs('bookings') ? 'active' : '' }}">Бронирования</a>
            <a href="{{ route('admin') }}" class="nav-link {{ request()->routeIs('admin') ? 'active' : '' }}">Админка</a>
        </nav>
    </div>
</header>

<main class="container main">
    @yield('content')
</main>

<footer class="site-footer">
    <div class="container">© {{ date('Y') }} ConcertLife — бронирование билетов</div>
</footer>

<div id="toast" class="toast"></div>

<script src="{{ asset('assets/app.js') }}"></script>
</body>
</html>