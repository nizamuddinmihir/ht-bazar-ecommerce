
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

<section class="browse__category" data-settings='@json($dataSettings)'>
    <div class="{{ $settings->container ?? '' }}">

        <div class="row align-items-center justify-content-between">
            <div class="col-sm-6 col-8">
                <div class="section-header">
                    <div class="main-heading border-0">
                        <h2 class="border-0">{{ $widget->title }}</h2>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-4 text-end">
                <div class="swiper-nav-btn d-inline-flex gap-2 align-items-center">
                    <div class="swiper-button-prev position-static w-auto h-auto ct-prev flex-shrink-0"></div>
                    <div class="swiper-button-next position-static w-auto h-auto ct-next flex-shrink-0"></div>
                </div>
            </div>
        </div>

        <div class="swiper browse__category-swiper py-4 px-1">
            <div class="swiper-wrapper">
                @foreach ($categories as $category)
                <div class="swiper-slide">
                    <a href="{{ route('shop',['category' => $category->slug]) }}">
                        <div class="card h-100 rounded overflow-hidden border-0 ">
                            <div class="card-header">
                                <img loading="lazy"  src="{{ getImage($category->image,'image_one') }}" class=" img-fluid" alt="...">
                            </div>
                            <div class="card-body">
                                <h5 class="card-title text-center text-truncate">{{ $category->title }}</h5>
                            </div>
                        </div>
                    </a>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</section>
