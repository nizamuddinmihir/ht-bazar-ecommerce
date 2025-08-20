<?php

namespace App\Http\Requests;

use App\Enums\WidgetType;
use Illuminate\Foundation\Http\FormRequest;

class WidgetRequest extends FormRequest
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
        $rules = [
            'type'      => 'required|in:' . implode(',', array_column(WidgetType::cases(), 'value')),
            'title'     => 'required|string|max:100',
            'position'  => 'required|numeric|min:0',
            'status'    => 'required|boolean',
            'fields'    => 'sometimes|array',
            'settings'  => 'required|array',
        ];

        $widgetType     = WidgetType::from(request('type'));
        $fields         = $widgetType->fields();
        $settingsFields = $widgetType->settingsFields();

        return array_merge($rules, $this->applyDynamicRules($fields, 'fields'), $this->applyDynamicRules($settingsFields, 'settings'));
    }

    protected function prepareForValidation()
    {
        $widgetType     = WidgetType::from(request('type'));

        $allowedFields  = array_column($widgetType->fields(), 'name');

        $cleanFields    = collect(request('fields', []))->only($allowedFields)->toArray();

        request()->merge(['fields' => $cleanFields]);
    }

    // protected function passedValidation() {}

    public function attributes()
    { 
        $attr = [];
        
        $widgetType     = WidgetType::from(request('type'));
        $fields         = $widgetType->fields();
        $settingsFields = $widgetType->settingsFields();

        return array_merge($attr, $this->dynamicFieldAttributes($fields, 'fields'), $this->dynamicFieldAttributes($settingsFields, 'settings'));
    }

    /**
     * Generate dynamic attribute names for fields.
     *
     * @return array
     */
    protected function dynamicFieldAttributes(array $fields, string $for): array
    {
        $attributes = [];

        foreach ($fields as $field) {
            $name = $field['name'] ?? null;

            if (!$name) continue; 

            $attributes["$for.$name"] = ___("label.$name");
        }

        return $attributes;
    }

    /**
     * Generate dynamic rules for fields.
     *
     * @return array
     */
    protected function applyDynamicRules(array $fields, string $for): array
    {
        $rules  = [];

        foreach ($fields as $field) {

            $type       = $field['type'] ?? null;
            $name       = $field['name'] ?? null;
            $isMultiple = $field['multiple'] ?? false;

            if (!$name) continue;

            $name       = "$for.$name";

            $rules[$name] = ($field['optional'] ?? false) ? 'nullable' : 'required';

            if ($type == 'email')       $rules[$name] .= '|email';

            elseif ($type == 'number')  $rules[$name] .= '|numeric';

            elseif ($type == 'date')    $rules[$name] .= '|date';

            elseif ($type == 'url')     $rules[$name] .= '|url';

            elseif ($type == 'tel')     $rules[$name] .= '|regex:/^\+?[0-9 ()-]{9,16}$/';

            elseif ($type == 'file' && !request()->isMethod('put')) $rules[$name]  .= '|file|mimes:jpg,jpeg,png,webp|max:5120';
            elseif ($type == 'file' && request()->isMethod('put'))  $rules[$name]  = 'nullable|file|mimes:jpg,jpeg,png,webp|max:5120';

            elseif ($type == 'select' && $isMultiple == 'multiple') $rules[$name] .= '|array';

            else $rules[$name] .= '|string';
        }

        return $rules;
    }
}
