
<section class="new-category py-5 text-center">
  <div class="container">
    <h2 class="fw-bold fs-1">
      <span style="color: #000">New</span><span style="color: #006f43"> Category</span>
    </h2>
    <p class="text-muted mb-4">
      Discover fresh arrivals in our New Category, featuring top-quality picks and trending essentials. Shop now for the latest and best!
    </p>

    <!-- Swiper -->
    <div class="swiper newCategorySlider">
      <div class="swiper-wrapper mt-2">


        <!-- Slide 1 -->
          @foreach ($categories as $category)
            <div class="swiper-slide">
              <a href="{{ route('shop', $category->slug) }}" class="text-decoration-none text-dark">
                <div class="category-box text-center">
                  <div class="circle-box">
                    <img src="{{ getImage($category->image) }}" class="img-fluid" />
                  </div>
                  <p class="category-title mt-4">{{ $category->title }}</p>
                </div>
              </a>
            </div>
          @endforeach
      </div>
    </div>
  </div>
</section>