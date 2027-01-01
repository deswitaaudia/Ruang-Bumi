<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="RuangBumi - belajar kebiasaan ramah lingkungan dan memilah sampah dari rumah.">
    <title>@yield('title', 'Beranda') | RuangBumi</title>
    <link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Manrope:wght@600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
<header class="site-header"><nav class="nav-wrap">
    <a class="brand" href="{{ route('home') }}"><span class="brand-icon">✿</span> Ruang<span>Bumi</span></a>
    <button class="menu-toggle" aria-label="Buka menu" onclick="document.querySelector('.nav-links').classList.toggle('open')">☰</button>
    <div class="nav-links">
        <a class="{{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Beranda</a>
        <a class="{{ request()->routeIs('guide') ? 'active' : '' }}" href="{{ route('guide') }}">Pilah Sampah</a>
        <a class="{{ request()->routeIs('habits') ? 'active' : '' }}" href="{{ route('habits') }}">Kebiasaan Hijau</a>
        <a class="nav-quiz" href="{{ route('quiz') }}">Coba Kuis <span>→</span></a>
    </div>
</nav></header>
<main>@yield('content')</main>
<footer class="footer"><a class="brand" href="{{ route('home') }}"><span class="brand-icon">✿</span> Ruang<span>Bumi</span></a>
    <p>Langkah kecil hari ini, lingkungan lebih baik esok hari.</p><small>© {{ date('Y') }} RuangBumi · Website edukasi lingkungan</small>
</footer>
@stack('scripts')
</body></html>
