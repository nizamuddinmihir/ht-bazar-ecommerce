@props([
'name', // Required: Name of the input
'type' => 'text', // Default type is 'text'
'label' => null, // Optional: Label for the input
'placeholder' => null, // Optional: Placeholder text
'value' => null, // Optional: Default value
'col' => 'col-sm-6 col-md-4 col-lg-3', // Optional: Default column class
'required' => false,
'readonly' => false,
'step' => null, // if type is number
])

@php
// Ensure props are strings if provided
if (isset($type) && !is_string($type)) {
throw new InvalidArgumentException("The 'type' property must be a string.");
}
if (isset($name) && !is_string($name)) {
throw new InvalidArgumentException("The 'name' property must be a string.");
}
if (isset($label) && !is_string($label)) {
throw new InvalidArgumentException("The 'label' property must be a string.");
}
if (isset($placeholder) && !is_string($placeholder)) {
throw new InvalidArgumentException("The 'placeholder' property must be a string.");
}
if (isset($col) && !is_string($col)) {
throw new InvalidArgumentException("The 'col' property must be a string.");
}

$label = $label ?? ___("label.{$name}");
$placeholder = $placeholder ?? ___("placeholder.enter_{$label}");

@endphp

<div class="form-group {{ $col }}">
    <label class="label-style-1" for="{{ $name }}"> {{ $label }} @if ($required) <span class="text-danger">*</span> @endif </label>
    <input type="{{ $type }}" @if ($step && $type=='number' ) step="{{$step}}" @endif name="{{ $name }}" id="{{ $name }}" class="form-control input-style-1 {{ $readonly ? 'bg-light' : '' }}" value="{{ old($name, $value) }}" placeholder="{{ $placeholder  }}" @readonly($readonly)>
    @error($name) <small class="text-danger mt-2">{{ $message }}</small> @enderror
    
    @php
    // Replace brackets with dots: something[any] -> something.any
    $formattedName = preg_replace('/\[(.*?)\]/', '.$1', $name);
    @endphp

    <small class="text-danger d-none mt-2" data-error-for="{{ $formattedName }}"></small>
</div>
