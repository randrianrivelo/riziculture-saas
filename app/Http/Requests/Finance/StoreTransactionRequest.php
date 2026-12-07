<?php

namespace App\Http\Requests\Finance;

use App\Services\FinanceService;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreTransactionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('create', \App\Models\TransactionFinanciere::class);
    }

    public function rules(): array
    {
        return [
            'type'                => ['required', 'in:depense,recette'],
            'categorie'           => ['required', Rule::in(FinanceService::CATEGORIES)],
            'montant'             => ['required', 'numeric', 'gt:0'],
            'campagne_id'         => ['nullable', 'integer',
                Rule::exists('campagnes', 'id')->where('exploitation_id', $this->user()->exploitation_id)],
            'note_confidentielle' => ['nullable', 'string', 'max:2000'],
            'date_operation'      => ['required', 'date', 'before_or_equal:today'],
        ];
    }
}