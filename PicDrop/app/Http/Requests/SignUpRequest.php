<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SignUpRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
         return [
            'firstname' => 'required|string',
            'lastname' => 'required|string',
            'image' => 'nullable',
            'email' => 'required|string|email|unique:users,email',
            'phone_code' => 'required|string|max:5',
            'phone' => 'required|string|max:15|unique:users,phone',
        ];
    }

    //message for validation
    public function messages(): array
    {
        return [
            'firstname.required' => 'First name is required',
            'lastname.required' => 'Last name is required',
            'email.required' => 'Email is required',
            'email.email' => 'Email must be a valid email address',
            'email.unique' => 'Email already exists',
            'phone_code.required' => 'Phone code is required',
            'phone.required' => 'Phone number is required',
            'phone.unique' => 'Phone number already exists',
        ];
    }
}
