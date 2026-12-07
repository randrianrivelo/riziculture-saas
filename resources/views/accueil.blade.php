@extends('layouts.public', ['title' => config('app.name') . ' — ' . __('accueil.nav.accueil')])

@section('content')
    {{-- Écran de bienvenue --}}
    <div class="rz-welcome-screen" id="welcome-screen" aria-hidden="true">
        <div class="rz-welcome-logo">
            <svg width="38" height="38" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"/><path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"/></svg>
        </div>
        <div class="rz-welcome-text">{{ config('app.name') }}</div>
        <p class="rz-welcome-sub">{{ __('accueil.hero.description') }}</p>
        <div class="rz-welcome-loader"></div>
    </div>

    {{-- HERO --}}
    <section class="rz-hero" id="accueil">
        <div class="rz-hero__media" aria-hidden="true">
            <video id="rz-video-day" class="rz-hero__video rz-hero__video--day" autoplay muted loop playsinline preload="auto" poster="{{ asset('images/jour.png') }}">
                <source src="{{ asset('videos/jour.mp4') }}" type="video/mp4">
            </video>
            <video id="rz-video-night" class="rz-hero__video rz-hero__video--night" muted loop playsinline preload="metadata" poster="{{ asset('images/nuit.png') }}">
                <source src="{{ asset('videos/nuit.mp4') }}" type="video/mp4">
            </video>
            <div class="rz-hero__mist"></div>
        </div>

        <nav class="rz-nav" id="rz-nav" aria-label="Navigation principale">
            <a href="{{ route('accueil') }}#accueil" class="rz-nav__brand">
                <span class="rz-nav__logo-icon">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"/><path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"/></svg>
                </span>
                <span class="rz-nav__brand-text">
                    <span class="rz-nav__brand-title">{{ config('app.name') }}</span>
                    <span class="rz-nav__brand-sub">Gestion rizicole</span>
                </span>
            </a>

            <ul class="rz-nav__links" id="rz-nav-links">
                <li><a href="#accueil" class="rz-nav__link rz-nav__link--active">{{ __('accueil.nav.accueil') }}</a></li>
                <li><a href="#apercu" class="rz-nav__link">{{ __('accueil.nav.apercu') }}</a></li>
                <li><a href="#fonctionnalites" class="rz-nav__link">{{ __('accueil.nav.fonctionnalites') }}</a></li>
                <li><a href="#contact" class="rz-nav__link">{{ __('accueil.nav.contact') }}</a></li>
                <li class="rz-nav__mobile-only">
                    @auth
                        <a href="{{ route('tableau-de-bord') }}" class="rz-nav__link rz-nav__link--cta">{{ __('accueil.nav.mon_espace') }}</a>
                    @else
                        <a href="{{ route('login') }}" class="rz-nav__link rz-nav__link--cta">{{ __('accueil.nav.connexion') }}</a>
                    @endauth
                </li>
            </ul>

            <div class="rz-nav__actions">
                <button class="rz-nav__btn-icon" id="theme-toggle" type="button" aria-label="Basculer le thème">
                    <svg id="theme-icon-light" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>
                    <svg id="theme-icon-dark" style="display:none;" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="5"/><path d="M12 1v2M12 21v2M4.22 4.22l1.42 1.42M18.36 18.36l1.42 1.42M1 12h2M21 12h2M4.22 19.78l1.42-1.42M18.36 5.64l1.42-1.42"/></svg>
                </button>

                {{-- BOUTON DE LANGUE UNIQUE (Bascule MG/FR) --}}
                @php
                    $nextLocale = app()->getLocale() === 'fr' ? 'mg' : 'fr';
                    $currentFlag = app()->getLocale() === 'fr' ? 'fr' : 'mg';
                    $currentLabel = app()->getLocale() === 'fr' ? 'FR' : 'MG';
                @endphp
                <a href="{{ route('langue.switch', $nextLocale) }}" class="rz-lang-toggle" title="Changer la langue">
                    <span class="rz-flag rz-flag--{{ $currentFlag }}"></span>
                    <span>{{ $currentLabel }}</span>
                </a>

                @auth
                    <a href="{{ route('tableau-de-bord') }}" class="rz-nav__btn-login">{{ __('accueil.nav.mon_espace') }}</a>
                @else
                    <a href="{{ route('login') }}" class="rz-nav__btn-login">{{ __('accueil.nav.connexion') }}</a>
                @endauth

                <button class="rz-nav__menu" id="rz-burger" type="button" aria-label="Ouvrir le menu" aria-expanded="false" aria-controls="rz-nav-links">
                    <svg class="rz-burger-open" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M3 6h18M3 12h18M3 18h18"/></svg>
                    <svg class="rz-burger-close" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M6 6l12 12M18 6L6 18"/></svg>
                </button>
            </div>
        </nav>

        <div class="rz-hero__left">
            <div class="rz-hero__badge">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"/></svg>
                {{ __('accueil.hero.badge') }}
            </div>
            <h1 class="rz-hero__title">
                {{ __('accueil.hero.titre_1') }}
                <span>{{ __('accueil.hero.titre_2') }}</span>
            </h1>
            <p class="rz-hero__desc">{{ __('accueil.hero.description') }}</p>

            <div class="rz-hero__buttons">
                <a href="{{ route('login') }}" class="rz-btn rz-btn--primary">
                    {{ __('accueil.hero.btn_commencer') }}
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                </a>
                <a href="{{ route('demo') }}" class="rz-btn rz-btn--outline">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="5 3 19 12 5 21 5 3"/></svg>
                    {{ __('accueil.hero.btn_demo') }}
                </a>
            </div>

            <ul class="rz-hero__features">
                @foreach (['puce_1', 'puce_2', 'puce_3'] as $puce)
                    <li>
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                        {{ __('accueil.hero.' . $puce) }}
                    </li>
                @endforeach
            </ul>
        </div>

        <div class="rz-hero__right">
            <div class="rz-card__header">
                <div class="rz-card__icon">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"/></svg>
                </div>
                <div>
                    <div class="rz-card__title">{{ __('accueil.carte.apercu') }}</div>
                    <div class="rz-card__sub">{{ __('accueil.carte.exemple') }}</div>
                </div>
            </div>

            <div class="rz-card__meteo">
                <div class="rz-card__meteo-left">
                    <div class="rz-card__meteo-icon">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="5"/><path d="M12 1v2M12 21v2M4.22 4.22l1.42 1.42M18.36 18.36l1.42 1.42M1 12h2M21 12h2M4.22 19.78l1.42-1.42M18.36 5.64l1.42-1.42"/></svg>
                    </div>
                    <div>
                        <div class="rz-card__meteo-text">{{ __('accueil.carte.meteo') }}</div>
                        <div class="rz-card__meteo-sub">{{ __('accueil.carte.ville') }}</div>
                    </div>
                </div>
                <div class="rz-card__temp"><span data-count="28">28</span>°C</div>
            </div>

            <div class="rz-card__rendement">
                <div class="rz-card__rendement-label">{{ __('accueil.carte.rendement') }}</div>
                <div class="rz-card__rendement-value"><span data-count="4600">4&nbsp;600</span> <span class="rz-card__unit">kg/ha</span></div>
                <div class="rz-card__rendement-range">{{ __('accueil.carte.fourchette') }}</div>
                <svg class="rz-card__chart" viewBox="0 0 110 46" preserveAspectRatio="none" aria-hidden="true">
                    <polygon class="rz-card__area" points="0,46 20,30 40,35 60,15 80,20 110,5 110,46"/>
                    <polyline class="rz-card__line" pathLength="1" points="0,46 20,30 40,35 60,15 80,20 110,5"/>
                </svg>
            </div>
        </div>
    </section>

    {{-- Barre de sélection --}}
    <div class="rz-selector" id="apercu">
        <div class="rz-selector__field">
            <label class="rz-selector__label">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/></svg>
                {{ __('accueil.selecteur.exploitation') }}
            </label>
            <select class="rz-selector__select" disabled><option>{{ __('accueil.selecteur.option_exploitation') }}</option></select>
        </div>
        <div class="rz-selector__field">
            <label class="rz-selector__label">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                {{ __('accueil.selecteur.parcelle') }}
            </label>
            <select class="rz-selector__select" disabled><option>{{ __('accueil.selecteur.option_parcelle') }}</option></select>
        </div>
        <div class="rz-selector__field">
            <label class="rz-selector__label">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                {{ __('accueil.selecteur.periode') }}
            </label>
            <select class="rz-selector__select" disabled><option>{{ __('accueil.selecteur.option_periode') }}</option></select>
        </div>

        <a href="{{ route('login') }}" class="rz-selector__btn">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
            {{ __('accueil.selecteur.btn_voir') }}
        </a>
        <div class="rz-selector__note">
            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><rect x="4" y="10" width="16" height="11" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3"/></svg>
            {{ __('accueil.selecteur.connexion_requise') }}
        </div>
    </div>

    {{-- Fonctionnalités --}}
    <section class="rz-features" id="fonctionnalites">
        <div class="rz-features__header rz-reveal">
            <h2 class="rz-features__title">{{ __('accueil.features.titre') }}</h2>
            <p class="rz-features__subtitle">{{ __('accueil.features.sous_titre') }}</p>
        </div>
        <div class="rz-features__grid">
            <article class="rz-feature-card rz-reveal" style="--i:0">
                <div class="rz-feature-card__icon"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg></div>
                <h3 class="rz-feature-card__title">{{ __('accueil.features.carte_1_titre') }}</h3>
                <p class="rz-feature-card__text">{{ __('accueil.features.carte_1_texte') }}</p>
            </article>
            <article class="rz-feature-card rz-reveal" style="--i:1">
                <div class="rz-feature-card__icon"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2.69l5.66 5.66a8 8 0 1 1-11.31 0z"/></svg></div>
                <h3 class="rz-feature-card__title">{{ __('accueil.features.carte_2_titre') }}</h3>
                <p class="rz-feature-card__text">{{ __('accueil.features.carte_2_texte') }}</p>
            </article>
            <article class="rz-feature-card rz-reveal" style="--i:2">
                <div class="rz-feature-card__icon"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg></div>
                <h3 class="rz-feature-card__title">{{ __('accueil.features.carte_3_titre') }}</h3>
                <p class="rz-feature-card__text">{{ __('accueil.features.carte_3_texte') }}</p>
            </article>
        </div>
    </section>

    {{-- Comment ça marche --}}
    <section class="rz-steps" id="etapes">
        <div class="rz-features__header rz-reveal">
            <h2 class="rz-features__title">{{ __('accueil.etapes.titre') }}</h2>
            <p class="rz-features__subtitle">{{ __('accueil.etapes.sous_titre') }}</p>
        </div>
        <ol class="rz-steps__list">
            @foreach ([1, 2, 3] as $n)
                <li class="rz-step rz-reveal" style="--i:{{ $n - 1 }}">
                    <span class="rz-step__num">{{ $n }}</span>
                    <h3 class="rz-step__title">{{ __('accueil.etapes.e' . $n . '_titre') }}</h3>
                    <p class="rz-step__text">{{ __('accueil.etapes.e' . $n . '_texte') }}</p>
                </li>
            @endforeach
        </ol>
        <div class="rz-steps__cta rz-reveal">
            <a href="{{ route('login') }}" class="rz-btn rz-btn--primary">
                {{ __('accueil.hero.btn_commencer') }}
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
            </a>
        </div>
    </section>

    {{-- Footer --}}
    <footer class="rz-footer" id="contact">
        <div>{{ __('accueil.footer.copyright') }}</div>
        <div class="rz-footer__links">
            <a href="#accueil" class="rz-footer__top">↑ {{ __('accueil.nav.accueil') }}</a>
            <a href="mailto:{{ __('accueil.footer.email') }}">{{ __('accueil.footer.email') }}</a>
        </div>
    </footer>
@endsection