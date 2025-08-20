<?php

namespace App\Http\Requests\Product;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class ProductStoreRequest extends FormRequest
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
            'name'                              => 'required|string|max:100|' . Rule::unique('products')->ignore($this->id)->whereNull('deleted_at'),
            'permalink'                         => 'nullable|string',

            'image'                             => 'required|array|min:1',
            'image.*'                           => 'image|mimes:png,jpg,jpeg,webp|max:50124',

            'category'                          => 'required|exists:categories,id',
            'sub_category'                      => 'nullable|exists:sub_categories,id',

            'status'                            => 'required|boolean',
            'position'                          => 'nullable|numeric|min:0',

            'description'                       => 'nullable|string',

            'stock'                             => 'array',
            'stock.*'                           => 'required|numeric',

            'selling_price.*'                   => 'required|numeric',

            'discount_price.*'                  => 'nullable|numeric',


            'meta_title'                        => 'string|nullable',
            'seo_keywords'                      => 'string|nullable',
            'meta_description'                  => 'string|nullable',
        ];
    }

    public function attributes()
    {
        return [
            'stock.*'                           => 'stock',
            'selling_price.*'                   => 'selling price',
            'discount_price.*'                  => 'discount price',
        ];
    }
}
