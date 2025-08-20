@extends('backend.partials.master')

@section('title', ___('menus.orders') )


@section('maincontent')
<div class="container-fluid  dashboard-content">

    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="#" class="breadcrumb-link">{{ ___('label.dashboard') }}</a></li>
            <li class="breadcrumb-item"><a href="{{ route('order.index') }}" class="breadcrumb-link">{{ ___('menus.orders') }}</a></li>
            <li class="breadcrumb-item"><a href="" class="breadcrumb-link active">{{ ___('label.orders footprints') }}</a></li>
        </ol>
    </nav>


    <div class="card">

        <div class="card-header mb-3">
            <h4 class="title-site">{{ ___('menus.orders footprints') }}</h4>
    
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-responsive-sm">
                    
                    <thead class="bg">
                        <tr>
                            <th>{{ ___('label.id') }}</th>
                            <th>{{ ___('label.product_name') }}</th>
                            <th>{{ ___('label.customer_signup_time') }}</th>
                            <th>{{ ___('label.order_created_time') }}</th>
                            <th>{{ ___('label.customer_paid_on') }}</th>
                            <th>{{ ___('label.order_delivered_on') }}</th>
                            <th>{{ ___('label.customer_seen_the_delivery') }}</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($order_products as $order_product)
                            @if($order_product->productDeliveries->isEmpty())
                                <!-- If no product deliveries exist, show a single row for the product -->
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $order_product->product->name }}</td>
                                    <td>{{ dateTimeFormat($customer->created_at) }}</td>
                                    <td>{{ dateTimeFormat($order->created_at) }}</td>
                                    <td>{{ dateTimeFormat($order->created_at) }}</td>
                                    <td></td>
                                    <td></td>
                                </tr>
                            @else
                                <!-- If product deliveries exist, loop through and show data -->
                                @foreach($order_product->productDeliveries ?? [] as $productDelivery)
                                    <tr>
                                        <td>{{ $loop->parent->iteration }}</td>
                                        <td>{{ @$order_product->product->name }}</td>
                                        <td>{{ dateTimeFormat($customer->created_at) }}</td>
                                        <td>{{ dateTimeFormat($order->created_at) }}</td>
                                        <td>{{ dateTimeFormat($order->created_at) }}</td>
                                        <td>{{ dateTimeFormat($productDelivery->created_at) }}</td>
                                        <td>{{ $productDelivery->agreed_at ? dateTimeFormat($productDelivery->agreed_at) : '' }}</td>
                                    </tr>
                                @endforeach
                            @endif
                        @empty
                        <x-no-data-found :colspan="7" />
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</div>

@endsection()

