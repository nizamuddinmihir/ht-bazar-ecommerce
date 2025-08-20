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

<section class="service-section" data-settings='@json($dataSettings)'>
    <div class="{{ $settings->container ?? '' }}">
        <div class="row row-cols-xl-4 row-cols-md-2 row-cols-sm-2 row-cols-1">
            <div class="col mb-4">
                <div class="service-box d-flex flex-column justify-content-center align-items-center gap-4 text-center" data-aos="fade-up" data-aos-delay="200">

                    @if($data->block_one_icon)
                    <div class="service-icon">
                        <img loading="lazy"  class="img-fluid" src="{{ getImage($data->block_one_icon) }}" alt="">
                    </div>
                    @endif

                    <div class="service-content">
                        <h4 class="mb-2"> {{ $data->block_one_heading }} </h4>
                        <p> {{ $data->block_one_description }} </p>
                    </div>
                </div>
            </div>

            <div class="col mb-4">
                <div class="service-box d-flex flex-column justify-content-center align-items-center gap-4 text-center" data-aos="fade-up" data-aos-delay="400">

                    @if($data->block_two_icon)
                    <div class="service-icon">
                        <img loading="lazy"  class="img-fluid" src="{{ getImage($data->block_two_icon) }}" alt="">
                    </div>
                    @endif

                    <div class="service-content">
                        <h4 class="mb-2"> {{ $data->block_two_heading }} </h4>
                        <p> {{ $data->block_two_description }} </p>
                    </div>
                </div>
            </div>

            <div class="col mb-4">
                <div class="service-box d-flex flex-column justify-content-center align-items-center gap-4 text-center" data-aos="fade-up" data-aos-delay="600">

                    @if($data->block_three_icon)
                    <div class="service-icon">
                        <img loading="lazy"  class="img-fluid" src="{{ getImage($data->block_three_icon) }}" alt="">
                    </div>
                    @endif

                    <div class="service-content">
                        <h4 class="mb-2"> {{ $data->block_three_heading }} </h4>
                        <p> {{ $data->block_three_description }} </p>
                    </div>
                </div>
            </div>

            <div class="col mb-4">
                <div class="service-box d-flex flex-column justify-content-center  gap-4 text-center" data-aos="fade-up" data-aos-delay="800">

                    @if($data->block_four_icon)
                    <div class="service-icon">
                        <img loading="lazy"  class="img-fluid" src="{{ getImage($data->block_four_icon) }}" alt="">
                    </div>
                    @endif

                    <div class="service-content">
                        <h4 class="mb-2"> {{ $data->block_four_heading }} </h4>
                        <p> {{ $data->block_four_description }} </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
