<?php

namespace App\Http\Requests\Stock;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreMouvementRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('create', \App\Models\Intrant::class);
    }

    public function rules(): array
    {
        return [
            'type'            => ['required', 'in:initial,entree,sortie,consommation,ajustement'],
            'quantite'        => ['required', 'numeric', 'gt:0'],
            'campagne_id'     => ['nullable', 'integer',
                Rule::exists('campagnes', 'id')->where('exploitation_id', $this->user()->exploitation_id)],
            'motif'           => ['nullable', 'string', 'max:255'],
            'date_mouvement'  => ['required', 'date', 'before_or_equal:today'],
        ];
    }
}