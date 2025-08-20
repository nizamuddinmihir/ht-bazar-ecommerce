<?php

namespace App\Http\Requests\Faqs;

use App\Enums\Status;
use Illuminate\Http\Request;
use Illuminate\Foundation\Http\FormRequest;

class FaqsUpdateRequest extends FormRequest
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
            'question'      => 'required|string|max:100|unique:frequently_ask_questions,question,' .  $this->id . ',id',
            'answer'        => 'nullable',
            'position'      => 'nullable|numeric|min:0',
            'status'        => 'required|boolean',
        ];
    }
}
