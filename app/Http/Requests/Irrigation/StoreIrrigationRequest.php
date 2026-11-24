<?php

namespace App\Http\Requests\Irrigation;

use Illuminate\Foundation\Http\FormRequest;

class StoreIrrigationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('create', \App\Models\Irrigation::class);
    }

    public function rules(): array
    {
        return [
            'volume_m3'       => ['required', 'numeric', 'gt:0'],
            'date_irrigation' => ['required', 'date', 'before_or_equal:today'],
            'observation'     => ['nullable', 'string', 'max:1000'],
        ];
    }
}