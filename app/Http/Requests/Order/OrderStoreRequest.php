<?php

namespace App\Http\Requests\Order;

use App\Enums\PaymentMethod;
use Illuminate\Foundation\Http\FormRequest;

class OrderStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'email'                 => 'required_if:guest,' . true . '|email',
            'customer'              => 'required_unless:guest,' . true,

            'ordered_at'            => 'nullable|date',
            // 'ordered_at'            => 'nullable|date|date_format:Y-m-d H:i:s',

            'payment_method'        => 'required_unless:guest,' . true . '|in:' . implode(',', array_column(PaymentMethod::cases(), 'value')),

            'products'              => 'required|array',
            'products.*'            => 'required',

            'product_variants'      => 'required|array',
            'product_variants.*'    => 'required',

            'quantity'              => 'required|array',
            'quantity.*'            => 'required',

            'delivered'             => 'sometimes|boolean',

            'stocks'                => 'array',
            'stocks.*'              => 'required_if:delivered,' . true, // Allow stocks to be null

            'start_date'            => 'array',
            'start_date.*'          => 'nullable|required_with:stocks.*|date', // Make required in passedValidation

            'end_date'              => 'array',
            'end_date.*'            => 'nullable|required_with:stocks.*|date|after_or_equal:start_date.*', // Validate date sequence

            'discount'              => 'nullable|numeric'
        ];
    }

    public function attributes()
    {
        $attributes = [
            'stocks.*'              => 'stock',
            'start_date.*'          => 'start date',
            'end_date.*'            => 'end date',
            'products.*'            => 'product',
            'product_variants.*'    => 'variant',
            'quantity.*'            => 'quantity',
        ];

        return $attributes;
    }

    public function messages()
    {
        return [
            '*.required_if'         => ___("alert.The :attribute is required"),
            '*.required_unless'     => ___("alert.The :attribute is required"),
            '*.*.required_with'     => ___("alert.The :attribute is required"),
            'stocks.*.required_if'  => ___("alert.The :attribute is required when delivered."),
        ];
    }

    public function prepareForValidation()
    {
        request()->merge([
            'start_date'    => array_map(fn($date) => $date ?: null, request()->input('start_date', [])),
            'end_date'      => array_map(fn($date) => $date ?: null, request()->input('end_date', [])),
            'bkash_number'  => request('payment_method') == PaymentMethod::BKASH_OFFLINE->value ? request('bkash_number') : null,
            'rocket_number' => request('payment_method') == PaymentMethod::ROCKET_OFFLINE->value ? request('rocket_number') : null,
        ]);

        // $this->merge([
        //     'start_date' => array_map(fn($date) => $date ?: null, $this->input('start_date', [])),
        //     'end_date'   => array_map(fn($date) => $date ?: null, $this->input('end_date', [])),
        // ]);
    }

    // public function passedValidation()
    // {
    //     if ($this->payment_method === PaymentMethod::ROCKET_OFFLINE->value) {
    //         $this->merge(['bkash_number' => null]);
    //     }

    //     if ($this->payment_method === PaymentMethod::BKASH_OFFLINE->value) {
    //         $this->merge(['rocket_number' => null]);
    //     }
    // }
}
