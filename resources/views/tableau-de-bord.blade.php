@extends('layouts.app', ['title' => __('messages.dashboard.titre')])

@section('content')
    <div class="rz-dashboard">
        <h1>{{ __('messages.dashboard.titre') }}</h1>

        @if (auth()->user()->role?->value === 'administrateur')
            <x-carte :titre="__('messages.dashboard.bienvenue_admin')">
                <p>{{ __('messages.dashboard.admin_description') }}</p>
                <x-bouton :href="route('admin.exploitations.index')" type="primary">
                    {{ __('messages.admin.exploitations') }}
                </x-bouton>
                <x-bouton :href="route('admin.users.index')" type="ghost">
                    {{ __('messages.admin.utilisateurs') }}
                </x-bouton>
                <x-bouton :href="route('responsable.techniciens.index')" type="primary">
                    {{ __('messages.technicien.titre') }}
                </x-bouton>
            </x-carte>
        @elseif (auth()->user()->role?->value === 'responsable')
            <x-carte :titre="__('messages.dashboard.bienvenue_responsable')">
                <p>{{ __('messages.dashboard.responsable_description') }}</p>
            </x-carte>
        @else
            <x-carte :titre="__('messages.dashboard.bienvenue_technicien')">
                <p>{{ __('messages.dashboard.technicien_description') }}</p>
            </x-carte>
        @endif
    </div>
@endsection