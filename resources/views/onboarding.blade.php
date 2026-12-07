@extends('layouts.public', ['title' => 'Famoronana toeram-pambolena'])

@section('content')
    <div class="rz-login-page" style="background: url('/images/jour.png') center/cover;">
        <div class="rz-login-video-overlay"></div>
        
        <div class="rz-auth-container" style="max-width: 600px; min-height: auto; padding: 40px; background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(20px); border-radius: 24px; border: 1px solid rgba(255,255,255,0.2);">
            <div style="text-align: center; margin-bottom: 32px;">
                <div class="rz-login-brand__icon" style="margin: 0 auto 16px; background: var(--rz-primary); width: 64px; height: 64px; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white;">
                    <x-lucide-home class="w-8 h-8" />
                </div>
                <h2 style="font-family: 'Cormorant Garamond', serif; font-size: 32px; font-weight: 600; color: var(--rz-heading); margin: 0 0 8px;">Famoronana ny toeram-pambolenao</h2>
                <p style="color: var(--rz-muted); font-size: 15px;">Ity no dingana farany mba hanombohanao ny fitantanana ny fambolenao.</p>
            </div>

            <form method="POST" action="{{ route('onboarding.store') }}" class="rz-form" style="max-width: 100%;">
                @csrf

                <div class="rz-field">
                    <label class="rz-field__label" for="nom">Anaran'ny toeram-pambolena</label>
                    <input type="text" id="nom" name="nom" class="rz-field__input" value="{{ old('nom') }}" required placeholder="Ohatra: Rizières d'Analamanga">
                    @error('nom') <span class="rz-field__error">{{ $message }}</span> @enderror
                </div>

                <div class="rz-field">
                    <label class="rz-field__label" for="localisation">Toerana (Fokontany / Tanàna)</label>
                    <input type="text" id="localisation" name="localisation" class="rz-field__input" value="{{ old('localisation') }}" required placeholder="Ohatra: Ambohidratrimo">
                    @error('localisation') <span class="rz-field__error">{{ $message }}</span> @enderror
                </div>

                <div class="rz-field">
                    <label class="rz-field__label" for="superficie_ha">Velarantany (ha)</label>
                    <input type="number" step="0.01" id="superficie_ha" name="superficie_ha" class="rz-field__input" value="{{ old('superficie_ha') }}" required placeholder="Ohatra: 12.5">
                    @error('superficie_ha') <span class="rz-field__error">{{ $message }}</span> @enderror
                </div>

                <button type="submit" class="rz-btn rz-btn--primary" style="width: 100%; margin-top: 16px; justify-content: center;">
                    Hamorona ny toeram-pambolena
                </button>
            </form>
        </div>
    </div>
@endsection