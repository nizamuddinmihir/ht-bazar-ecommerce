<?php

namespace App\Http\Requests\Reviews;

use App\Enums\ReviewRating;
use Illuminate\Foundation\Http\FormRequest;

class ReviewsStoreRequest extends FormRequest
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
        // dd($this->all());
        return [
            'title'         => 'required|string|max:100|unique:reviews,title,' .  $this->id . ',id',
            'file_id'       => 'nullable|image|mimes:png,jpg,jpeg,webp|max:10124',
            'position'      => 'nullable|numeric|min:0',
            'rating'        => 'nullable',
            'in:' . implode(',', array_column(ReviewRating::cases(), 'value')),
            'remarks'       => 'nullable',
            'user'          => 'nullable',
            'date'          => 'nullable',
            'review'        => 'nullable',
            'status'        => 'required|boolean',

        ];
    }
}
