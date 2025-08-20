<?php

namespace App\Http\Requests\Product\Category;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class CategoryUpdateRequest extends FormRequest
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
            'title'             => 'required|string|max:100|' . Rule::unique('categories')->ignore($this->id)->whereNull('deleted_at'),
            'image'             => 'nullable|image|mimes:jpeg,png,jpg,gif,webp,svg|max:5120',
            'icon'              => 'string|nullable',
            'position'          => 'nullable|numeric|min:0',
            'status'            => 'required|boolean',

            'meta_title'        => 'string|nullable',
            'seo_keywords'      => 'string|nullable',
            'meta_description'  => 'string|nullable',
        ];
    }
}
