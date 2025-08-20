@props(['product', 'badge' => null, 'class' => 'col'])


@php
if (!is_bool($class) && !is_string($class)) {
    throw new InvalidArgumentException('Invalid argument type for $class. Expected string or boolean.');
}

@endphp

<div @class([$class=> (bool) $class])>
    <div class="product-selling-item text-center">
        <div class="product-selling-thumb">
            <a href="{{route('product.details', $product->permalink)}}"><img loading="lazy"  src="{{ getImage($product->image, 'image_one') }}" alt="image"></a>

            @if($product->my_product_stock_status != '')
            <div class="badge">{!! @$product->my_product_stock_status !!}</div>
            @endif

            <div class="pr-thumb-btn">
                <a href="{{route('product.details', $product->permalink)}}" class="btn btn-primary btn-one"><span>View</span></a>
            </div>
        </div>

        <div class="product-selling-content d-flex flex-column">
            <h4 class="text-truncate"><a href="{{route('product.details', $product->permalink)}}"> {{ $product->name }} </a></h4>

            <h5 class="price">
                <span>
                    @include('frontend.include.product-box-price')
                </span>
            </h5>
        </div>
    </div>
</div>
