<section class="category-grid py-5">
  <div class="container">
    <div class="row g-3 justify-content-center">

      <!-- Category Item -->
        @foreach ($categories as $category)
          <div class="col-6 col-sm-4 col-md-3 col-lg-2">
            <a href="{{ route('shop', $category->slug) }}" class="text-decoration-none text-dark">
              <div class="category-card text-center">
                <i class="{{ $category->icon }}"></i>
                <span>{{ $category->title }}</span>
              </div>
            </a>
          </div>
        @endforeach

    </div>
  </div>
</section>