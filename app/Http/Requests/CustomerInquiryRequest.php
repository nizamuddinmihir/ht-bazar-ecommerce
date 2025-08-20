<?php

namespace App\Http\Requests;

use App\Enums\CustomerInquiryStatus;
use Illuminate\Foundation\Http\FormRequest;

class CustomerInquiryRequest extends FormRequest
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
            'first_name'   => 'required|string|max:50',
            'last_name'    => 'required|string|max:50',
            'email'        => 'required|email|max:191',
            'phone_number' => 'nullable|string|max:20',
            'message'      => 'required|string|min:10|max:1000',
        ];
    }
}
