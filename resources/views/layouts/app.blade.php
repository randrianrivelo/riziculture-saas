<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? __('messages.app.nom') }}</title>
    @vite(['resources/css/app.css'])
</head>
<body class="rz-body">
    <header class="rz-header">
        <div class="rz-header__inner">
            <a href="{{ route('tableau-de-bord') }}" class="rz-header__logo">
                {{ __('messages.app.nom') }}
            </a>

            @auth
                <nav class="rz-header__nav">
                    <a href="{{ route('tableau-de-bord') }}"
                       class="rz-nav-link {{ request()->routeIs('tableau-de-bord') ? 'rz-nav-link--active' : '' }}">
                        {{ __('messages.dashboard.titre') }}
                    </a>

                    {{-- ===== Administrateur ===== --}}
                    @if (auth()->user()->role?->value === 'administrateur')
                        <a href="{{ route('admin.supervision.index') }}"
                           class="rz-nav-link {{ request()->routeIs('admin.supervision.*') ? 'rz-nav-link--active' : '' }}">
                            {{ __('messages.supervision.titre') }}
                        </a>
                        <a href="{{ route('admin.exploitations.index') }}"
                           class="rz-nav-link {{ request()->routeIs('admin.exploitations.*') ? 'rz-nav-link--active' : '' }}">
                            {{ __('messages.admin.exploitations') }}
                        </a>
                        <a href="{{ route('admin.users.index') }}"
                           class="rz-nav-link {{ request()->routeIs('admin.users.*') ? 'rz-nav-link--active' : '' }}">
                            {{ __('messages.admin.utilisateurs') }}
                        </a>
                        <a href="{{ route('admin.varietes.index') }}"
                           class="rz-nav-link {{ request()->routeIs('admin.varietes.*') ? 'rz-nav-link--active' : '' }}">
                            {{ __('messages.variete.titre') }}
                        </a>
                    @endif

                    {{-- ===== Responsable ===== --}}
                    @if (auth()->user()->role?->value === 'responsable')
                        <a href="{{ route('responsable.techniciens.index') }}"
                           class="rz-nav-link {{ request()->routeIs('responsable.techniciens.*') ? 'rz-nav-link--active' : '' }}">
                            {{ __('messages.technicien.titre') }}
                        </a>
                    @endif

                    {{-- ===== Responsable + Technicien ===== --}}
                    @if (in_array(auth()->user()->role?->value, ['responsable', 'technicien'], true))
                        <a href="{{ route('parcelles.index') }}"
                           class="rz-nav-link {{ request()->routeIs('parcelles.*') ? 'rz-nav-link--active' : '' }}">
                            {{ __('messages.parcelle.titre') }}
                        </a>
                        <a href="{{ route('campagnes.index') }}"
                           class="rz-nav-link {{ request()->routeIs('campagnes.*') ? 'rz-nav-link--active' : '' }}">
                            {{ __('messages.campagne.titre') }}
                        </a>
                        <a href="{{ route('incidents.index') }}"
                           class="rz-nav-link {{ request()->routeIs('incidents.*') ? 'rz-nav-link--active' : '' }}">
                            {{ __('messages.incident.titre') }}
                        </a>
                        <a href="{{ route('intrants.index') }}"
                           class="rz-nav-link {{ request()->routeIs('intrants.*') ? 'rz-nav-link--active' : '' }}">
                            {{ __('messages.intrant.titre') }}
                        </a>
                        <a href="{{ route('recoltes.index') }}"
                           class="rz-nav-link {{ request()->routeIs('recoltes.*') ? 'rz-nav-link--active' : '' }}">
                            {{ __('messages.recolte.titre') }}
                        </a>
                    @endif

                    {{-- ===== Responsable uniquement ===== --}}
                    @if (auth()->user()->role?->value === 'responsable')
                        <a href="{{ route('finances.index') }}"
                           class="rz-nav-link {{ request()->routeIs('finances.*') ? 'rz-nav-link--active' : '' }}">
                            {{ __('messages.finance.titre') }}
                        </a>
                    @endif

                    {{-- Notifications --}}
                    <a href="{{ route('notifications.index') }}"
                       class="rz-nav-link {{ request()->routeIs('notifications.*') ? 'rz-nav-link--active' : '' }}">
                        {{ __('messages.notification.titre') }}
                        @php $nonLues = auth()->user()->unreadNotifications->count(); @endphp
                        @if ($nonLues > 0)
                            <span class="rz-badge rz-badge--danger">{{ $nonLues }}</span>
                        @endif
                    </a>

                    <span class="rz-header__user">
                        {{ auth()->user()->nom }}
                        ({{ auth()->user()->role?->libelle() }})
                    </span>
                    <form method="POST" action="{{ route('logout') }}" class="rz-header__form">
                        @csrf
                        <x-bouton type="ghost">{{ __('messages.auth.deconnexion') }}</x-bouton>
                    </form>
                </nav>
            @endauth
        </div>
    </header>

    <main class="rz-main">
        @if (session('status'))
            <x-alerte type="success" :message="session('status')" />
        @endif

        @if ($errors->any())
            <x-alerte type="danger">
                <ul class="rz-alert__list">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </x-alerte>
        @endif

        @yield('content')
    </main>

    <footer class="rz-footer">
        <p>{{ __('messages.app.nom') }} — {{ date('Y') }}</p>
    </footer>
</body>
</html>