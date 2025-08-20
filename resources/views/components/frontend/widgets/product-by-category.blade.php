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

<section class="category-section" data-settings='@json($dataSettings)'>
    <div class="{{ $settings->container ?? '' }}">
        <div class="row justify-content-center gx-5">
            <div class=" col-lg-3 ">
                <div class="category-top mb-30 text-center text-lg-start">
                    <div class="section-header text-lg-start text-center mb-20" data-aos="fade-right">
                        <div class="sub-heading">
                            <span class="badge rounded-pill text-bg-secondary"> <i class=" badge-dot me-2"></i> {{ $widget->title }} </span>
                        </div>
                        <div class="main-heading border-0">
                            <h2 class="border-0">{{ $data->heading }}</h2>
                        </div>
                        <div class="sub-title">
                            <p class="mx-0">{{ $data->description }}</p>
                        </div>
                    </div>

                    <div class="category-tab py-3" data-aos="fade-up">
                        <ul class="d-inline-flex gap-1 gap-lg-3 justify-content-center justify-content-lg-start flex-wrap rounded-pill">
                            @foreach ($categories as $category)
                            <li> <a href="{{ route('products.findByCategory', ['categorySlug' => $category->slug ]) }}" class="btn-1 rounded-pill categories-category-swiper"> {{$category->title}} </a> </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>

            <div class="col-lg-9">
                <div class="category-slider" data-aos="fade-left" data-aos-delay="400">
                    <div class="swiper category-swiper border border-secondary rounded-4 border-opacity-50">
                        <div class="swiper-wrapper">
                            @foreach ($products as $product)
                            <x-frontend.product.card-four :product="$product" />
                            @endforeach
                        </div>
                    </div>
                    <div class="swiper-navigation">
                        <button type="button" class="swiper-button-next category-next"></button>
                        <button type="button" class="swiper-button-prev category-prev"></button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@push('scripts')
<script src="{{ asset('frontend/assets/js/find-by-category-swiper-init.js') }}"></script>
@endpush
