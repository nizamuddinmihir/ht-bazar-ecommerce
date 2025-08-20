<?php

namespace App\Http\Requests\User;

use App\Enums\Gender;
use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class StoreUserRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        // dd($this->all());
        return [

            'name'          => ['required', 'string', 'min:4', 'max:50'],
            'email'         => 'required|string|unique:users,email,',
            'date_of_birth' => ['required'],
            'gender'        => 'nullable|' . Rule::in(array_column(Gender::cases(), 'value')),
            'phone'      => ['required', 'regex:/^\+?[1-9][0-9]{7,14}$/', 'unique:users,phone'],
            'role'       => ['required', 'exists:roles,id'],
            'password'      => ['nullable', 'string', 'min:6'],
            'nid_number'    => ['nullable', 'numeric'],
            'status'        => ['required', 'boolean'],

            'nid'           => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5098',
            'image'         => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5098',
        ];
    }

    public function messages()
    {
        return [
            'gender.required'  => 'Please select a gender.'
        ];
    }
}
