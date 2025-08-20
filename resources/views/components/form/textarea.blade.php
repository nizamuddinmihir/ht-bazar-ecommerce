@props(['name', 'label' => null, 'placeholder' => null, 'value' => '', 'col' => 'col-sm-6 col-md-4 col-lg-3', 'required' => false, 'editor' => '', 'rows' => null,])

@php
// Ensure props are of the correct type
if (isset($name) && !is_string($name)) {
throw new InvalidArgumentException("The 'name' property must be a string.");
}
if (isset($label) && !is_string($label)) {
throw new InvalidArgumentException("The 'label' property must be a string.");
}
if (isset($placeholder) && !is_string($placeholder)) {
throw new InvalidArgumentException("The 'placeholder' property must be a string.");
}
if (isset($value) && !is_string($value)) {
throw new InvalidArgumentException("The 'value' property must be a string.");
}
if (isset($col) && !is_string($col)) {
throw new InvalidArgumentException("The 'col' property must be a string.");
}


$label = $label ?? ___("label.{$name}") ;
$placeholder = $placeholder ?? ___("placeholder.Write :name here", [':name' => $label]);

@endphp

<div class="form-group {{ $col }}">
    <label class="label-style-1" for="{{ $name }}"> {{ $label   }} @if ($required) <span class="text-danger">*</span> @endif </label>
    <textarea name="{{ $name }}" id="{{ $name }}" class="form-control input-style-1 {{ $editor }}" @if ($rows) rows="{{ $rows }}" @endif placeholder="{{ $placeholder }}">{{ old($name, $value) }}</textarea>
    @error($name) <small class="text-danger mt-2">{{ $message }}</small> @enderror
    {{-- <small class="text-danger d-none mt-2" data-error-for="{{ $name }}"></small> --}}

    @php
    // Replace brackets with dots: something[any] -> something.any
    $formattedName = preg_replace('/\[(.*?)\]/', '.$1', $name);
    @endphp

    <small class="text-danger d-none mt-2" data-error-for="{{ $formattedName }}"></small>
</div>