@props([
    'label' => 'Label',
    'value' => '—',
    'icon' => 'fa-solid fa-circle-info',
    'color' => 'primary',
    'bgColor' => null,
    'description' => null
])

@php
    $borderClass = "border-left-{$color}";
    $iconColor = "text-{$color}";
@endphp

<div class="card shadow-sm {{ $borderClass }} mb-2" data-bg-color="{{ $bgColor }}">
    <div class="card-body d-flex justify-content-between align-items-center">
        <div>
            {{-- <div class="text-muted small">{{ $label }}</div> --}}
            <h6 class="text-muted small">{{ $label }}</h6>
            <h5 class="mb-0">{{ $value }}</h5>
            @if($description)
                <div class="small text-muted mt-1">{{ $description }}</div>
            @endif
        </div>
        <i class="{{ $icon }} fa-2x {{ $iconColor }}"></i>
    </div>
</div>
