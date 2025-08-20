<section class="collection-section text-center">
  <div class="container">
    <h2 class="mb-3 fw-bold">
      <span>New</span> Collection
    </h2>
    <p class="mb-5">
      Explore our New Collection, featuring the latest trends and must-have essentials.
      Find fresh styles and exclusive picks—shop now!
    </p>

    <!-- Unique Swiper -->
    <div class="swiper newCollectionSwiper">
      <div class="swiper-wrapper my-2">
        
        @foreach ($newCollections as $product)
            <div class="swiper-slide">
               <a href="{{ route('product.details', $product->permalink) }}">
                 <div class="product-card shadow-sm">
                    <img src="{{ $product->image ? asset('storage/'.$product->image) : asset('frontend/images/default.png') }}" alt="Product" class="product-img">
                    <div class="product-heading">{{___('label.view_details')}}</div>
                </div>
               </a>
            </div>
        @endforeach
        


      </div>
    </div>
  </div>
</section>