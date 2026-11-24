<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreVarieteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('create', \App\Models\VarieteRiz::class);
    }

    public function rules(): array
    {
        return [
            'nom'                 => ['required', 'string', 'max:255', 'unique:varietes_riz,nom'],
            'cycle_jours'         => ['required', 'integer', 'min:1', 'max:400'],
            'rendement_reference' => ['nullable', 'numeric', 'min:0'],
            'source'              => ['required', 'string', 'max:255'],
        ];
    }
}