@extends('layouts.app', ['title' => __('messages.recolte.titre')])

@section('content')
    <x-carte>
        <div class="rz-toolbar">
            <h1>{{ __('messages.recolte.titre') }}</h1>
            <div class="rz-actions">
                <span class="rz-badge rz-badge--success">
                    {{ __('messages.recolte.total') }} : {{ $total }} kg
                </span>
            </div>
        </div>

        <x-tableau :entetes="[
            __('messages.recolte.date'),
            __('messages.campagne.titre'),
            __('messages.recolte.quantite'),
            __('messages.recolte.qualite'),
        ]">
            @forelse ($recoltes as $recolte)
                <tr>
                    <td>{{ $recolte->date_recolte?->format('d/m/Y') }}</td>
                    <td>{{ $recolte->campagne?->nom }}</td>
                    <td>{{ $recolte->quantite_kg }} kg</td>
                    <td>{{ $recolte->qualite ?? '—' }}</td>
                </tr>
            @empty
                <tr><td colspan="4">{{ __('messages.recolte.aucune') }}</td></tr>
            @endforelse
        </x-tableau>

        {{ $recoltes->links() }}
    </x-carte>
@endsection