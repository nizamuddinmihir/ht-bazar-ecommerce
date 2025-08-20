@props(['product', 'badge' => null, 'class' => 'col'])


@php
if (!is_bool($class) && !is_string($class)) {
    throw new InvalidArgumentException('Invalid argument type for $class. Expected string or boolean.');
}

@endphp

<div @class([$class=> (bool) $class])>
    <div class="edu-tools-item rounded-4 overflow-hidden" data-aos="fade-up" data-aos-delay="50">
        <div class="edu-tools-thumb">
            <a href="{{route('product.details', $product->permalink)}}"><img loading="lazy"  class="" src="{{ getImage($product->image, 'image_two') }}" alt="image"></a>

            <a href="{{route('product.details', $product->permalink)}}" class="product-cart-icon rounded-3"><i class="fa-solid fa-cart-shopping"></i></a>

            {{-- @if($badge)
            <span class="badge text-bg-dark rounded-pill">{{ $badge }}</span>
            @endif --}}

            @if($product->my_product_stock_status != '')
            <div class="badge">{!! @$product->my_product_stock_status !!}</div>
            @endif
        </div>

        <a href="{{route('product.details', $product->permalink)}}" class="text-white">
            <div class="edu-tools-bottom bg-dark p-3">
                <h4 class="mb-2 text-truncate">{{ $product->name }}</h4>
                <span>
                    @include('frontend.include.product-box-price')
                </span>
            </div>
        </a>
    </div>
</div>
