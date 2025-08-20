@extends('frontend.master')

@section('title', ___("menus.All Products") . ' | ' . settings('name'))

@section('mainContent')

<section class="breadcrumb-section text-white d-flex align-items-center" style="background: url('{{ asset('frontend/assets/images/cybersec.webp') }}') no-repeat center center/cover; height: 300px;">
  <div class="container text-center">
    <h1 class="display-4 fw-bold">ALL PRODUCTS</h1>
    <p class="lead">Lorem ipsum dolor sit amet consectetur, adipisicing elit. Tempora, quasi obcaecati distinctio ex ipsam odio.</p>
  </div>
</section>

<!-- Product Card Start -->
<section class="trending-products py-5">
  <div class="container text-center product-page-container">

    <!-- Filter Bar -->
    <div class="filter-wrapper mb-4">
      <form method="GET" action="{{ url()->current() }}">
        <div class="filter-select-input d-flex flex-wrap align-items-center justify-content-between gap-3">

          <!-- Result Count -->
          <div class="result-count mb-2 mb-md-0 fw-semibold fs-6">
            <label for="sort_by" class="me-2 fw-medium">{{ ___('label.sort_by') }}:</label>
          </div>

          <!-- Sort Select -->
          <div class="filter-select-field position-relative" style="min-width: 220px;">
            <select name="sort_by" id="sort_by" class="form-select form-select-sm select_sort" onchange="this.form.submit()">
              <option value="manual" {{ request('sort_by') == 'manual' ? 'selected' : '' }}>Featured</option>
              {{-- <option value="best-selling" {{ request('sort_by') == 'best-selling' ? 'selected' : '' }}>Best selling</option> --}}
              <option value="title-ascending" {{ request('sort_by') == 'title-ascending' ? 'selected' : '' }}>Alphabetically, A-Z</option>
              <option value="title-descending" {{ request('sort_by') == 'title-descending' ? 'selected' : '' }}>Alphabetically, Z-A</option>
              <option value="price-ascending" {{ request('sort_by') == 'price-ascending' ? 'selected' : '' }}>Price, low to high</option>
              <option value="price-descending" {{ request('sort_by') == 'price-descending' ? 'selected' : '' }}>Price, high to low</option>
              <option value="created-ascending" {{ request('sort_by') == 'created-ascending' ? 'selected' : '' }}>Date, old to new</option>
              <option value="created-descending" {{ request('sort_by') == 'created-descending' ? 'selected' : '' }}>Date, new to old</option>
            </select>

            <!-- Dropdown Icon -->
            <span class="filter-select-field-icon position-absolute top-50 end-0 translate-middle-y me-3 pointer-events-none">
              <i class="fa-solid fa-angle-down"></i>
            </span>
          </div>

        </div>
      </form>
    </div>

    <!-- Product Grid -->
    <div class="row g-4">
      @forelse ($products as $product)
        <div class="col-md-3">
          <div class="product-card-wrapper bg-white rounded-4 shadow-sm overflow-hidden h-100">

            <!-- Product Image Section -->
            <div class="product-image-wrapper position-relative">
              @if(!empty($product->discount_price) && $product->selling_price > $product->discount_price)
                @php
                  $discountPercent = round((($product->selling_price - $product->discount_price) / $product->selling_price) * 100);
                @endphp
                <span class="badge bg-success position-absolute top-0 start-0 m-2">
                  {{ $discountPercent }}% Off
                </span>
              @endif

              <a href="{{ route('product.details', ['permalink' => $product->permalink]) }}">
                <img src="{{ asset('storage/' . $product->image) }}" class="img-fluid w-100" alt="{{ $product->name }}" />
            </a>


              <!-- Add to Cart -->
              <div class="add-to-cart-btn text-center">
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
      @empty
        <x-no-data-found :message="___('label.no_products_found')" />
      @endforelse
    </div>

  </div>
</section>




<!-- Pagination -->
<div class="container my-5 text-center">
  @if (count($products))
    <div class="d-flex justify-content-center">
      <x-paginate-show :items="$products" />
    </div>
  @endif
</div>

@endsection