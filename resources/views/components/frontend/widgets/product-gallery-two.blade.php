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

<section class="combo-packages" data-settings='@json($dataSettings)'>
    <div class="{{ $settings->container ?? '' }}">
        <div class="row align-items-center">

            <div class="col-lg-3 d-none d-lg-block">
                <div class="package-banner rounded-3 overflow-hidden text-center">
                    <div class="img-thumb">
                        <a href="{{ $data->banner_link }}"> <img loading="lazy"  src="{{ getImage($data->banner_image) }}" alt=""> </a>
                    </div>
                    <div class="banner-content">
                        <span class="d-inline-block mb-2 text-light">{{ $data->banner_slogan }}</span>
                        <h4 class="mb-2 fs-4 fw-bold text-white">{{ $data->banner_heading }}</h4>
                        <a href="{{ $data->banner_link }}" class="btn-two rounded">{{ $data->banner_button }}</a>
                    </div>
                </div>
            </div>

            <div class="col-lg-9">
                <div class="row mb-4">
                    <div class="col-lg-12">
                        <div class="section-header d-flex align-items-center justify-content-between">
                            <div class="main-heading mb-0 border-0">
                                <h2 class="border-0 mb-0">{{ $widget->title }}</h2>
                            </div>
                            <div>
                                @php
                                $bntLink = $data->button_link;
                                if(!$bntLink) $bntLink = route('shop',['category_id' => $data->category]);
                                if(!$data->button_link && !$data->category) $bntLink = route('shop',['category' => $products->first()?->category->slug]);
                                @endphp
                                <a href="{{ $bntLink }}" class="btn-1 rounded-pill">{{ $data->button_text }} <i class="fa-solid fa-chevron-right ms-1"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row row-cols-lg-4 row-cols-md-3 row-cols-2 g-lg-4 g-3">

                    @foreach ($products as $product)
                    <x-frontend.product.card-one :product="$product" :badge="@$data->product_badge" />
                    @endforeach

                </div>
            </div>
        </div>
    </div>
</section>
