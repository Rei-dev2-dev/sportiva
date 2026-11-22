<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class BookingCreateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'court_id' => ['required', 'exists:courts,id'],
            'booking_date' => ['required', 'date', 'after_or_equal:today'],
            'start_time' => ['required', 'date_format:H:i,H:i:s'],
            'duration_hours' => ['required', 'integer', 'min:1', 'max:6'],
            'payment_type' => ['required', 'in:full,dp'],
            'payment_method' => ['required', 'in:qris,transfer_bca,transfer_mandiri,cash'],
            'promo_code' => ['nullable', 'string', 'max:50'],
            'notes' => ['nullable', 'string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'court_id.required' => 'Lapangan wajib dipilih.',
            'booking_date.required' => 'Tanggal booking wajib dipilih.',
            'booking_date.after_or_equal' => 'Tanggal booking tidak boleh di masa lampau.',
            'start_time.required' => 'Jam mulai sewa wajib dipilih.',
            'duration_hours.required' => 'Durasi sewa wajib dipilih.',
            'duration_hours.min' => 'Durasi sewa minimal 1 jam.',
            'duration_hours.max' => 'Durasi sewa maksimal 6 jam sekali booking.',
            'payment_type.required' => 'Tipe pembayaran wajib dipilih (DP atau Lunas).',
        ];
    }
}
