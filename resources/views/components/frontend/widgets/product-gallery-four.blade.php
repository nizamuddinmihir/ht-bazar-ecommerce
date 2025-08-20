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

<section class="education-tools" data-settings='@json($dataSettings)'>
    <div class="{{ $settings->container ?? '' }}">
        <div class="row">
            <div class="col-lg-12">
                <div class="section-header text-center mb-50" data-aos="zoom-in">
                    <div class="sub-heading">
                        <span class="badge rounded-pill text-bg-secondary"> <i class="badge-dot me-2"></i> {{ $widget->title }} </span>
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

        <div class="row row-cols-xl-5 row-cols-md-4 row-cols-sm-2 row-cols-2 g-3 g-sm-4">
            @foreach ($products as $product)
            <x-frontend.product.card-two :product="$product" :badge="@$data->product_badge" />
            @endforeach
        </div>

        @if ($products->hasMorePages())
        <div class="text-center mt-5" data-aos="zoom-in" data-aos-delay="400">
            <a href="{{ route('shop', ['category_id' => $products->first()->category_id]) }}" class="btn btn-outline-dark shadow px-5 rounded-pill">See more</a>
        </div>
        @endif

    </div>
</section>
