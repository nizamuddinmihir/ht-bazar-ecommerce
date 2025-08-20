@props(['name', 'value' => 1 ,'required' => false, 'label' => null, 'col' => 'col-sm-6 col-md-4 col-lg-3'])

@php
// Ensure all provided props are strings
if (isset($name) && !is_string($name)) {
throw new InvalidArgumentException("The 'name' property must be a string.");
}
if (isset($label) && !is_string($label)) {
throw new InvalidArgumentException("The 'label' property must be a string.");
}
if (isset($col) && !is_string($col)) {
throw new InvalidArgumentException("The 'col' property must be a string.");
}
@endphp

<div class="form-group {{ $col }}">
    <label class="label-style-1" for="{{ $name }}"> {{ $label ?? ___("label.{$name}") }} @if ($required) <span class="text-danger">*</span> @endif </label>
    <select name="{{ $name }}" id="{{ $name }}" class="form-control input-style-1 select2">
        <option value="1" @selected(old($name, $value)==1)>{{ ___('label.active') }}</option>
        <option value="0" @selected(old($name, $value)==0)>{{ ___('label.inactive') }}</option>
    </select>
    @error($name) <small class="text-danger mt-2">{{ $message }}</small> @enderror
    {{-- <small class="text-danger d-none mt-2" data-error-for="{{ $name }}"></small> --}}
    
    @php
    // Replace brackets with dots: something[any] -> something.any
    $formattedName = preg_replace('/\[(.*?)\]/', '.$1', $name);
    @endphp

    <small class="text-danger d-none mt-2" data-error-for="{{ $formattedName }}"></small>
</div>