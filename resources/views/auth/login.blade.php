@extends('layouts.public', ['title' => __('messages.auth.connexion')])

@section('content')
    @php
        $isRegister = request()->routeIs('register') || old('form_type') === 'register';
    @endphp

    <main class="rz-login-page">
        <div class="rz-login-video-bg" aria-hidden="true">
            <video class="rz-login-video-day" autoplay muted loop playsinline poster="{{ asset('images/jour.png') }}">
                <source src="{{ asset('videos/jour.mp4') }}" type="video/mp4">
            </video>
            <video class="rz-login-video-night" autoplay muted loop playsinline poster="{{ asset('images/nuit.png') }}">
                <source src="{{ asset('videos/nuit.mp4') }}" type="video/mp4">
            </video>
            <div class="rz-login-video-overlay"></div>
        </div>

        <button class="rz-auth-theme-toggle" id="theme-toggle" type="button" aria-label="Basculer le thème">
            <svg id="theme-icon-light" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>
            <svg id="theme-icon-dark" style="display:none" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="5"/><path d="M12 1v2M12 21v2M4.22 4.22l1.42 1.42M18.36 18.36l1.42 1.42M1 12h2M21 12h2M4.22 19.78l1.42-1.42M18.36 5.64l1.42-1.42"/></svg>
        </button>

        <a href="{{ route('accueil') }}" class="rz-auth-home" aria-label="Retour à l'accueil" title="Retour à l'accueil">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path d="M19 12H5"></path>
                <path d="m12 19-7-7 7-7"></path>
            </svg>
            <span>Accueil</span>
        </a>

        {{-- BOUTON DE LANGUE FUSIONNÉ (Bascule FR/MG) --}}
        @php
            $nextLocale = app()->getLocale() === 'fr' ? 'mg' : 'fr';
            $currentFlag = app()->getLocale() === 'fr' ? 'fr' : 'mg';
            $currentLabel = app()->getLocale() === 'fr' ? 'FR' : 'MG';
        @endphp
        <a href="{{ route('langue.switch', $nextLocale) }}" class="rz-auth-lang rz-lang-toggle" title="Changer la langue">
            <span class="rz-flag rz-flag--{{ $currentFlag }}"></span>
            <span>{{ $currentLabel }}</span>
        </a>

        <section class="rz-auth-container {{ $isRegister ? 'rz-auth-right-panel-active' : '' }}" id="auth-container" aria-label="Authentification">

            {{-- ============ CONNEXION ============ --}}
            <div class="rz-auth-form-box rz-auth-sign-in">
                <form method="POST" action="{{ route('login.post') }}" class="rz-auth-form" data-auth-form>
                    @csrf
                    <input type="hidden" name="form_type" value="login">

                    <div class="rz-auth-mobile-brand">
                        <span class="rz-auth-brand-mark" aria-hidden="true">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"/><path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"/></svg>
                        </span>
                        <span>{{ config('app.name') }}</span>
                    </div>

                    <header class="rz-auth-heading">
                        <span class="rz-auth-eyebrow">Bienvenue</span>
                        <h1>{{ __('messages.auth.connexion') }}</h1>
                        <p>Accédez à votre espace de gestion rizicole.</p>
                    </header>

                    @if (! $isRegister && $errors->any())
                        <div class="rz-auth-alert" role="alert">{{ $errors->first() }}</div>
                    @endif

                    <div class="rz-auth-field">
                        <label for="login_email">{{ __('messages.auth.email') }}</label>
                        <div class="rz-auth-input-group">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg>
                            <input id="login_email" type="email" name="email" value="{{ $isRegister ? '' : old('email') }}" placeholder="nom@exemple.com" autocomplete="email" required>
                        </div>
                    </div>

                    <div class="rz-auth-field">
                        <label for="login_password">{{ __('messages.auth.mot_de_passe') }}</label>
                        <div class="rz-auth-input-group rz-password-group">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="4" y="10" width="16" height="11" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3"/></svg>
                            <input id="login_password" type="password" name="password" placeholder="Votre mot de passe" autocomplete="current-password" required>
                            <button type="button" class="rz-eye-btn" data-toggle-password="login_password" aria-label="Afficher le mot de passe">
                                <svg class="rz-eye-on" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                                <svg class="rz-eye-off" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/></svg>
                            </button>
                        </div>
                    </div>

                    <div class="rz-auth-options">
                        <label><input type="checkbox" name="remember"> {{ __('messages.auth.se_souvenir') }}</label>
                    </div>

                    <button type="submit" class="rz-auth-submit"><span>{{ __('messages.auth.se_connecter') }}</span></button>
                    <button type="button" class="rz-auth-mobile-switch" data-switch-panel>Nouveau ? Créer un compte</button>
                </form>
            </div>

            {{-- ============ INSCRIPTION ============ --}}
            <div class="rz-auth-form-box rz-auth-sign-up">
                <form method="POST" action="{{ route('register.post') }}" class="rz-auth-form" data-auth-form>
                    @csrf
                    <input type="hidden" name="form_type" value="register">

                    <div class="rz-auth-mobile-brand">
                        <span class="rz-auth-brand-mark" aria-hidden="true">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"/><path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"/></svg>
                        </span>
                        <span>{{ config('app.name') }}</span>
                    </div>

                    <header class="rz-auth-heading">
                        <span class="rz-auth-eyebrow">Commencer</span>
                        <h1>Créer un compte</h1>
                        <p>Configurez votre espace rizicole en quelques instants.</p>
                    </header>

                    @if ($isRegister && $errors->any())
                        <div class="rz-auth-alert" role="alert">{{ $errors->first() }}</div>
                    @endif

                    <div class="rz-auth-field">
                        <label for="reg_nom">Nom complet</label>
                        <div class="rz-auth-input-group">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/></svg>
                            <input id="reg_nom" type="text" name="nom" value="{{ $isRegister ? old('nom') : '' }}" placeholder="Votre nom" autocomplete="name" required>
                        </div>
                    </div>

                    <div class="rz-auth-field">
                        <label for="reg_email">Adresse e-mail</label>
                        <div class="rz-auth-input-group">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg>
                            <input id="reg_email" type="email" name="email" value="{{ $isRegister ? old('email') : '' }}" placeholder="nom@exemple.com" autocomplete="email" required>
                        </div>
                    </div>

                    <div class="rz-auth-field">
                        <label for="reg_password">Mot de passe</label>
                        <div class="rz-auth-input-group rz-password-group">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="4" y="10" width="16" height="11" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3"/></svg>
                            <input id="reg_password" type="password" name="password" placeholder="8 caractères minimum" autocomplete="new-password" minlength="8" required>
                            <button type="button" class="rz-eye-btn" data-toggle-password="reg_password" aria-label="Afficher le mot de passe">
                                <svg class="rz-eye-on" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                                <svg class="rz-eye-off" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/></svg>
                            </button>
                        </div>
                        <div class="rz-strength" id="pw-strength" data-level="0" aria-live="polite">
                            <div class="rz-strength__bars"><span></span><span></span><span></span><span></span></div>
                            <small id="pw-strength-text">Choisissez un mot de passe solide</small>
                        </div>
                    </div>

                    <div class="rz-auth-field">
                        <label for="reg_password_confirm">Confirmer le mot de passe</label>
                        <div class="rz-auth-input-group rz-password-group">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="4" y="10" width="16" height="11" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3"/></svg>
                            <input id="reg_password_confirm" type="password" name="password_confirmation" placeholder="Répétez le mot de passe" autocomplete="new-password" required>
                        </div>
                        <small class="rz-field-hint" id="confirm-hint" hidden>Les mots de passe ne correspondent pas.</small>
                    </div>

                    <div class="rz-auth-options">
                        <label><input type="checkbox" name="terms" value="1" required> J’accepte les conditions d’utilisation</label>
                    </div>

                    <button type="submit" class="rz-auth-submit"><span>Créer mon compte</span></button>
                    <button type="button" class="rz-auth-mobile-switch" data-switch-panel>Déjà inscrit ? Se connecter</button>
                </form>
            </div>

            {{-- ============ PANNEAU VERT ============ --}}
            <aside class="rz-auth-overlay-container">
                <div class="rz-auth-overlay">
                    <span class="rz-blob rz-blob--1" aria-hidden="true"></span>
                    <span class="rz-blob rz-blob--2" aria-hidden="true"></span>

                    <div class="rz-auth-overlay-panel rz-auth-overlay-right">
                        <div class="rz-login-brand__icon" aria-hidden="true"><svg width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"/><path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"/></svg></div>
                        <h2>{{ config('app.name') }}</h2>
                        <p>Optimisez vos campagnes, parcelles et récoltes depuis une plateforme unique.</p>
                        
                        <button type="button" class="rz-auth-ghost" data-switch-panel>Créer un compte</button>
                    </div>

                    <div class="rz-auth-overlay-panel rz-auth-overlay-left">
                        <div class="rz-login-brand__icon" aria-hidden="true"><svg width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"/><path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"/></svg></div>
                        <h2>Bon retour !</h2>
                        <p>Retrouvez vos exploitations et reprenez le suivi de vos activités.</p>
                        
                        <button type="button" class="rz-auth-ghost" data-switch-panel>Se connecter</button>
                    </div>
                </div>
            </aside>
        </section>
    </main>

    <script>
    (function () {
        const container = document.getElementById('auth-container');
        const signIn = container.querySelector('.rz-auth-sign-in');
        const signUp = container.querySelector('.rz-auth-sign-up');

        function syncInert() {
            const reg = container.classList.contains('rz-auth-right-panel-active');
            signIn.inert = reg;
            signUp.inert = !reg;
        }
        syncInert();

        function togglePanel() {
            container.classList.toggle('rz-auth-right-panel-active');
            syncInert();
            const reg = container.classList.contains('rz-auth-right-panel-active');
            setTimeout(() => {
                const f = container.querySelector(reg ? '#reg_nom' : '#login_email');
                if (f) f.focus({ preventScroll: true });
            }, 500);
        }
        document.querySelectorAll('[data-switch-panel]').forEach(b => b.addEventListener('click', togglePanel));

        document.querySelectorAll('[data-toggle-password]').forEach(btn => {
            btn.addEventListener('click', () => {
                const input = document.getElementById(btn.dataset.togglePassword);
                const show = input.type === 'password';
                input.type = show ? 'text' : 'password';
                btn.classList.toggle('is-visible', show);
                btn.setAttribute('aria-label', show ? 'Masquer le mot de passe' : 'Afficher le mot de passe');
            });
        });

        const pw = document.getElementById('reg_password');
        const meter = document.getElementById('pw-strength');
        const meterText = document.getElementById('pw-strength-text');
        const labels = ['Choisissez un mot de passe solide', 'Faible', 'Moyen', 'Bon', 'Excellent'];
        pw.addEventListener('input', () => {
            const v = pw.value;
            let score = 0;
            if (v.length >= 8) score++;
            if (/[a-z]/.test(v) && /[A-Z]/.test(v)) score++;
            if (/\d/.test(v)) score++;
            if (/[^A-Za-z0-9]/.test(v)) score++;
            if (!v) score = 0;
            else if (score === 0) score = 1;
            meter.dataset.level = score;
            meterText.textContent = labels[score];
            checkMatch();
        });

        const confirm = document.getElementById('reg_password_confirm');
        const hint = document.getElementById('confirm-hint');
        function checkMatch() {
            const bad = confirm.value.length > 0 && confirm.value !== pw.value;
            hint.hidden = !bad;
            confirm.classList.toggle('is-invalid', bad);
            confirm.setCustomValidity(bad ? 'Les mots de passe ne correspondent pas.' : '');
        }
        confirm.addEventListener('input', checkMatch);

        document.querySelectorAll('[data-auth-form]').forEach(form => {
            form.addEventListener('submit', () => {
                if (form.checkValidity()) form.querySelector('.rz-auth-submit').classList.add('is-loading');
            });
        });
        window.addEventListener('pageshow', () => {
            document.querySelectorAll('.rz-auth-submit.is-loading').forEach(b => b.classList.remove('is-loading'));
        });
    })();
    </script>
@endsection