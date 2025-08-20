@extends('frontend.master')

@section('title', ___("menus.Dashboard") . ' | ' . settings('name'))

@section('maincontent')

<section class="user-dashboard mt-20 pb-80">
    <div class="container">

        <x-frontend.top-bar.customer-panal-sliding-notice />

        <div class="row">
            <div class="col-12 d-lg-none mb-20">
                <button class="btn btn-primary dashboard-tools" type="button" data-bs-toggle="offcanvas" data-bs-target="#userdashboard" aria-controls="offcanvasExample"> <i class="ti-angle-double-right"></i> </button>
            </div>

            <div class="col-lg-3">
                @include('customer.sidebar')
            </div>

            <div class="col-lg-9">
                <x-frontend.delivered-products :delivered-products="$products ?? []" />

                {{-- <x-frontend.show-product-blogs :product-id="$product_id" /> --}}
            </div>
        </div>
    </div>
</section>

@endsection
