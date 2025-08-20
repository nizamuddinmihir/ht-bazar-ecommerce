<?php

namespace App\Http\Requests\User;

use App\Enums\Gender;
use App\Enums\Status;
use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class SignupRequest extends FormRequest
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
        $rules = [
            'name'              => 'required|string|min:3|max:50',
            'email'             => [
                                    'required',
                                    'email',
                                    Rule::unique('users', 'email')->whereNotNull('email_verified_at'),
                                ],
            'phone'             => [
                                    'required',
                                    'regex:/^(?:\+?(\d{1,3}))?[-. (]*(\d{3})[-. )]*(\d{3})[-. ]*(\d{4})$/',
                                    Rule::unique('users', 'phone')->whereNotNull('email_verified_at'),
                                ],
            // 'gender'            => 'required|' . Rule::in(array_column(Gender::cases(), 'value')),
            // 'date_of_birth'      => 'required|date|before:10 years ago|after:100 years ago',
            'password'          => 'required|string|min:6|max:32',
            'confirm_password'  => 'required|same:password',
        ];

        if (settings('recaptcha_status') == Status::ACTIVE->value) {
            $rules['g-recaptcha-response']  = 'required|recaptcha'; // g-recaptcha code is in AppServiceProvider
        }

        return  $rules;
    }

    public function prepareForValidation()
    {
        if ($this->country_code)  $this->merge(['phone' =>  '+' . $this->country_code . $this->phone,]);
    }

    public function messages(): array
    {
        return ['g-recaptcha-response.required' => ___('alert.captcha_required'),];
    }
}
