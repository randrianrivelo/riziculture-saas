<?php

namespace App\Http\Requests\Parcelle;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreParcelleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('create', \App\Models\Parcelle::class);
    }

    public function rules(): array
    {
        $exploitationId = $this->user()->exploitation_id;

        return [
            'code' => [
                'required', 'string', 'max:50',
                // Règle unique EXPLICITE par exploitation : le Global Scope ne s'applique pas aux validations
                Rule::unique('parcelles', 'code')->where('exploitation_id', $exploitationId),
            ],
            'nom'           => ['required', 'string', 'max:255'],
            'superficie_ha' => ['required', 'numeric', 'gt:0'],
            'localisation'  => ['nullable', 'string', 'max:255'],
        ];
    }
}