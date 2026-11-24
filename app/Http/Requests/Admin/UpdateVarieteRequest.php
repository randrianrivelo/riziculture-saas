<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateVarieteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('update', $this->route('variete'));
    }

    public function rules(): array
    {
        return [
            'nom'                 => ['required', 'string', 'max:255',
                Rule::unique('varietes_riz', 'nom')->ignore($this->route('variete')->id)],
            'cycle_jours'         => ['required', 'integer', 'min:1', 'max:400'],
            'rendement_reference' => ['nullable', 'numeric', 'min:0'],
            'source'              => ['required', 'string', 'max:255'],
        ];
    }
}