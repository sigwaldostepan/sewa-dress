<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UserRequest extends FormRequest
{
    public function authorize()
    {
        // only allow updates if the user is logged in
        return backpack_auth()->check();
    }

    public function rules()
    {
        return [
            // 'name' => 'required|min:5|max:255'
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