<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SignInRequest extends FormRequest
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
            'phone_code' => 'required|string|max:5',
            'phone' => 'required|string|min:10|max:15',
        ];
    }

    //message for validation
    public function messages(): array
    {
        return [
            'phone_code.required' => 'The phone code is required.',
            'phone.required' => 'The phone number is required.',
            'phone.min' => 'The phone number must be at least 10 characters.',
            'phone.max' => 'The phone number may not be greater than 15 characters.',
            'phone_code.max' => 'The phone code may not be greater than 5 characters.', 
        ];
    }
}
