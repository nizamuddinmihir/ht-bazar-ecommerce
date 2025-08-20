<!-- Footer Section -->
<footer class="footer bg-black text-white pt-5">
  <div class="container">
    <div class="row gy-4 justify-content-between">

      <!-- Logo & Description -->
      <div class="col-lg-3 col-md-6">
        <img src="{{ logo(settings('light_logo')) }}" alt="HT Bazar" class="mb-3" style="max-width: 150px;">
        <h6 class="fw-bold">AN ONLINE SHOPPING MALL</h6>
        <p class="small">{{settings('footer_about')}}</p>
        <h6 class="mt-4">Get our app</h6>
        <img src="../images/google_play_badge.avif" alt="Google Play" class="mt-2" style="max-width: 150px;">
      </div>

      <!-- Categories -->
      <div class="col-lg-2 col-md-6">
        <h5 class="fw-bold mb-3">Categories</h5>
        <ul class="list-unstyled small">
          @foreach ($categories as $category)
            <li><a href="#" class="text-white text-decoration-none">{{$category->title}}</a></li>
          @endforeach
      </div>

      <!-- About Us -->
      <div class="col-lg-2 col-md-6">
        <h5 class="fw-bold mb-3">About Us</h5>
        <ul class="list-unstyled small">
          <li><a href="#" class="text-white text-decoration-none">About Us</a></li>
          <li><a href="#" class="text-white text-decoration-none">Contact Us</a></li>
          <li><a href="#" class="text-white text-decoration-none">Shipping policy</a></li>
          <li><a href="#" class="text-white text-decoration-none">Terms of Service</a></li>
          <li><a href="#" class="text-white text-decoration-none">Return/Refund policy</a></li>
        </ul>
      </div>

      <!-- Contact Us -->
      <div class="col-lg-4 col-md-6">
        <h5 class="fw-bold mb-3">Contact Us</h5>
        <p class="small mb-1"><i class="bi bi-telephone"></i> {{settings('phone')}}</p>
        <p class="small mb-1"><i class="bi bi-envelope"></i> {{settings('email')}}</p>
        <p class="small mb-1"><i class="bi bi-geo-alt"></i> {{settings('address')}}</p>

        <h6 class="mt-4">Follow us:</h6>
        <div class="d-flex gap-2 mt-2">
          @foreach ($socialIcon as $icon )
            <a href="{{ $icon->link }}" class="btn btn-outline-light btn-sm rounded-circle"><i class="{{ $icon->icon }}"></i></a>
          @endforeach
        </div>
      </div>
    </div>

    <!-- Payment Logos -->
    <div class="text-center mt-5">
      <div class="d-flex flex-wrap justify-content-center gap-2">
        <img src="{{ asset('frontend/assets/images/ssl.webp') }}" alt="Visa" height="40">
        <!-- Add more icons as needed -->
      </div>
    </div>
  </div>


   <!-- Footer Bottom -->
    <div class="text-center container-fluid bg-success text-white py-2 mt-4">
     {{ settings('copyright') }}
    </div>
</footer>