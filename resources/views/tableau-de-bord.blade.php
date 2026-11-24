@extends('layouts.app', ['title' => __('messages.dashboard.titre')])

@section('content')
    <div class="rz-dashboard">
        <h1>{{ __('messages.dashboard.titre') }}</h1>

        @if (auth()->user()->role?->value === 'administrateur')
            <x-carte :titre="__('messages.dashboard.bienvenue_admin')">
                <p>{{ __('messages.dashboard.admin_description') }}</p>
                <div class="rz-actions">
                    <x-bouton :href="route('admin.exploitations.index')" type="primary">
                        {{ __('messages.admin.exploitations') }}
                    </x-bouton>
                    <x-bouton :href="route('admin.users.index')" type="ghost">
                        {{ __('messages.admin.utilisateurs') }}
                    </x-bouton>
                    <x-bouton :href="route('admin.varietes.index')" type="ghost">
                        {{ __('messages.variete.titre') }}
                    </x-bouton>
                </div>
            </x-carte>

        @elseif (auth()->user()->role?->value === 'responsable')
            <x-carte :titre="__('messages.dashboard.bienvenue_responsable')">
                <p>{{ __('messages.dashboard.responsable_description') }}</p>
                <div class="rz-actions">
                    <x-bouton :href="route('responsable.techniciens.index')" type="primary">
                        {{ __('messages.technicien.titre') }}
                    </x-bouton>
                    <x-bouton :href="route('parcelles.index')" type="ghost">
                        {{ __('messages.parcelle.titre') }}
                    </x-bouton>
                    <x-bouton :href="route('campagnes.index')" type="ghost">
                        {{ __('messages.campagne.titre') }}
                    </x-bouton>
                    <x-bouton :href="route('incidents.index')" type="ghost">
                        {{ __('messages.incident.titre') }}
                    </x-bouton>
                </div>
            </x-carte>

        @else
            <x-carte :titre="__('messages.dashboard.bienvenue_technicien')">
                <p>{{ __('messages.dashboard.technicien_description') }}</p>
                <div class="rz-actions">
                    <x-bouton :href="route('parcelles.index')" type="primary">
                        {{ __('messages.parcelle.titre') }}
                    </x-bouton>
                    <x-bouton :href="route('campagnes.index')" type="ghost">
                        {{ __('messages.campagne.titre') }}
                    </x-bouton>
                    <x-bouton :href="route('incidents.index')" type="ghost">
                        {{ __('messages.incident.titre') }}
                    </x-bouton>
                </div>
            </x-carte>
        @endif
    </div>
@endsection