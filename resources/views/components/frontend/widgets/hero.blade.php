@php
$data = (object) $widget->data;
$settings = (object) $widget->settings;

$dataSettings = [
'pt' => $settings->padding_top ?? 0,
'pb' => $settings->padding_bottom ?? 0,
'bg' => $settings->background ?? null,
'bg_color' => $settings->bg_color ?? null,
'bg_image' => getImage($settings->bg_image ?? null),
];
@endphp

<section class="hero-section" data-settings='@json($dataSettings)'>
    <div class="{{ $settings->container ?? '' }}">
        <div class="row pt-30 pb-30 g-4 align-items-stretch">

            <div class="col-lg-5 d-flex flex-column h-100">
                <div class="hero-slider-wrapper">
                    <div class="swiper hero-slider-container">
                        <div class="swiper-wrapper">
                            @foreach ($sliders as $slider)
                            <div class="swiper-slide hero-slider-item">
                                <div class="hero-slider-thumb">
                                    <a href="{{ $slider->link }}"> <img loading="lazy"  src="{{ getImage($slider->image,'image_two') }}" alt="Image"> </a>
                                </div>
                            </div>
                            @endforeach
                        </div>

                        <div class="swiper-button-next next-btn"></div>
                        <div class="swiper-button-prev previous-btn"></div>

                        <div class="swiper-pagination hero-pagination"></div>

                        <div class="autoplay-progress">
                            <svg viewBox="0 0 48 48">
                                <circle cx="24" cy="24" r="20"></circle>
                            </svg>
                            <span></span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-7 d-flex flex-column h-100 ">

                <div class="row g-4 mb-4">

                    @if($data->image_one)
                    <div class="col-lg-4 col-4">
                        <div class="hero-right-img">
                            <a href="{{ $data->image_one_link }}" target="_blank"> <img loading="lazy"  src="{{ getImage($data->image_one, 'image_two') }}" alt=""> </a>
                        </div>
                    </div>
                    @endif

                    @if($data->image_two)
                    <div class="col-lg-4 col-4">
                        <div class="hero-right-img">
                            <a href="{{ $data->image_two_link }}" target="_blank"> <img loading="lazy"  src="{{ getImage($data->image_two, 'image_two') }}" alt=""> </a>
                        </div>
                    </div>
                    @endif

                    @if($data->image_three)
                    <div class="col-lg-4 col-4">
                        <div class="hero-right-img">
                            <a href="{{ $data->image_three_link }}" target="_blank"> <img loading="lazy"  src="{{ getImage($data->image_three, 'image_two') }}" alt=""> </a>
                        </div>
                    </div>
                    @endif

                </div>

                @if($data->image_four)
                <div class="hero-right-top mb-0">
                    <a href="{{ $data->image_four_link }}" target="_blank"> <img loading="lazy"  src="{{ getImage($data->image_four, 'image_two') }}" alt=""> </a>
                </div>
                @endif
                
            </div>
        </div>
    </div>
</section>
