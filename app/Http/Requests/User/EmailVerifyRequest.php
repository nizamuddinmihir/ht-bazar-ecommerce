<?php

namespace App\Http\Requests\User;

use Illuminate\Validation\Rule;
use Illuminate\Http\JsonResponse;
use Illuminate\Foundation\Http\FormRequest;

class EmailVerifyRequest extends FormRequest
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
            // 'email' => 'required|email|exists:users,email',
            'email' => ['required', 'email', Rule::exists('users', 'email')->whereNotNull('role_id'),],
        ];
    }

    
    public function messages(): array
    {
        return ['email.exists' => ___('alert.The :attribute is not exists'),];
    }

    // public function response(array $errors)
    // {
    //     if ($this->expectsJson()) {
    //         return new JsonResponse($errors, JsonResponse::HTTP_UNPROCESSABLE_ENTITY);
    //     }

    //     return parent::response($errors);
    // }
}
