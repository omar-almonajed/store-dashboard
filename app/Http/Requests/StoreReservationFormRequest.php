<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreReservationFormRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'dish_id' => ['required', 'exists:dishes,id'],
            'quantity' => ['required', 'integer', 'min:1'],
        ];
    }
}