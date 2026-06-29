<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ContactRequest extends FormRequest
{
    public function authorize() {
        return true;
    }

    public function rules() {
        return [
            'name'      => 'required|string|max:255',
            'email'     => 'required|email',
            'phone'     => 'nullable|string|max:20',
            'address'   => 'nullable|string|max:255',
            'user_type' => 'nullable|string',
            'message'   => 'required|string|max:1000',
        ];
    }
}
