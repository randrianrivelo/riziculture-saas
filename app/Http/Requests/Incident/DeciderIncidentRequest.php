<?php

namespace App\Http\Requests\Incident;

use Illuminate\Foundation\Http\FormRequest;

class DeciderIncidentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('decider', $this->route('incident'));
    }

    public function rules(): array
    {
        return [
            'decision' => ['required', 'in:valide,rejete'],
        ];
    }
}