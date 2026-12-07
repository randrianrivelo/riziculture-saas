<?php

namespace App\Http\Requests\Recolte;

use Illuminate\Foundation\Http\FormRequest;

class StoreRecolteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('create', \App\Models\Recolte::class);
    }

    public function rules(): array
    {
        return [
            'quantite_kg'  => ['required', 'numeric', 'gt:0'],
            'date_recolte' => ['required', 'date', 'before_or_equal:today'],
            'qualite'      => ['nullable', 'string', 'max:100'],
        ];
    }
}