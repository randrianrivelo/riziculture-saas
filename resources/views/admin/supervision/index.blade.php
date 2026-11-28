@extends('layouts.app', ['title' => __('messages.supervision.titre')])

@section('content')
    <x-carte :titre="__('messages.supervision.titre')">
        <div class="rz-stats-grid">
            <div class="rz-stat">
                <div class="rz-stat__valeur">{{ $stats['exploitations_actives'] }}</div>
                <div class="rz-stat__label">{{ __('messages.supervision.exploitations_actives') }}</div>
            </div>
            <div class="rz-stat">
                <div class="rz-stat__valeur">{{ $stats['utilisateurs_total'] }}</div>
                <div class="rz-stat__label">{{ __('messages.supervision.utilisateurs_total') }}</div>
            </div>
            <div class="rz-stat">
                <div class="rz-stat__valeur">{{ $stats['administrateurs'] }}</div>
                <div class="rz-stat__label">{{ __('messages.supervision.administrateurs') }}</div>
            </div>
            <div class="rz-stat">
                <div class="rz-stat__valeur">{{ $stats['responsables'] }}</div>
                <div class="rz-stat__label">{{ __('messages.supervision.responsables') }}</div>
            </div>
            <div class="rz-stat">
                <div class="rz-stat__valeur">{{ $stats['techniciens'] }}</div>
                <div class="rz-stat__label">{{ __('messages.supervision.techniciens') }}</div>
            </div>
            <div class="rz-stat">
                <div class="rz-stat__valeur">{{ $stats['journal_entrees'] }}</div>
                <div class="rz-stat__label">{{ __('messages.supervision.journal_entrees') }}</div>
            </div>
        </div>
    </x-carte>

    <x-carte :titre="__('messages.supervision.dernieres_connexions')">
        <x-tableau :entetes="[
            __('messages.supervision.utilisateur'),
            __('messages.supervision.date'),
        ]">
            @forelse ($dernieres_connexions as $connexion)
                <tr>
                    <td>{{ $connexion->user?->nom ?? '—' }} ({{ $connexion->user?->email ?? '—' }})</td>
                    <td>{{ $connexion->created_at?->format('d/m/Y H:i') }}</td>
                </tr>
            @empty
                <tr><td colspan="2">{{ __('messages.supervision.aucune_connexion') }}</td></tr>
            @endforelse
        </x-tableau>
    </x-carte>
@endsection