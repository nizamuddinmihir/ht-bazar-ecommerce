@extends('backend.partials.master')
@section('title') {{ ___('menus.dashboard') }} @endsection

@section('maincontent')

<!-- row -->
<div class="container-fluid">
    <div class="j-container">
        <div class="j-data-recv mb-20 grid-1">
            <div class="j-chart-box">
               <x-dashboard.latest-orders />
            </div>
        </div>


        <section>
            <x-dashboard.overview-metrics />
        </section>

        
        <section id="order-metrics-section" data-url="{{ route('dashboard.order-metrics') }}">
            <x-dashboard.order-metrics />
        </section>


        <div class="j-data-chart">

            {{--
            <div class="j-chart-parent mb-20">
                <div class="j-chart-box">
                    <x-dashboard.morris-bar-chart :statistics="$statistics['order_and_delivery_by_day']" :title="___('label.order_and_delivery_by_day')" />
                </div>
            </div> 
            --}}

            <div class="j-chart-parent-2 grid-2 mb-20">
                <x-dashboard.morris-doughnut :statistics="$customer_order_delivery" :title="___('label.customer_order_delivery')" />

                <x-dashboard.morris-doughnut :statistics="$order_product_delivery_last_month" :title="___('label.order_product_delivery_last_month')" />
            </div>

            <!-- Section Product and Customer -->

            <div class="j-chart-box">
                <x-dashboard.latest-customers />

            </div>

            <!-- End this Seciton -->
        </div>
    </div>
</div>

@endsection



@push('scripts')

<!-- Chart Morris plugin files -->
<script src="{{asset('backend/vendor/raphael/raphael.min.js')}}"></script>
<script src="{{asset('backend/vendor/morris/morris.min.js')}}"></script>


{{-- init morris --}}
<script type="text/javascript" src="{{ asset('backend/js/custom/dashboard.js') }}"></script>
<script type="text/javascript" src="{{ asset('backend/js/custom/dashboard_morris_donut.js') }}"></script>

@endpush
