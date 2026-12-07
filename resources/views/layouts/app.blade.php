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
            var t = null;
            try { t = localStorage.getItem('rz-theme'); } catch (e) {}
            if (!t) t = window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
            document.documentElement.setAttribute('data-theme', t);
        })();
    </script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,600&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    @vite([
        'resources/css/tokens.css',
        'resources/css/app-private.css',
        'resources/css/components.css',
        'resources/css/shell.css',
        'resources/js/theme.js',
        'resources/js/shell.js',
    ])
    @stack('head')
</head>
<body class="rz-app-body">
    <div class="rz-app-bg"></div>
    <div class="rz-sidebar-backdrop" id="rz-sidebar-backdrop"></div>

    {{-- SIDEBAR --}}
    <aside class="rz-sidebar" id="rz-sidebar" aria-label="Navigation principale">
        <div class="rz-sidebar__header">
            <a href="{{ route('tableau-de-bord') }}" class="rz-nav__brand">
                <span class="rz-nav__logo-icon">
                    <x-lucide-sprout class="w-5 h-5" />
                </span>
                <span class="rz-nav__brand-text">
                    <span class="rz-nav__brand-title">{{ config('app.name') }}</span>
                    <span class="rz-nav__brand-sub">{{ auth()->user()->role?->libelle() }}</span>
                </span>
            </a>
        </div>

        <nav class="rz-sidebar__nav">
            @foreach (config('menu') as $item)
                @if (in_array(auth()->user()->role?->value, $item['roles']))
                    @if (Route::has($item['route']))
                        <a href="{{ route($item['route']) }}" 
                           class="rz-sidebar__link {{ request()->routeIs($item['route'] . '*') ? 'rz-sidebar__link--active' : '' }}">
                            @php $icon = 'lucide-' . $item['icon']; @endphp
                            <x-dynamic-component :component="$icon" class="w-5 h-5" /> 
                            <span>{{ __($item['label']) }}</span>
                        </a>
                    @endif
                @endif
            @endforeach
        </nav>

        <div class="rz-sidebar__footer">
            @php $nbNotifs = auth()->user()->unreadNotifications->count(); @endphp
            <a href="{{ route('notifications.index') }}" class="rz-sidebar__link {{ request()->routeIs('notifications.*') ? 'rz-sidebar__link--active' : '' }}">
                <x-lucide-bell class="w-5 h-5" /> <span>{{ __('messages.notification.titre') }}</span>
                @if ($nbNotifs > 0)
                    <span class="rz-sidebar__badge">{{ $nbNotifs }}</span>
                @endif
            </a>
        </div>
    </aside>

    {{-- CONTENU --}}
    <div class="rz-app-wrapper">
        <header class="rz-app-topbar">
            <div class="rz-app-topbar__left">
                <button type="button" class="rz-icon-btn rz-topbar__burger" id="rz-sidebar-open"
                        aria-label="Ouvrir le menu" aria-expanded="false" aria-controls="rz-sidebar">
                    <x-lucide-menu class="w-5 h-5" />
                </button>
                <h1 class="rz-topbar__title">{{ $title ?? __('messages.dashboard.titre') }}</h1>
            </div>

            <div class="rz-app-topbar__right">
                {{-- BOUTON DE LANGUE UNIQUE (Bascule FR/MG) --}}
                @php
                    $nextLocale = app()->getLocale() === 'fr' ? 'mg' : 'fr';
                    $currentFlag = app()->getLocale() === 'fr' ? 'fr' : 'mg';
                    $currentLabel = app()->getLocale() === 'fr' ? 'FR' : 'MG';
                @endphp
                <a href="{{ route('langue.switch', $nextLocale) }}" class="rz-lang-toggle" title="Changer la langue">
                    <span class="rz-flag rz-flag--{{ $currentFlag }}"></span>
                    <span>{{ $currentLabel }}</span>
                </a>

                {{-- Thème --}}
                <button type="button" class="rz-icon-btn" id="theme-toggle" aria-label="Basculer le thème">
                    <x-lucide-moon class="w-5 h-5" id="theme-icon-light" />
                    <x-lucide-sun class="w-5 h-5" id="theme-icon-dark" style="display:none" />
                </button>

                {{-- Déconnexion --}}
                <form method="POST" action="{{ route('logout') }}" class="rz-topbar__logout">
                    @csrf
                    <button type="submit" class="rz-logout-btn">
                        <x-lucide-log-out class="w-4 h-4" /> <span>{{ __('messages.auth.deconnexion') }}</span>
                    </button>
                </form>
            </div>
        </header>

        <main class="rz-app-main">
            @if (session('status'))
                <div class="rz-alert rz-alert--success">{{ session('status') }}</div>
            @endif
            @if ($errors->any())
                <div class="rz-alert rz-alert--danger">
                    <ul class="rz-alert__list" style="margin:0; padding-left: 20px;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    @stack('scripts')
</body>
</html>