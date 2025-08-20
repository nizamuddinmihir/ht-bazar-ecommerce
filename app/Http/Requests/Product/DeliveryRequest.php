<?php

namespace App\Http\Requests\Product;

use Illuminate\Foundation\Http\FormRequest;

class DeliveryRequest extends FormRequest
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
            'stock_id'         => 'required|exists:product_stocks,id',
            'order_product_id' => 'required|exists:order_products,id',
            'customer_email'   => 'required|email',
            'start_date'       => 'required|date',
            'end_date'         => 'required|date|after_or_equal:start_date',
            'purchase_price'   => 'required|numeric',
            'delivery_attachment' => 'nullable|mimes:jpg,jpeg,png,webp|max:51200', // 5MB

        ];
    }
}
