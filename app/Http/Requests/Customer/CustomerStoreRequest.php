<?php

namespace App\Http\Requests\Customer;

use App\Enums\UserStatus;
use Illuminate\Foundation\Http\FormRequest;

class CustomerStoreRequest extends FormRequest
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
            'name'          => 'required|string|min:2|max:50',
            'email'         => 'required|string|unique:users,email,',
            'phone'         => ['nullable', 'regex:/^(?:\+?(\d{1,3}))?[-. (]*(\d{3})[-. )]*(\d{3})[-. ]*(\d{4})$/', 'unique:users,phone'],
            'image'         => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5098', 
            'status'        => 'required|in:' . implode(',', array_column(UserStatus::cases(), 'value')),
            'password'      => 'nullable|min:6|max:32',
            'role'          => 'required|in:2,3',
            'address'       => 'nullable|string|max:255',
        ];
    }
}
