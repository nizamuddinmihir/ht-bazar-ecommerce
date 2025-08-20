@extends('frontend.master')

@section('title', ___("menus.Dashboard") . ' | ' . settings('name'))

@section('mainContent')

<section class="user-dashboard mt-20 pb-80">
    <div class="container">


        <div class="row">
            {{-- <div class="col-12 d-lg-none d-flex justify-content-between gap-3 align-items-center mb-20">
                <button class="btn-1 rounded" type="button" data-bs-toggle="offcanvas" data-bs-target="#userdashboard" aria-controls="offcanvasExample">
                    <i class="ti-angle-double-right"></i>
                </button>

                <a href="{{ route('customer.products.active') }}" class="btn-1 view-delivery rounded"><i class="fa-regular fa-eye me-1"></i> Deliveries</a>
            </div> --}}

            {{-- <div class="col-lg-3">

                @include('customer.sidebar')

            </div> --}}

            <div class="col-lg-12 my-5">
                <div class="dashboard-right-container">
                    <div class="dashboard-right-top mb-4 rounded-3 d-flex justify-content-between align-items-center flex-wrap flex-md-nowrap">
                        <div class="d-flex align-items-center gap-4 mb-4 mb-lg-0 flex-wrap flex-sm-nowrap">
                            <img loading="lazy" class="img-fluid rounded-3" src="{{ getImage(auth()->user()->image) }}" alt="" width="150">
                            <div>
                                <h4>{{Auth::user()->name}}</h4>
                                <span>{{Auth::user()->email}}</span>
                                <span>{{Auth::user()->phone}}</span>
                            </div>
                        </div>
                        {{-- <div>
                            <a href="{{ route('customer.products.active') }}" class="btn">  <i class="ti-shopping-cart-full"></i> View Deliveries</a> 
                        </div> --}}
                    </div>

                    <div class="overview mb-4">
                        <h4 class="mb-2 fs-3 fw-semibold">Overview</h4>
                        <p class="mb-0 text-dark-emphasis">Welcome Back, {{ auth()->user()->name }} !</p>
                    </div>

                    <div class="row row-cols-lg-3 row-cols-md-3 row-cols-sm-2 row-cols-1 g-4 mb-20">

                        @php $data = [ 'title' => ___('label.total_order'), 'value' => $statistics['total_order'], 'icon_image_url' => asset('backend/icons/icon/box-primary.png'), 'wave_image_url' => asset('backend/images/shape/wave-primary.png'), ]; @endphp
                        <x-customer.dashboard.count-widget :data="$data" />

                        @php $data = [ 'title' => ___('label.total_delivery'), 'value' => $statistics['total_delivery'], 'icon_image_url' => asset('backend/icons/icon/cart-green.png'), 'wave_image_url' => asset('backend/images/shape/wave-green.png'), ]; @endphp
                        <x-customer.dashboard.count-widget :data="$data" />

                        @php $data = [ 'title' => ___('label.total_order_pending'), 'value' => $statistics['total_order_pending'], 'icon_image_url' => asset('backend/icons/icon/cart-red.png'), 'wave_image_url' => asset('backend/images/shape/wave-red.png'), ]; @endphp
                        <x-customer.dashboard.count-widget :data="$data" />

                        @php $data = [ 'title' => ___('label.total_order_processing'), 'value' => $statistics['total_order_processing'], 'icon_image_url' => asset('backend/icons/icon/info.png'), 'wave_image_url' => asset('backend/images/shape/wave-primary-2.png'), ]; @endphp
                        <x-customer.dashboard.count-widget :data="$data" />

                        @php $data = [ 'title' => ___('label.total_order_refunded'), 'value' => $statistics['total_order_refunded'], 'icon_image_url' => asset('backend/icons/icon/short.png'), 'wave_image_url' => asset('backend/images/shape/wave-ylw.png'), ]; @endphp
                        <x-customer.dashboard.count-widget :data="$data" />

                        @php $data = [ 'title' => ___('label.total_order_cancelled'), 'value' => $statistics['total_order_cancelled'], 'icon_image_url' => asset('backend/icons/icon/canceled.png'), 'wave_image_url' => asset('backend/images/shape/wave-ylw.png'), ]; @endphp
                        <x-customer.dashboard.count-widget :data="$data" />

                    </div>


                    <div class="col-lg-12">
                        <div class="dashboard-right-container">
                            <div class="dashboard-right-table-top rounded-3">
                                <div class="d-flex justify-content-between align-items-center mb-4">
                                    <h4>Orders</h4>
                                </div>

                                <div class="table-responsive">
                                    <table class="table ">
                                        <thead>
                                            <tr>
                                                <th>{{ ___('label.id') }}</th>
                                                <th>{{ ___('label.Product_name') }}</th>
                                                <th>{{ ___('label.order_no') }}</th>
                                                <th>{{ ___('label.date') }}</th>
                                                <th>{{ ___('label.status ') }}</th>
                                                <th>{{ ___('label.item') }}</th>
                                                <th>{{ ___('label.total-price') }}</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($orders as $order)

                                            <tr id="row_{{ $order->id }}">
                                                <td> {{ $loop->iteration }} </td>
                                                <td> 
                                                    @foreach($order->orderProducts ?? [] as $orderProduct)
                                                        {{ @$orderProduct->product->name}} <br>
                                                    @endforeach
                                                </td>
                                                <td> {{ $order->order_code }}</td>
                                                <td> {{ $order->date }}</td>
                                                <td class="badge bg-info bg-opacity-50 my-3 py-2"> {{ ___("label.{$order->status}")  }}</td>
                                                <td> {{ $order->order_products_sum_quantity }}</td>
                                                <td> {{ priceFormat($order->total_price) }}</td>
                                            </tr>

                                            @empty

                                            <x-no-data-found :colspan="10" message="No order available" />

                                            @endforelse

                                        </tbody>
                                    </table>
                                </div>


                            </div>

                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</section>


@endsection
