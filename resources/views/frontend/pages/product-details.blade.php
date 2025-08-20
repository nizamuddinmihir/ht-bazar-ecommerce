@extends('frontend.master')

@section('title', settings('name'))

@section('mainContent')

<!-- 🟢 Product Section -->
<section class="py-4">
  <div class="container">
    <div class="breadcrumb-pagination">
      <ul class="breadcrumb-links">
        <li>
          <div class="breadcrumb-box">
            <a href="{{ route('home') }}" class="breadcrumb-text">Home</a>
            <i class="fa-solid fa-angle-right"></i>
          </div>
        </li>
        <li>
          <div class="breadcrumb-box">
            <a href="{{ route('shop') }}" class="breadcrumb-text">All product</a>
            <i class="fa-solid fa-angle-right"></i>
          </div>
        </li>
        <li>
          <div class="breadcrumb-box active">
            <a href="#" class="breadcrumb-text">{{$product->name}}</a>
            <i class="fa-solid fa-angle-right"></i>
          </div>
        </li>
      </ul>
    </div>
    <div class="row g-4">

    <div class="col-md-6">
    <!-- Main Image -->
    <div class="border p-3 main-image-wrapper mb-2">
        <img src="{{ $product->image ? asset('storage/'.$product->image) : asset('frontend/images/default.png') }}"
             class="img-fluid w-100" id="mainImage">
    </div>

    <!-- Thumbnails -->
    <div class="d-flex gap-2 flex-wrap">
        @if($product->image)
            <img src="{{ asset('storage/'.$product->image) }}" class="img-thumbnail thumb-img"
                 onclick="document.getElementById('mainImage').src=this.src;">
        @endif

        @if(!empty($product->gallery))
            @foreach($product->gallery as $galleryImage)
                <img src="{{ asset('storage/'.$galleryImage) }}" class="img-thumbnail thumb-img"
                     onclick="document.getElementById('mainImage').src=this.src;">
            @endforeach
        @endif
    </div>
</div>


        <!-- 📄 Right: Product Info -->
        <div class="col-md-6">
            <h2 class="mb-1">{{ $product->name }}</h2>
            <p class="mb-2">Availability: <span class="text-success fw-bold">In Stock</span></p>

            <div class="product-price">
                <span class="latest-price">
                    {{ number_format($product->discount_price ?? $product->selling_price, 2) }}Tk
                </span>

                @if($product->discount_price)
                <span class="previous-price">
                    {{ number_format($product->selling_price, 2) }}Tk
                </span>
                <span class="badge price__badge-sale color-scheme-fa7f97f0-c385-4bfc-9cfd-461a7c3f12e1">
                    Save {{ number_format($product->selling_price - $product->discount_price, 2) }}Tk
                </span>
                @endif
            </div>

            <!-- Quantity -->
            <!-- 🛒 Add to Cart Form -->
        <form class="add-to-cart-form" action="{{ route('cart.store') }}" method="POST" data-product-id="{{ $product->id }}">
            @csrf
            <input type="hidden" name="product_id" value="{{ $product->id }}">

            <!-- Quantity Selector -->
            <div class="product-quantity my-3 d-flex align-items-center">
                <button type="button" class="quantity-decrease btn btn-outline-secondary px-3">
                    <i class="fa-solid fa-minus"></i>
                </button>

                <input type="number" name="quantity" value="1" class="quantity-total form-control mx-2 text-center" min="1" style="width: 80px;">

                <button type="button" class="quantity-increase btn btn-outline-secondary px-3">
                    <i class="fa-solid fa-plus"></i>
                </button>
            </div>

            <!-- Action Buttons -->
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-success flex-fill fw-semibold">
                    <i class="bi bi-bag me-1"></i>{{ ___('label.add_to_cart') }}
                </button>
                {{-- <button type="button" class="btn btn-outline-secondary flex-fill">Buy Now</button> --}}
            </div>
        </form>


            <!-- Accordion -->
            <div class="accordion my-5" id="productDetailsAccordion">
                <!-- 🔹 Product Description -->
                <div class="accordion-item border">
                    <h2 class="accordion-header" id="headingOne">
                        <button class="accordion-button collapsed d-flex align-items-center gap-2" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="false" aria-controls="collapseOne">
                            <i class="fas fa-file-alt text-success"></i>
                            <span>Product Description</span>
                        </button>
                    </h2>
                    <div id="collapseOne" class="accordion-collapse collapse" aria-labelledby="headingOne" data-bs-parent="#productDetailsAccordion">
                        <div class="accordion-body">
                            <p>{!! $product->name !!}</p>

                        </div>
                    </div>
                </div>

                <!-- 🔹 Why choose HT Bazar -->
                <div class="accordion-item border">
                    <h2 class="accordion-header" id="headingTwo">
                        <button class="accordion-button collapsed d-flex align-items-center gap-2" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                            <i class="fas fa-store text-primary"></i>
                            <span>Why choose HT Bazar</span>
                        </button>
                    </h2>
                    <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#productDetailsAccordion">
                        @if($whyChooseUs && $whyChooseUs->count())
                            <div class="accordion-body">
                                <ul class="list-unstyled">
                                    @foreach($whyChooseUs as $item)
                                        <li class="mb-2">
                                            {!! $item->description !!}
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                    </div>
                </div>


                <!-- 🔹 Return Policy -->
                <div class="accordion-item border">
                    <h2 class="accordion-header" id="headingThree">
                        <button class="accordion-button collapsed d-flex align-items-center gap-2" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                            <i class="fas fa-undo-alt text-warning"></i>
                            <span>Our return policy</span>
                        </button>
                    </h2>
                    <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#productDetailsAccordion">
                        @if($return_policy && $return_policy->count())
                            <div class="accordion-body">
                                <ul class="list-unstyled">
                                    @foreach($return_policy as $policy)
                                        <li class="mb-2">
                                            {!! $policy->description !!}
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- 🔹 Customer Reviews -->
                <div class="accordion-item border">
                    <h2 class="accordion-header" id="headingFour">
                        <button class="accordion-button collapsed d-flex align-items-center gap-2" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFour" aria-expanded="false" aria-controls="collapseFour">
                            <i class="fas fa-star text-success"></i>
                            <span>Customer Reviews</span>
                        </button>
                    </h2>
                    <div id="collapseFour" class="accordion-collapse collapse" aria-labelledby="headingFour" data-bs-parent="#productDetailsAccordion">
                        <div class="accordion-body">
                            🌸 3,00,000+ 😍 Happy Customers & ⭐⭐⭐⭐⭐ Reviews! 🚀
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
  </div>
</section>

<x-frontend.new-collection />

<div class="container-fluid py-5">
  <div class="container text-center mb-4">
    <h2 class="section-heading">Frequently Asked <em>Questions</em></h2>
  </div>

  <div class="row justify-content-center">
    <div class="col-md-7">
      <div class="faq-content-wrapper">
        <div class="faq-accordion">

          @foreach ($faqs as $faq)
          <div class="faq-accordion-item {{ $loop->first ? 'active' : '' }} mb-3">
            <div class="item-title-wrapper accordion-toggle-btn d-flex justify-content-between align-items-center">
              <h6 class="item-title mb-0">{{ $faq->question }}</h6>
              <span class="icon">
                <i class="fa-solid fa-plus plus-icon {{ $loop->first ? 'd-none' : '' }}"></i>
                <i class="fa-solid fa-minus minus-icon {{ $loop->first ? '' : 'd-none' }}"></i>
              </span>
            </div>
            <div class="faq-accordion-item-content mt-2">
              <p>{!! $faq->answer !!}</p>
            </div>
          </div>
          @endforeach

        </div>
      </div>
    </div>
  </div>
</div>


@push('scripts')
<script src="{{ asset('frontend/assets/js/product_details.js') }}"></script>
@endpush

@endsection