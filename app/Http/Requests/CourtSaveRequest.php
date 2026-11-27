<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CourtSaveRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->isAdmin();
    }

    public function rules(): array
    {
        $courtId = $this->route('court') ? $this->route('court')->id : null;

        return [
            'court_type_id' => ['required', 'exists:court_types,id'],
            'name' => ['required', 'string', 'max:100'],
            'code' => ['required', 'string', 'max:20', 'unique:courts,code,' . $courtId],
            'floor_type' => ['required', 'string', 'max:100'],
            'price_per_hour' => ['required', 'numeric', 'min:0'],
            'weekend_price_per_hour' => ['nullable', 'numeric', 'min:0'],
            'description' => ['nullable', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:10240'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }
}
