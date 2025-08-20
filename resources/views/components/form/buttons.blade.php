@props([ 'submit' => ___('label.save'), 'cancel' => ___('label.cancel'), 'cancelUrl' => url()->previous(), 'icon' => 'fa-solid fa-floppy-disk', 'filter' => false, ])

@php

if (isset($submit) && !is_string($submit)) {
throw new InvalidArgumentException("The 'submit' property must be a string.");
}

if (isset($cancel) && (!is_string($cancel) && !is_bool($cancel))) {
    throw new InvalidArgumentException("The 'cancel' property must be a string or boolean.");
}

if (isset($filter) && !is_bool($filter)) {
throw new InvalidArgumentException("The 'filter' property must be a boolean.");
}

if (isset($icon) && !is_string($icon)) {
throw new InvalidArgumentException("The 'icon' property must be a string.");
}

if($filter){
    $icon   = "fa fa-filter";
    $submit = ___("label.filter");
    $cancel = ___("label.clear");
}
@endphp


<div class="drp-btns">
    <button type="submit" class="j-td-btn" data-loading-text="{{ ___('label.Processing') }}"><i class="{{ $icon }}"></i> <span>{{ $submit }}</span></button>
    @if ($cancel) <a href="{{ $cancelUrl }}" class="j-td-btn btn-red"> <i class="fa-solid fa-rectangle-xmark"></i><span>{{ $cancel }}</span> </a> @endif
</div>