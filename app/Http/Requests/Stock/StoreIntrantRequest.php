<?php

namespace App\Http\Requests\Stock;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreIntrantRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('create', \App\Models\Intrant::class);
    }

    public function rules(): array
    {
        $exploitationId = $this->user()->exploitation_id;

        return [
            'nom'            => ['required', 'string', 'max:255',
                Rule::unique('intrants', 'nom')->where('exploitation_id', $exploitationId)],
            'type'           => ['required', 'in:semence,engrais,pesticide,autre'],
            'unite'          => ['required', 'string', 'max:20'],
            'seuil_critique' => ['required', 'numeric', 'min:0'],
            'stock_initial'  => ['nullable', 'numeric', 'min:0'],
            'actif'          => ['boolean'],
        ];
    }
}