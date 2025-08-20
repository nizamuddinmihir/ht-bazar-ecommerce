@extends('frontend.master')

@section('title', ___("menus.Orders") . ' | ' . settings('name'))

@section('mainContent')

<section class="user-dashboard mt-20 pb-80">
    <div class="container">

        {{-- Customer Sliding Notice --}}

        <x-frontend.top-bar.customer-panal-sliding-notice/>

        {{-- End Customer Sliding Notice --}}

        <div class="row py-5">
            <div class="col-12 d-lg-none mb-20">
                <button class="btn btn-primary dashboard-tools" type="button" data-bs-toggle="offcanvas" data-bs-target="#userdashboard" aria-controls="offcanvasExample"> <i class="ti-angle-double-right"></i> {{__('label.click')}}</button>
            </div>

            <div class="col-lg-3 bg-dark">
                @include('customer.sidebar') 
            </div>

            <div class="col-lg-9">
                <div class="dashboard-right-container">
                    <div class="dashboard-right-table-top rounded-3">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h4>Order summary</h4>
                            <a href="{{ route('customer.products.active') }}" class="btn">  <i class="ti-shopping-cart-full"></i> View Deliveries</a>
                        </div>

                        <div class="table-responsive rounded-3">
                            <table class="table ">
                                <thead>
                                    <tr>
                                        <th>{{ ___('label.id') }}</th>
                                        <th>{{ ___('label.product_name') }}</th>
                                        <th>{{ ___('label.order_no') }}</th>
                                        <th>{{ ___('label.Total item') }}</th>
                                        <th>{{ ___('label.Total price') }}</th>
                                        <th>{{ ___('label.Total discount') }}</th>
                                        <th>{{ ___('label.status') }}</th>
                                        <th>{{ ___('label.action') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
 
                                    @php
                                        $total_price = 0;
                                        $total_quantity = 0;
                                    @endphp

                                    @forelse($orders as $order)
                                    {{-- @dd($orders) --}}
                                        <tr id="row_{{ $order->id }}">
                                            <td>{{ $loop->iteration }}</td>
                                            <td>
                                                @foreach($order->orderProducts ?? [] as $orderProduct)
                                                {{ @$orderProduct->product->name}} <br>
                                                @endforeach
                                            </td>
                                            <td> {{ $order->order_code }}</td>
                                            <td> {{ $order->orderProducts->sum('quantity') }} </td>
                                            <td> {{ priceFormat($order->total_price) }} </td>
                                            <td> {{ priceFormat($order->total_discount) }} </td>

                                            <td class="badge bg-info bg-opacity-50 my-3 py-2"> {{ ___("label.{$order->status}")  }}</td>

                                            <td> <a href="{{ route('customer.orders.view', ['id' => $order->id] ) }}" class="btn btn-primary view-order"><i class="ti-eye"></i> view</a> </td>
                                        </tr>
                                        
                                        @empty

                                        <x-no-data-found :colspan="7" message="No order available" />

                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
