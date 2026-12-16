<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreBookingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'event_id' => 'required|exists:events,id',
            'seat_ids' => 'required|array|min:1|max:5',
            'seat_ids.*' => 'required|exists:seats,id',
            'guest_name' => 'required|string|max:255',
            'guest_type' => 'required|in:umum,instansi',
            'institution_name' => 'required_if:guest_type,instansi|nullable|string|max:255',
        ];
    }

    public function messages(): array
    {
        return [
            'seat_ids.required' => 'Anda harus memilih minimal satu kursi.',
            'seat_ids.min' => 'Anda harus memilih minimal satu kursi.',
            'seat_ids.max' => 'Batas maksimal pemesanan adalah 5 tiket.',
            'institution_name.required_if' => 'Nama instansi wajib diisi jika tipe pengunjung adalah Instansi.',
        ];
    }
}
