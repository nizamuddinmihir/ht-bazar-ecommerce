@props(['product', 'badge' => null, 'class' => 'col'])


@php
if (!is_bool($class) && !is_string($class)) {
    throw new InvalidArgumentException('Invalid argument type for $class. Expected string or boolean.');
}

@endphp

<div @class([$class => (bool) $class])>
    <div class="card collection-items rounded-4 overflow-hidden border-0">
        <div class="card-header border-0 p-2 pb-0">
            <div class="img-thumb rounded-4 overflow-hidden">
                <a href="{{route('product.details', $product->permalink)}}"> <img loading="lazy"  src="{{ getImage($product->image, 'image_two') }}" class="img-fluid" alt=""> </a>
                @if($badge)
                <span class="badge text-bg-dark rounded-pill">{{ $badge }}</span>
                @endif
                {{-- <button type="button"><i class="fa-regular fa-heart"></i></button> --}}
            </div>
        </div>

        <div class="card-body p-2 py-3">
            <h5 class="mb-2 fs-6 text-truncate" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="{{ $product->name }}"><a href="{{route('product.details', $product->permalink)}}">{{ $product->name }}</a></h5>
            {{-- <div class="review mb-3 d-flex gap-3 align-items-center">
            <div class="star">
                <i class="fa-solid fa-star"></i>
                <i class="fa-solid fa-star"></i>
                <i class="fa-solid fa-star"></i>
                <i class="fa-solid fa-star"></i>
                <i class="fa-solid fa-star"></i>
            </div>
            <div class="text">
                <p class="mb-0">5.0 <span> (1 Review)</span></p>
            </div>
        </div> --}}

            @if($product->variants->count() == 1)
            {{productPrice($product, 'min') . ' ' . settings('currency_symbol')}}
            @else
            {{productPrice($product, 'min') . ' ' . settings('currency_symbol')}} - {{productPrice($product, 'max') . ' ' . settings('currency_symbol')}}
            @endif

            {{-- new design  --}}
            {{-- <h3 class="mb-0 fw-bold fs-4 d-flex align-items-center gap-2">₹60.00 <span class="fs-6 d-inline-block fw-semibold"><del>₹120.00</del></span></h3> --}}
        </div>
    </div>
</div>
