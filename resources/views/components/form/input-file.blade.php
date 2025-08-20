@props(['name', 'id' => null, 'label' => null, 'required' => false, 'placeholder' => null, 'col' => 'col-sm-6 col-md-4 col-lg-3', 'accept' => '*', 'multiple' => false, 'url' => null, ])

@php

if (isset($name) && !is_string($name)) {
throw new InvalidArgumentException("The 'name' property must be a string.");
}

if (isset($accept) && !is_string($accept)) {
throw new InvalidArgumentException("The 'accept' property must be a string.");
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

if (isset($url) && !filter_var($url, FILTER_VALIDATE_URL)) {
throw new InvalidArgumentException("The 'url' property must be a valid URL.");
}

$updatedName = str_replace('[]','',$name);

$id = $id ?? $updatedName;
$label = $label ?? ___("label.{$updatedName}") ;
$placeholder = $placeholder ?? ___("placeholder.No :name selected", [':name' => $label]) ;

@endphp

<div class="form-group {{ $col }}">
    <label class="label-style-1" for="{{ $id }}">{{ $label }} @if ($required) <span class="text-danger">*</span> @endif </label>

    <div class="ot_fileUploader left-side">
        @if ($url) <img loading="lazy" src="{{ $url }}" /> @endif
        <input type="text" class="form-control input-style-1 placeholder" placeholder="{{ $placeholder }}" readonly>
        <button type="button">
            <label class="j-td-btn" for="{{ $id }}">{{ ___('label.Browse') }}</label>
            <input type="file" @if ($multiple) multiple @endif hidden name="{{ $name }}" id="{{ $id }}" accept="{{ $accept }}">
        </button>
    </div>

    @error($updatedName) <small class="text-danger mt-2">{{ $message }}</small> @enderror
    {{-- <small class="text-danger d-none mt-2" data-error-for="{{ $updatedName }}"></small> --}}
    
    @php
    // Replace brackets with dots: something[any] -> something.any
    $formattedName = preg_replace('/\[(.*?)\]/', '.$1', $updatedName);
    @endphp

    <small class="text-danger d-none mt-2" data-error-for="{{ $formattedName }}"></small>
</div>