@props(['product'])


<div @class(['swiper-slide category-item p-3 h-auto border-end border-secondary border-opacity-50'])>
    <div class="category-thumb">
        <a href="{{route('product.details', $product->permalink)}}"> <img loading="lazy"  class="" src="{{ getImage($product->image, 'image_two') }}" alt=""> </a>

        @if($product->my_product_stock_status != '')
        <div class="badge"> {!! @$product->my_product_stock_status !!} </div>
        @endif
    </div>

    <a href="{{route('product.details', $product->permalink)}}" class="text-white">
        <div class="category-bottom">
            <h4 class="text-truncate">{{ $product->name }}</h4>
            <span class="price">
                @include('frontend.include.product-box-price')
            </span>

            <button class="btn btn-primary text-center rounded-pill"><span>View</span></button>
        </div>
    </a>
</div>
