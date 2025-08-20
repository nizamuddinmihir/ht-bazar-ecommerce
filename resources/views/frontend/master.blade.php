<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="csrf-token" content="{{ csrf_token() }}">

  <title> @yield('title') </title>

  <link rel="shortcut icon" type="image/x-icon" sizes="16x16" href="{{ favicon(settings('favicon')) }}">

  <!-- ✅ Bootstrap CSS (single version) -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- ✅ Bootstrap Icons -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

  <!-- ✅ Swiper Slider CSS -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />

  <!-- ✅ Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600;700;800;900&display=swap" rel="stylesheet">

  <!-- ✅ Font Awesome -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6.5.0/css/all.min.css">

  <!-- ✅ Custom CSS -->
  <link rel="stylesheet" href="{{ asset('frontend/assets/css/style.css') }}" />
  <link rel="stylesheet" href="{{ asset('frontend/assets/css/responsive.css') }}" />
  <link rel="stylesheet" href="{{ asset('frontend/assets/css/product-details.css') }}" />
</head>

<body>


<x-frontend.cart-sidebar/>

  <x-frontend.header />
  
  @yield('mainContent')




  @stack('scripts')

  <!-- SweetAlert2 JS -->
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  <script>
    @if(session('success'))
      Swal.fire({
        icon: 'success',
        title: 'Success!',
        text: @json(session('success')),
        timer: 2500,
        showConfirmButton: false
      });
    @endif
    @if(session('error'))
      Swal.fire({
        icon: 'error',
        title: 'Error!',
        text: @json(session('error')),
        timer: 2500,
        showConfirmButton: false
      });
    @endif
  </script>

  <!-- ✅ Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <!-- ✅ Swiper Slider JS -->
  <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

  <!-- ✅ Custom JS -->
  <script src="{{ asset('frontend/assets/js/main.js') }}"></script>
  <script src="{{ asset('frontend/assets/js/_cart.js') }}"></script>

</body>
</html>
