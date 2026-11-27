<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TournamentSaveRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->isAdmin();
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:150'],
            'court_type_id' => ['required', 'exists:court_types,id'],
            'description' => ['required', 'string'],
            'rules' => ['nullable', 'string'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'location' => ['required', 'string', 'max:150'],
            'registration_fee' => ['required', 'numeric', 'min:0'],
            'max_participants' => ['required', 'integer', 'min:2', 'max:128'],
            'registration_deadline' => ['required', 'date', 'before_or_equal:start_date'],
            'category' => ['required', 'in:futsal,badminton_ganda,badminton_tunggal'],
            'prize_pool' => ['nullable', 'string', 'max:150'],
            'status' => ['required', 'in:open,ongoing,completed,cancelled'],
            'banner_image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:10240'],
        ];
    }
}
