<?php

namespace App\Http\Requests\PlaceOrder;

use Illuminate\Foundation\Http\FormRequest;

class PlaceOrderRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Validation rules for the checkout form
     */
    public function rules(): array
    {
        return [
            'name'                  => 'required|string|max:50',
            'email'                 => 'required|email|max:100',
            'whatsapp_number'       => 'required|string|max:20',
            'address'               => 'required|string|max:255',
            'city'                  => 'required|string|max:50',
            'postal_code'           => 'required|string|max:20',
            'order_notes'           => 'nullable|string|max:500',

            // Payment method: only static options
            'payment_method'        => 'required|in:stripe,bkash-offline,rocket-offline',

            // Conditional fields based on selected payment method
            'bkash_number'          => 'sometimes|required_if:payment_method,bkash-offline|string|max:20',
            'bkash_transaction_id'  => 'sometimes|required_if:payment_method,bkash-offline|string|max:50',

            'rocket_number'         => 'sometimes|required_if:payment_method,rocket-offline|string|max:20',
            'rocket_transaction_id' => 'sometimes|required_if:payment_method,rocket-offline|string|max:50',

        ];
    }

    /**
     * Attribute names for better error messages
     */
    public function attributes(): array
    {
        return [
            'bkash_number'           => 'bKash number',
            'bkash_transaction_id'   => 'bKash transaction id',
            'rocket_number'          => 'Rocket/Nagad number',
            'rocket_transaction_id'  => 'Rocket/Nagad transaction id',
        ];
    }

    /**
     * Custom validation messages
     */
    public function messages(): array
    {
        return [
            '*.required_if' => 'The :attribute field is required for the selected payment method.',
        ];
    }
}
