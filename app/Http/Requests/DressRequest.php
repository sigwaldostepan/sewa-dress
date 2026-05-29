<?php

namespace App\Http\Requests;

use App\Enums\DressSize;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class DressRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        // only allow updates if the user is logged in
        return backpack_auth()->check();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'name' => ['required', 'string', 'min:3', 'max:255'],
            'description' => ['required', 'string'],
            'code' => ['nullable', 'string', 'max:9'],
            'image' => [$this->isMethod('PUT') || $this->isMethod('PATCH') ? 'nullable' : 'required', 'file', 'image', 'max:2048'],
            'stock' => ['required', 'integer', 'min:0'],
            'price' => ['required', 'numeric', 'min:0'],
            'size' => ['required', Rule::in(array_column(DressSize::cases(), 'name'))],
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