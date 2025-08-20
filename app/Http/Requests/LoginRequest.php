<?php

namespace App\Http\Requests;

use App\Enums\Status;
use Illuminate\Foundation\Http\FormRequest;

class LoginRequest extends FormRequest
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
            'email'     => 'required|email',
            'password'  => 'required|string',
            'remember'  => 'sometimes|boolean',
        ];

        if (settings('recaptcha_status') == Status::ACTIVE->value) {
            $rules['g-recaptcha-response']  = 'required|recaptcha'; // g-recaptcha code is in AppServiceProvider
        }

        return  $rules;

    }

    public function messages(): array
    {
        return [
            'g-recaptcha-response.required' => ___('alert.captcha_required'),
        ];
    }
}
