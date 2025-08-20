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

<section class="trending__collection" data-settings='@json($dataSettings)'>
    <div class="{{ $settings->container ?? '' }}">
        <div class="row mb-4 align-items-center">
            <div class="col-sm-6 col-7 mb-sm-0">
                <div class="section-header mb-0">
                    <div class="main-heading mb-0 border-0">
                        <h2 class="border-0">{{ $widget->title }}</h2>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-5 text-end">
                @php
                $bntLink = $data->button_link;
                if(!$bntLink ) $bntLink = route('shop',['category_id' => $data->category]);
                if(!$data->button_link && !$data->category) $bntLink = route('shop',['category' => $products->first()?->category->slug]);
                @endphp
                <a href="{{ $bntLink }}" class="btn-1 rounded-pill">{{ $data->button_text }}</a>
            </div>
        </div>
        <div class="row row-cols-lg-5 row-cols-md-3 row-cols-2 g-lg-4 g-3">

            @foreach ($products as $product)
            <x-frontend.product.card-one :product="$product" :badge="@$data->product_badge" />
            @endforeach

        </div>
    </div>
</section>
