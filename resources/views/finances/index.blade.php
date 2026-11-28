@extends('layouts.app', ['title' => __('messages.finance.titre')])

@section('content')
    <x-carte>
        <div class="rz-toolbar">
            <h1>{{ __('messages.finance.titre') }}</h1>
            @can('create', \App\Models\TransactionFinanciere::class)
                <x-bouton :href="route('finances.create')" type="primary">
                    {{ __('messages.finance.nouvelle') }}
                </x-bouton>
            @endcan
        </div>

        <div class="rz-actions" style="margin-bottom: 1rem">
            <span class="rz-badge rz-badge--success">{{ __('messages.finance.recettes') }} : {{ $recettes }}</span>
            <span class="rz-badge rz-badge--danger">{{ __('messages.finance.depenses') }} : {{ $depenses }}</span>
            <span class="rz-badge rz-badge--neutre">{{ __('messages.finance.marge') }} : {{ $marge }}</span>
        </div>

        <form method="GET" action="{{ route('finances.index') }}" class="rz-form-row" style="margin-bottom: 1rem">
            <div class="rz-field">
                <label class="rz-field__label" for="type">{{ __('messages.finance.type') }}</label>
                <select name="type" id="type" class="rz-field__input">
                    <option value="">{{ __('messages.campagne.tous') }}</option>
                    <option value="depense" @selected($type === 'depense')>{{ __('messages.finance.type_depense') }}</option>
                    <option value="recette" @selected($type === 'recette')>{{ __('messages.finance.type_recette') }}</option>
                </select>
            </div>
            <x-bouton type="ghost">{{ __('messages.parcelle.rechercher') }}</x-bouton>
        </form>

        <x-tableau :entetes="[
            __('messages.finance.date'),
            __('messages.finance.type'),
            __('messages.finance.categorie'),
            __('messages.finance.montant'),
            __('messages.finance.campagne'),
        ]">
            @forelse ($transactions as $transaction)
                <tr>
                    <td>{{ $transaction->date_operation?->format('d/m/Y') }}</td>
                    <td>{{ __('messages.finance.type_' . $transaction->type->value) }}</td>
                    <td>{{ __('messages.finance.categorie_' . $transaction->categorie) }}</td>
                    <td>{{ $transaction->montant }}</td>
                    <td>{{ $transaction->campagne?->nom ?? '—' }}</td>
                </tr>
            @empty
                <tr><td colspan="5">{{ __('messages.finance.aucune') }}</td></tr>
            @endforelse
        </x-tableau>

        {{ $transactions->links() }}
    </x-carte>
@endsection