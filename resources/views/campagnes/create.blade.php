@extends('layouts.app', ['title' => __('messages.campagne.nouvelle')])

@section('content')
    <x-carte :titre="__('messages.campagne.nouvelle')">
        <form method="POST" action="{{ route('campagnes.store') }}" class="rz-form">
            @csrf

            <x-champ name="nom" :label="__('messages.campagne.nom')" required />

            <x-champ name="parcelle_id" type="select" :label="__('messages.parcelle.titre')" required>
                <option value="">{{ __('messages.campagne.choisir') }}</option>
                @foreach ($parcelles as $p)
                    <option value="{{ $p->id }}" @selected(old('parcelle_id') == $p->id)>
                        {{ $p->code }} — {{ $p->nom }}
                    </option>
                @endforeach
            </x-champ>

            <x-champ name="variete_id" type="select" :label="__('messages.variete.titre')" required>
                <option value="">{{ __('messages.campagne.choisir') }}</option>
                @foreach ($varietes as $v)
                    <option value="{{ $v->id }}" @selected(old('variete_id') == $v->id)>
                        {{ $v->nom }} ({{ $v->cycle_jours }} j)
                    </option>
                @endforeach
            </x-champ>

            <x-champ name="date_debut" type="date" :label="__('messages.campagne.date_debut')" required />
            <x-champ name="date_fin_prevue" type="date" :label="__('messages.campagne.date_fin_prevue')" required />
            <x-champ name="budget_eau_m3" type="number" step="0.01" :label="__('messages.campagne.budget_eau')" required />

            <x-bouton type="primary">{{ __('messages.admin.enregistrer') }}</x-bouton>
        </form>
    </x-carte>
@endsection