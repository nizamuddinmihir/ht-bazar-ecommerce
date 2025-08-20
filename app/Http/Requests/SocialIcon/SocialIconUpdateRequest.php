<?php

namespace App\Http\Requests\SocialIcon;

use Illuminate\Foundation\Http\FormRequest;

class SocialIconUpdateRequest extends FormRequest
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
            'title'         => 'required|string|max:100|unique:social_icons,title,'.  $this->id .',id',
            'icon'          => 'required',
            'link'          => 'nullable',
            'position'      => 'nullable|numeric|min:0',
            'status'        => 'required|boolean',
        ];
    }
}
