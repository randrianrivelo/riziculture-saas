<?php

namespace App\Http\Requests\Campagne;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreCampagneRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('create', \App\Models\Campagne::class);
    }

    public function rules(): array
    {
        $exploitationId = $this->user()->exploitation_id;

        return [
            'nom' => ['required', 'string', 'max:255'],
            'parcelle_id' => [
                'required', 'integer',
                // exists EXPLICITE par exploitation : le Global Scope ne s'applique pas aux validations
                Rule::exists('parcelles', 'id')->where('exploitation_id', $exploitationId),
            ],
            'variete_id' => [
                'required', 'integer',
                Rule::exists('varietes_riz', 'id')->where('archive', false),
            ],
            'date_debut'      => ['required', 'date'],
            'date_fin_prevue' => ['required', 'date', 'after:date_debut'],
            'budget_eau_m3'   => ['required', 'numeric', 'gt:0'],
        ];
    }
}