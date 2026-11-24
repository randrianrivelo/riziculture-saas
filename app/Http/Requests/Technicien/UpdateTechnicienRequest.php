<?php

namespace App\Http\Requests\Technicien;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateTechnicienRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('update', $this->route('technicien'));
    }

    public function rules(): array
    {
        $technicien = $this->route('technicien');

        return [
            'nom'      => ['required', 'string', 'max:255'],
            'email'    => ['required', 'email', Rule::unique('users', 'email')->ignore($technicien->id)],
            'telephone'=> ['nullable', 'string', 'max:20'],
            'password' => ['nullable', 'string', 'min:8'],
        ];
    }
}