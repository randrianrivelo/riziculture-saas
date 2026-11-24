<?php

namespace App\Http\Requests\Parcelle;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateParcelleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('update', $this->route('parcelle'));
    }

    public function rules(): array
    {
        $parcelle = $this->route('parcelle');

        return [
            'code' => [
                'required', 'string', 'max:50',
                Rule::unique('parcelles', 'code')
                    ->where('exploitation_id', $parcelle->exploitation_id)
                    ->ignore($parcelle->id),
            ],
            'nom'           => ['required', 'string', 'max:255'],
            'superficie_ha' => ['required', 'numeric', 'gt:0'],
            'localisation'  => ['nullable', 'string', 'max:255'],
        ];
    }
}