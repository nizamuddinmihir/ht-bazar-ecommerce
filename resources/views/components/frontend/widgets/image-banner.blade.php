@props(['widget'])

@php
$data       = (object) $widget->data;
$settings   = (object) $widget->settings;

$dataSettings = [
    'pt'        => $settings->padding_top ?? 0,
    'pb'        => $settings->padding_bottom ?? 0,
    'bg'        => $settings->background ?? null, 
    'bg_color'  => $settings->bg_color ?? null, 
    'bg_image'  => getImage($settings->bg_image ?? null), 
];
@endphp

<section data-settings='@json($dataSettings)'>
    <div class="{{ $settings->container ?? '' }}">
        <a href="{{ $data->link }}">
            <img loading="lazy"  src="{{ getImage($data->image) }}" class="img-fluid w-100" alt="">
        </a>
    </div>
</section>
