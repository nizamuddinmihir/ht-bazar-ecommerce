<!-- Product Card Start -->
<section class="trending-products py-5">
  <div class="container text-center">
    <h2 class="fw-bold fs-1 text-center mb-4">
      <span style="color: #006f43">Trending</span> Products
    </h2>

    <div class="row g-4">
        <!-- Product Card Start -->
        @foreach ($popularProducts as $product)
            <div class="col-6 col-sm-6 col-md-3">
                <div class="product-card-wrapper bg-white rounded-4 shadow-sm overflow-hidden h-100">
                    
                    <!-- Image + Badge + Add to Cart -->
                    <div class="product-image-wrapper position-relative">
                        <!-- Discount Badge -->
                        @if(!empty($product->discount_price) && $product->selling_price > $product->discount_price)
                            @php
                                $discountPercent = round((($product->selling_price - $product->discount_price) / $product->selling_price) * 100);
                            @endphp
                            <span class="badge bg-success position-absolute top-0 start-0 m-2">{{ $discountPercent }}% Off</span>
                        @endif

                        <!-- Product Image -->
                        <a href="{{ route('product.details', ['permalink' => $product->permalink]) }}">
                            <img src="{{ $product->image ? asset('storage/'.$product->image) : asset('frontend/images/default.png') }}" class="img-fluid w-100" alt="{{ $product->name }}" />
                        </a>

                        <!-- Add to Cart Button -->
                        <div class="add-to-cart-btn text-center mt-2">
                            <form class="add-to-cart-form" action="{{ route('cart.store') }}" method="POST" data-product-id="{{ $product->id }}">
                                @csrf
                                <input type="hidden" name="product_id" value="{{ $product->id }}">
                                <input type="hidden" name="quantity" value="1">
                                <button type="submit" class="btn btn-success w-100 fw-semibold">
                                    <i class="bi bi-bag me-2"></i>{{ ___('label.add_to_cart') }}
                                </button>
                            </form>
                        </div>
                    </div>

                    <!-- Product Info -->
                    <div class="product-info-wrapper p-3 text-start">
                        <a href="{{ route('product.details', ['permalink' => $product->permalink]) }}">
                            <h6 class="fw-semibold mb-1 text-truncate">{{ $product->name }}</h6>
                        </a>
                        <div class="price">
                            @if(!empty($product->discount_price))
                                <span class="fw-bold text-dark">{{ $product->discount_price . settings('currency_symbol') }}</span>
                                <del class="text-muted ms-2">{{ $product->selling_price . settings('currency_symbol') }}</del>
                            @else
                                <span class="fw-bold text-dark">{{ $product->selling_price . settings('currency_symbol') }}</span>
                            @endif
                        </div>
                    </div>

                </div>
            </div>
        @endforeach
    </div>


    <div class="animated-btn mt-5 view-all-btn"><a href="{{ route('shop') }}">View All</a></div>
  </div>
</section>

