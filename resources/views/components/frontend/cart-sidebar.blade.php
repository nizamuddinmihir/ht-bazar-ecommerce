@php
  $totalPrice = 0;
  foreach ($cartItems as $cart) {
      $price = $cart->product->discount_price ?? $cart->product->selling_price;
      $totalPrice += $price * $cart->quantity;
  }
@endphp

<!-- Offcanvas Cart -->
<div>
  <div class="offcanvas offcanvas-end bg-white text-black" tabindex="-1" id="viewCart" aria-labelledby="offcanvasExampleLabel">
    <div class="offcanvas-header">
      <h5 class="offcanvas-title" id="offcanvasExampleLabel">{{___('label.your_cart')}}</h5>
      <button type="button" class="btn-close ms-auto" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>

    <div class="offcanvas-body">
     @forelse ($cartItems as $cart)
        <div class="d-flex align-items-center justify-content-start gap-4 mb-3 border-bottom pb-3">
          <div>
            <img loading="lazy" src="{{ asset('storage/'.$cart->product->image) }}" alt="Product" class="img-fluid rounded-2" style="width: 50px;">
          </div>
          <div class="flex-grow-1">
            <p class="mb-2" style="word-break: break-word;">{{$cart->product->name}}</p>

            <div class="d-flex align-items-center">
              <span class="me-2">
                <span class="item-quantity">{{$cart->quantity}}</span>
                <i class="fa-solid fa-xmark"></i>
              </span>
              <span class="item-price fw-semibold text-primary">{{$cart->product->discount_price ?? $cart->product->selling_price}}</span>
            </div>
          </div>
          <div>
            <form action="{{ route('cart.delete', $cart->id) }}" method="POST" class="d-inline">
            @csrf
            @method('DELETE')
           <form action="{{ route('cart.delete', $cart->id) }}" method="POST" class="d-inline">
            @csrf
            @method('DELETE')
            <button type="submit" class="icon-button">
              <i class="fa fa-trash text-danger"></i>
            </button>
          </form>
          </form>
          </div>
        </div>
      @empty
        <div class="text-center my-5">
          <h4>{{___('label.your_cart_is_empty')}}</h4>
          <a href="{{ route('shop') }}" class="animated-btn mt-3">{{___('label.shop_now')}}</a>
        </div>
      @endforelse

    </div>
    <div class="border-top px-4 pt-3 pb-3">
      <div class="d-flex justify-content-between mb-3">
        <span class="fw-semibold">{{ ___('label.sub_total') }}</span>
        <span class="text-primary fw-bold total-price">
          {{ number_format($totalPrice, 2) }} ৳
        </span>
      </div>
      <div class="d-flex gap-2 mb-5">
        <a href="{{ route('checkout') }}" class="btn btn-primary w-50 rounded-pill">Checkout</a>
      </div>
    </div>
  </div>
</div>




@push('scripts')
    <script src="{{ asset('backend/js/custom/delete_ajax.js') }}"></script>
@endpush

@push('styles')
<link rel="stylesheet" href="{{ asset('frontend/assets/css/style.css') }}">
@endpush