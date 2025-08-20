<?php

namespace App\Http\Requests\Product;

use App\Enums\Visiblity;
use App\Enums\ProductType;
use App\Enums\PaymentMethod;
use Illuminate\Validation\Rule;
use App\Enums\CountryWiseVisiblity;
use Illuminate\Foundation\Http\FormRequest;

class ProductUpdateRequest extends FormRequest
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
            'image'                             => 'nullable|file|mimes:png,jpg,jpeg,webp|max:10124',

            'category'                          => 'required|exists:categories,id',
            'sub_category'                      => 'nullable|exists:sub_categories,id',

            'status'                            => 'required|boolean',
            'position'                          => 'nullable|numeric|min:0',

            'short_description'                 => 'nullable|string',
            'description'                       => 'nullable|string',
            'additional_information'            => 'nullable|string',

            'sku'                               => 'array',
            'sku.*'                             => 'required|string',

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
            'sku.*'                             => 'sku',
            'stock.*'                           => 'stock',
            'selling_price.*'                   => 'selling price',
            'discount_price.*'                  => 'discount price',

        ];
    }
}
