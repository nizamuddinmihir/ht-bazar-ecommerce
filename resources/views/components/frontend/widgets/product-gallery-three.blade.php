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

<section class="best-selling-product" data-settings='@json($dataSettings)'>
    <div class="{{ $settings->container ?? '' }}">
        <div class="row">
            <div class="col-lg-12">
                <div class="section-header text-center mb-50">
                    <div class="sub-heading">
                        <span class="badge rounded-pill text-bg-secondary"> <i class=" badge-dot me-2"></i> {{ $widget->title }} </span>
                    </div>
                    <div class="main-heading border-0">
                        <h2 class="border-0">{{ $data->heading }}</h2>
                    </div>

                    <div class="sub-title">
                        <p>{{ $data->description }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- slider -->
        <div class="row">
            <div class="col-lg-12">
                <div class="product-selling-slider" data-aos="fade-up">
                    <div class="swiper bestProduct">
                        <div class="swiper-wrapper">
                            @foreach ($products as $product)
                            <x-frontend.product.card-three  :product="$product"  :badge="@$data->product_badge" class="swiper-slide" />
                            @endforeach
                        </div>
                    </div>

                    @if ($products->count() >= 5)
                    <div class="slider-navigation">
                        <button type="button" class="swiper-button-next best-sell-prev"></button>
                        <button type="button" class="swiper-button-prev best-sell-next"></button>
                    </div>
                    @endif

                    {{-- <div class="swiper-pagination pr-sell-pagination"></div>  --}}
                </div>
            </div>
        </div>
</section>
