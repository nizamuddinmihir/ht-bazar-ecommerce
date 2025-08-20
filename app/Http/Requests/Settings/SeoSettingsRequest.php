<?php

namespace App\Http\Requests\Settings;

use Illuminate\Foundation\Http\FormRequest;

class SeoSettingsRequest extends FormRequest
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
            'seo_title'                 => 'required|string',
            'seo_keywords'              => 'required|string',
            'seo_meta_diescription'     => 'required|string',
            'author_name'               => 'required|string',
            'google_analytics_id'       => 'required|string',
            'og_title'                  => 'required|string',
            'og_diescription'           => 'required|string',
            'og_image'                  => 'nullable|image|mimes:png,jpg,jpeg,svg,webp|max:5098',
        ];
    }
}
