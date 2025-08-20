 @props(['widget'])

@php
$data       = (object) $widget->data;
$settings   = (object) $widget->settings;

$dataSettings = [
    'pt'        => $settings->padding_top ?? 0,
    'pb'        => $settings->padding_bottom ?? 0,
    'bg'        => $settings->background ?? null, 
    'bg_color'  => $settings->bg_color ?? null, 
];
@endphp



<section data-settings='@json($dataSettings)'>
    <div class="{{ $settings->container ?? '' }}">
        <div class="row">
            <div class="col-lg-12">
                <div class="section-header text-center" data-aos="zoom-in">

                    @if ( $widget->title)
                    <div class="sub-heading">
                        <span class="badge rounded-pill text-bg-secondary"> <i class="badge-dot me-2"></i>{{ $widget->title }}</span>
                    </div>
                    @endif

                    <div class="main-heading border-0">
                        <h2 class="border-0">{{ $data->heading }}</h2>
                    </div>

                    <div class="sub-title mb-30">
                        <p>{{ $data->description }}</p>
                    </div>

                    <x-frontend.reviews.review />

                </div>
            </div>
        </div>
    </div>
</section>


