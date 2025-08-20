@props(['name', 'data', 'label' => null, 'placeholder' => null, 'col' => 'col-sm-6 col-md-4 col-lg-3', 'required' => false, 'selected' => null, 'multiple' => false, 'disable' => false,])

@php
// Ensure props are of the correct type
if (isset($name) && !is_string($name)) {
throw new InvalidArgumentException("The 'name' property must be a string.");
}

if (isset($label) && !is_string($label)) {
throw new InvalidArgumentException("The 'label' property must be a string.");
}

if (!is_array($data) && !is_null($data)) {
throw new InvalidArgumentException("The 'data' property must be an array of options (key-value pairs).");
}

if (isset($placeholder) && !is_string($placeholder)) {
throw new InvalidArgumentException("The 'placeholder' property must be a string.");
}

if ($multiple && isset($selected) && !is_array($selected)) {
throw new InvalidArgumentException("The 'selected' property must be an array when multiple.");
}

$updatedName = str_replace('[]','',$name);

$id = $id ?? $updatedName;
$label = $label ?? ___("label.{$updatedName}");
$placeholder = $placeholder ?? ___("placeholder.Select {$label}");

@endphp

<div class="form-group {{ $col }}">
    <label class="label-style-1" for="{{ $id }}"> {{ $label }} @if ($required) <span class="text-danger">*</span> @endif </label>

    <select id="{{ $id }}" name="{{ $name }}" class="form-control input-style-1 select2" data-placeholder="{{  $placeholder }}" @if ($multiple) multiple @endif @disabled($disable)>
        <option></option>
        @foreach ($data ?? [] as $key => $value)
        <option value="{{ $key }}" @selected( $multiple ? in_array($key, old($updatedName, $selected ?? [])) : old($updatedName, request($updatedName, $selected))==$key )> {{ $value }} </option>
        @endforeach
    </select>

    @error($updatedName) <small class="text-danger mt-2">{{ $message }}</small> @enderror
    {{-- <small class="text-danger d-none mt-2" data-error-for="{{ $updatedName }}"></small> --}}
    
    @php
    // Replace brackets with dots: something[any] -> something.any
    $formattedName = preg_replace('/\[(.*?)\]/', '.$1', $updatedName);
    @endphp

    <small class="text-danger d-none mt-2" data-error-for="{{ $formattedName }}"></small>
</div>
