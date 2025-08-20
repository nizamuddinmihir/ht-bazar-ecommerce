@php $total_price = 0; @endphp
@foreach($cartItems as $cart)
    @php $total_price += $cart->price * $cart->quantity; @endphp
    <div class="view-cart-item-container d-flex align-items-start justify-content-start gap-4 mb-3">
        <div class="cart-img">
            <img loading="lazy"  src="{{ getImage($cart->product?->image, 'original') }}" alt="" class="img-flud">
        </div>
        <div class="cart-quantity w-100">
            <h5 class="mb-2">{{@$cart->product->name}}</h5>

            <div
                class="quantity cart-update view-cart-quantity rounded-pill border border-2 border-secondary border-opacity-50 mb-2">
                <input type="button" value="-" class="minus" data-id="{{ $cart->id }}">
                <input type="text" value="{{ $cart->quantity }}" class="quantity-input" data-id="{{ $cart->id }}">
                <input type="button" value="+" class="plus" data-id="{{ $cart->id }}">
            </div>

            <div class="quantity-price">
                <span class="item me-1">
                    <span class="item-quantity" data-id="{{ $cart->id }}">{{ $cart->quantity }}</span>
                    <i class="fa-solid fa-xmark"></i>
                </span>
                <span class="item-price" data-id="{{ $cart->id }}">{{ $cart->price }} ৳</span>
            </div>

        </div>
        <div class="cart-icon align-self-end">
            {{-- <i class="fa-solid fa-xmark remove-item" data-id="{{ $cart->id }}"></i> --}}
            <button class="badge rounded-pill bg-danger fw-medium d-flex align-items-center remove-item" data-id="{{ $cart->id }}"><i class="fa-regular fa-trash-can me-1" ></i> Remove </button>
        </div>
    </div>
@endforeach