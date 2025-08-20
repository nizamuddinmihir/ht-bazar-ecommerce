<?php

namespace App\Http\Requests\Product\SubCategory;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class SubCategoryUpdateRequest extends FormRequest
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
            'title'             => 'required|string|max:100|'.Rule::unique('sub_categories')->ignore($this->id)->whereNull('deleted_at'),
            'position'          => 'nullable|numeric|min:0',
            'status'            => 'required|boolean',
            'category_id'       => 'required|exists:categories,id',
            
            'meta_title'            => 'string|nullable',
            'seo_keywords'          => 'string|nullable',
            'meta_description'      => 'string|nullable',
        ];
    }

    public function attributes()
    {
        return [
            'category_id'       => 'Category',
        ];
    }
}
