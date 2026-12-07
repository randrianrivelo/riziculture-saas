<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? config('app.name') }}</title>
    <script>
        (function() {
            const theme = localStorage.getItem('rz-theme');
            if (theme === 'dark' || (!theme && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                document.documentElement.setAttribute('data-theme', 'dark');
            } else {
                document.documentElement.setAttribute('data-theme', 'light');
            }
        })();
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,600;1,600&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    @vite(['resources/css/tokens.css', 'resources/css/app-private.css', 'resources/css/components.css', 'resources/js/theme.js'])
</head>
<body class="rz-app-body">
    <div class="rz-app-bg"></div>
    
    <header class="rz-app-header">
        <div class="rz-app-header__inner">
            <a href="{{ route('accueil') }}" class="rz-nav__brand">
                <div class="rz-nav__logo-icon">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"/><path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"/></svg>
                </div>
                <div class="rz-nav__brand-text">
                    <span class="rz-nav__brand-title">{{ config('app.name') }}</span>
                    <span class="rz-nav__brand-sub">Mode démonstration</span>
                </div>
            </a>
            
            <div class="rz-app-actions">
                <a href="{{ route('accueil') }}" class="rz-btn rz-btn--ghost" style="font-size: 13px;">Retour à l'accueil</a>
                <a href="{{ route('login') }}" class="rz-nav__btn-login">Se connecter</a>
            </div>
        </div>
    </header>

    <main class="rz-app-main">
        @yield('content')
    </main>

    <footer class="rz-app-footer">
        <p>{{ config('app.name') }} — Mode démonstration — {{ date('Y') }}</p>
    </footer>
</body>
</html>