<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#f4f8f5">
    <title>{{ $title ?? config('app.name') }}</title>

    <script>
        (function () {
            var r = document.documentElement, t = null;
            try { t = localStorage.getItem('rz-theme'); } catch (e) {}
            if (!t) t = window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
            r.setAttribute('data-theme', t);
            r.classList.add('rz-js');
            setTimeout(function () { r.classList.add('rz-ready'); r.classList.remove('rz-lock'); }, 5000);
        })();
    </script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,600&family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/tokens.css', 'resources/css/public.css', 'resources/js/theme.js', 'resources/js/accueil.js'])
    @stack('head')
</head>
<body class="rz-body-public">
    @yield('content')
    @stack('scripts')
</body>
</html>