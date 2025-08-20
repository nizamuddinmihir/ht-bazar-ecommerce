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
                <div class="dashboard-right-container">
                    <div class="dashboard-right-table-top rounded-3">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h4>Products</h4>
                        </div>

                        <x-frontend.order-products :order-products="$order_products ?? []" />

                        @if (count(@$order_products ?? [] ))
                        <x-paginate-show :items="$order_products" />
                        @endif
                        
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
