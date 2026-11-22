<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TournamentRegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'team_name' => ['required', 'string', 'max:100'],
            'manager_name' => ['required', 'string', 'max:100'],
            'manager_phone' => ['required', 'string', 'max:20'],
            'manager_email' => ['required', 'email', 'max:100'],
            'proof_image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:3072'],
            'notes' => ['nullable', 'string', 'max:500'],
            'players' => ['required', 'array', 'min:2', 'max:12'],
            'players.*.name' => ['required', 'string', 'max:100'],
            'players.*.number' => ['nullable', 'integer', 'min:1', 'max:99'],
            'players.*.role' => ['nullable', 'string', 'max:50'],
        ];
    }

    public function messages(): array
    {
        return [
            'team_name.required' => 'Nama tim atau perwakilan wajib diisi.',
            'manager_name.required' => 'Nama manajer / penanggung jawab wajib diisi.',
            'manager_phone.required' => 'Nomor WhatsApp / telepon wajib diisi.',
            'manager_email.required' => 'Email wajib diisi.',
            'players.required' => 'Daftar nama pemain wajib diisi minimal 2 orang.',
            'players.*.name.required' => 'Nama setiap pemain wajib diisi.',
        ];
    }
}
