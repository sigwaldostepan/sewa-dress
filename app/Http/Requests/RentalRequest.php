<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Date;

class RentalRequest extends FormRequest
{
    public function authorize()
    {
        // only allow updates if the user is logged in
        return backpack_auth()->check();
    }

    public function rules()
    {
        return [
            'customer_id' => ['required', 'exists:customers,id'],
            'rental_date' => ['required', 'date'],
            'return_date' => ['nullable', 'date', 'after_or_equal:rental_date'],
            'status' => ['required', 'string'],
            'notes' => ['nullable', 'string'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.dress_id' => ['required', 'exists:dresses,id'],
            'items.*.price' => ['required', 'numeric', 'min:0'],
        ];
    }

    public function attributes()
    {
        return [
            //
        ];
    }

    public function messages()
    {
        return [
            //
        ];
    }
}