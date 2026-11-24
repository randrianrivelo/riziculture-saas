<?php

namespace App\Http\Requests\Incident;

use Illuminate\Foundation\Http\FormRequest;

class StoreIncidentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('declarer', \App\Models\Incident::class);
    }

    public function rules(): array
    {
        return [
            'type'          => ['required', 'in:cyclone,pyriculariose,autre'],
            'gravite'       => ['required', 'integer', 'between:1,5'],
            'description'   => ['required', 'string', 'max:2000'],
            'date_incident' => ['required', 'date', 'before_or_equal:today'],
        ];
    }
}