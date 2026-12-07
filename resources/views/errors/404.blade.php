@extends('layouts.public', ['title' => 'Page introuvable'])

@section('content')
    <div class="rz-login-page" style="background: url('/images/jour.png') center/cover;">
        <div class="rz-login-video-overlay"></div>
        
        <div class="rz-auth-container" style="max-width: 500px; min-height: auto; padding: 40px; background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(20px); border-radius: 24px; text-align: center;">
            <div style="font-family: 'Cormorant Garamond', serif; font-size: 100px; font-weight: 700; color: var(--rz-primary); line-height: 1;">
                404
            </div>
            <h2 style="font-family: 'Cormorant Garamond', serif; font-size: 32px; font-weight: 600; color: var(--rz-heading); margin: 16px 0 8px;">
                Page introuvable
            </h2>
            <p style="color: var(--rz-muted); font-size: 15px; margin-bottom: 24px;">
                Désolé, la page que vous recherchez n'existe pas ou a été déplacée.
            </p>
            <a href="{{ route('tableau-de-bord') }}" class="rz-btn rz-btn--primary" style="width: 100%; justify-content: center;">
                <x-lucide-home class="w-4 h-4" /> Retour au tableau de bord
            </a>
        </div>
    </div>
@endsection