@extends('layouts.app', ['title' => __('messages.auth.connexion')])

@section('content')
    <div class="rz-auth">
        <x-carte :titre="__('messages.auth.connexion')">
            <form method="POST" action="{{ route('login.post') }}" class="rz-form">
                @csrf

                <x-champ
                    name="email"
                    type="email"
                    :label="__('messages.auth.email')"
                    required
                    autofocus
                />

                <x-champ
                    name="password"
                    type="password"
                    :label="__('messages.auth.mot_de_passe')"
                    required
                />

                <div class="rz-field rz-field--checkbox">
                    <label>
                        <input type="checkbox" name="remember" value="1"
                               {{ old('remember') ? 'checked' : '' }}>
                        {{ __('messages.auth.se_souvenir') }}
                    </label>
                </div>

                <x-bouton type="primary">
                    {{ __('messages.auth.se_connecter') }}
                </x-bouton>
            </form>
        </x-carte>
    </div>
@endsection