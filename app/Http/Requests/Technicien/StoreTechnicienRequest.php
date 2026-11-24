<?php

namespace App\Http\Requests\Technicien;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class StoreTechnicienRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('createTechnicien', \App\Models\User::class);
    }

    public function rules(): array
    {
        return [
            'nom'      => ['required', 'string', 'max:255'],
            'email'    => ['required', 'email', 'unique:users,email'],
            'telephone'=> ['nullable', 'string', 'max:20'],
            'password' => ['required', 'string', Password::min(8)],
        ];
    }
}