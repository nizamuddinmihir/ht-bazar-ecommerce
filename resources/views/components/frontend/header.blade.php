
@if($notices->count())
  <div class="container-fluid top-section">
      <marquee direction="left" scrollamount="5">
          @foreach($notices as $item)
              {!! $item->notice  !!} &nbsp;&nbsp;&nbsp; | &nbsp;&nbsp;&nbsp;
          @endforeach
      </marquee>
  </div>
@endif



<!-- Navbar Start -->
<nav class="navbar navbar-expand-lg bg-white py-3 border-bottom">
  <div class="container">

    <!-- Mobile toggler -->
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar"
      aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <!-- Logo -->
    <a class="navbar-brand mx-auto mx-lg-0" href="{{ route('home') }}">
      <img src="{{ asset('frontend/assets/images/logo.png') }}" alt="Logo" class="logo" />
    </a>

    <!-- Desktop right icons -->
    <div class="d-lg-none d-flex gap-2">
      <a href="#" class="header-icon"><i class="fas fa-search"></i></a>
      <a href="#" class="header-icon" data-bs-toggle="offcanvas" data-bs-target="#viewCart" aria-controls="viewCart"><i class="fas fa-shopping-cart"></i></a>
    </div>

    <!-- Navbar menu -->
    <div class="collapse navbar-collapse" id="mainNavbar">
      <ul class="navbar-nav mx-auto">

        <li class="nav-item {{ Route::is('home') ? 'active' : '' }}"><a class="nav-link" href="{{ route('home') }}">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ route('about') }}">About</a></li>

        <li class="nav-item dropdown position-static">
          <a class="dropdown-toggle dropdown-link {{ Route::is('shop') ? 'active' : '' }}" href="{{ route('shop') }}" data-bs-toggle="dropdown" aria-expanded="false"><span class="nav-link dropdown-text">Products</span></a>
          <div class="dropdown-menu w-100 mt-0">
            <div class="container text-center">
              <div class="row py-4">
                @foreach ($categories as $category)
                  <div class="col-md-3 text-start">
                    <ul class="list-unstyled">
                      <li><strong>{{ $category->title }}</strong></li>
                      @foreach ($category->subCategories as $subCategory)
                        <li>
                          <a class="dropdown-item" href="{{ route('shop', $subCategory->slug) }}">
                            {{ $subCategory->title }}
                          </a>
                        </li>
                      @endforeach
                    </ul>
                  </div>
                @endforeach

              </div>
            </div>
          </div>
        </li>

        <li class="nav-item"><a class="nav-link" href="#">Blog</a></li>
        <li class="nav-item"><a class="nav-link" href="#">Contact</a></li>

      </ul>
    </div>

    <!-- Desktop right icons -->
    <div class="d-none d-lg-flex align-items-center gap-2">
  <a href="#" class="header-icon">
    <i class="fas fa-search"></i>
  </a>
  <a href="#" class="header-icon position-relative" data-bs-toggle="offcanvas" data-bs-target="#viewCart" aria-controls="viewCart">
    <i class="fas fa-shopping-cart"></i>
    <span id="cart-count" class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">{{$cartItems->count()}}</span>
  </a>
</div>


  </div>
</nav>
<!-- Nav end -->





<!-- Mobile Nav Categories -->
<div class="mobile-nav-categories" id="mobileNavCategories" aria-hidden="true">
  <div class="menu-overlay"></div>
  <div class="floating-mobile-menu" role="dialog" aria-modal="true" aria-label="Mobile Categories Menu">
    <button class="close-btn" aria-label="Close menu">&times;</button>
    <ul class="menu-menu-items">
      <li class="mobile-menu-item">
        <a href="/collections" class="mobile-menu-link active">
          ALL CATEGORIES
        </a>
      </li>
      @foreach ($categories as $category )
        <li class="mobile-menu-item">
        <div class="mobile-menu-item-top accordion-toggle" tabindex="0" role="button" aria-expanded="false">
          <span class="mobile-menu-title">{{ $category->title }}</span>
          <span class="icon plus" aria-hidden="true">+</span>
          <span class="icon minus" aria-hidden="true" style="display:none;">−</span>
        </div>
        @foreach ($category->subCategories as $subCategory )
          <ul class="sub-items" hidden>
          <li class="sub-item"><a class="dropdown-item" href="{{ route('shop', $subCategory->slug) }}">{{ $subCategory->title }}</a></li>
        </ul>
        @endforeach
      </li>
      @endforeach
    </ul>

    <div class="mobile-menu-bottom">
      <a href="{{ route('dashboard') }}" class="header-account my-account">My Account</a>
    </div>
  </div>
</div>

<div class="mobile-nav">
  <div class="page-width">
    <div class="mobile-nav-items">

      <div class="mobile-nav-item">
        <div class="mobile-nav-cateogry" id="categories">
          <span class="mobile-nav-icon">
            <i class="fa-solid fa-bars"></i>
          </span>
          <span class="mobile-nav-text">Categories</span>
        </div>
      </div>

      <div class="mobile-nav-item">
        <a href="#" class="mobile-nav-link">
          <span class="mobile-nav-icon">
            <i class="fa-solid fa-bag-shopping"></i>
          </span>
          <span class="mobile-nav-text">Wholesale</span>
        </a>
      </div>

      <div class="mobile-nav-item">
        <a href="{{ route('home') }}" class="mobile-nav-link">
          <span class="mobile-nav-icon">
            <i class="fa-solid fa-house"></i>
          </span>
          <span class="mobile-nav-text">Home</span>
        </a>
      </div>

      <div class="mobile-nav-item">
        <a href="#" class="mobile-nav-link">
          <span class="mobile-nav-icon">
            <i class="fa-solid fa-tags"></i>
          </span>
          <span class="mobile-nav-text">Offer</span>
        </a>
      </div>

      <div class="mobile-nav-item">
        <a href="#" class="mobile-nav-link">
          <span class="mobile-nav-icon">
            <i class="fa-solid fa-bullhorn"></i>
          </span>
          <span class="mobile-nav-text">Campaign</span>
        </a>
      </div>

    </div>
  </div>
</div>

