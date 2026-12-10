<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Studio Nova — stratégie, design et expériences numériques sur mesure.">
    <title>@yield('title') — Studio Nova</title>
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <header class="site-header">
        <a class="brand" href="{{ route('home') }}"><span class="brand-mark">N</span><span>studio<span class="brand-light">nova</span></span></a>
        <nav aria-label="Navigation principale">
            <a class="{{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Accueil</a>
            <a class="{{ request()->routeIs('about') ? 'active' : '' }}" href="{{ route('about') }}">À propos</a>
            <a class="{{ request()->routeIs('contact') ? 'active' : '' }}" href="{{ route('contact') }}">Contact</a>
        </nav>
        <a class="header-cta" href="{{ route('contact') }}">Parlons de votre projet <span aria-hidden="true">↗</span></a>
    </header>
    <main>@yield('content')</main>
    <footer class="site-footer">
        <a class="brand footer-brand" href="{{ route('home') }}"><span class="brand-mark">N</span><span>studio<span class="brand-light">nova</span></span></a>
        <p>Des idées claires. Des expériences qui marquent.</p>
        <span>© {{ date('Y') }} Studio Nova</span>
    </footer>
</body>
</html>
