<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AddressRequest extends FormRequest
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
            'address' => 'required|string|max:255',
            'house_detail' => 'required|string',
            'pincode' => 'required|digits:6',
            'name' => 'required|string',
            'phone' => 'required|string',
            'phone_code' => 'required|string',
            'use_my_number' => 'sometimes|boolean',
            'label' => 'sometimes|string|in:home,work,other',
            'latitude' => 'sometimes|numeric',
            'longitude' => 'sometimes|numeric',
        ];
    }

    
    public function messages(): array
    {
        return [
            'address.required' => 'The address field is required.',
            'house_detail.required' => 'House detail is required.',
            'pincode.required' => 'Pincode is required.',
            'name.required' => 'Name is required.',
            'phone.required' => 'Phone number is required.',
            'phone_code.required' => 'Phone code is required.',
        ];
    }
}
