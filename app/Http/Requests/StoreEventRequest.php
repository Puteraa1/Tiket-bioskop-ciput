<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreEventRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'show_time' => 'required|date|after:now',
            'ticket_price' => 'required|numeric|min:0',
            'seat_rows' => 'required|integer|between:1,26',
            'seat_columns' => 'required|integer|between:1,30',
            'aisle_columns' => ['nullable', 'string', 'regex:/^\d+(,\d+)*$/'],
            'aisle_rows' => ['nullable', 'string', 'regex:/^\d+(,\d+)*$/'],
        ];
    }
}
