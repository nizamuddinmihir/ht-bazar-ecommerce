@extends('backend.partials.master')

@section('title', ___('menus.customer') )


@section('maincontent')
<div class="container-fluid  dashboard-content">

    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="#" class="breadcrumb-link">{{ ___('label.dashboard') }}</a></li>
            <li class="breadcrumb-item"><a href="{{ route('stock.reports') }}" class="breadcrumb-link">{{ ___('menus.customer') }}</a></li>
            <li class="breadcrumb-item">{{ ___('menus.view') }}</li>
        </ol>
    </nav>

    <div class="card">
        <h4>{{ $customer->name }}</h4>

        <ul>
            <li>Email: {{ $customer->email }} </li>
            <li>Phone: {{ $customer->phone }} </li>
            <li>Login IP: {{ $customer->last_login_ip }} </li>
            <li>Signup IP: {{ $customer->sign_up_ip }} </li>
             <li>Policy concent: {!! $customer->PolicyConsentBadge !!}</li>
        </ul>
    </div>

    <div class="j-data-recv mb-20 grid-3 mb-20">

        @php $data = [ 'title' => ___('label.Total Product Quantities'), 'value' => $totalQuantity, 'icon_image_url' => asset('backend/icons/icon/user-green.png'), 'wave_image_url' => asset('backend/images/shape/wave-green.png'), ]; @endphp
        <x-dashboard.count-widget :data="$data" />

        @php $data = [ 'title' => ___('label.Total Expenses'), 'value' => priceFormat($totalExpense), 'icon_image_url' => asset('backend/icons/icon/dollar-primary-2.png'), 'wave_image_url' => asset('backend/images/shape/wave-green.png'), ]; @endphp
        <x-dashboard.count-widget :data="$data" />

        @php $data = [ 'title' => ___('label.Total Orders'), 'value' => $totalOrders, 'icon_image_url' => asset('backend/icons/icon/cart-red.png'), 'wave_image_url' => asset('backend/images/shape/wave-ylw.png'), ]; @endphp
        <x-dashboard.count-widget :data="$data" />
    </div>

    <div class="card">

        <div class="card-header mb-3">
            <h4 class="title-site">{{ ___('menus.order_products & stock') }}</h4>

        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-responsive-sm">
                    <thead class="bg">
                        <tr>
                            <th>{{ ___('label.id') }}</th>
                            <th>{{ ___('label.product') }}</th>
                            <th>{{ ___('label.order_code') }}</th>
                            <th>{{ ___('label.quantity') }}</th>
                            <th>{{ ___('label.total_price') }}</th>
                            <th>{{ ___('label.stock_info') }}</th>

                            <th>{{ ___('label.start_date') }}</th>
                            <th>{{ ___('label.end_date') }}</th>
                            <th>{{ ___('label.Status') }}</th>

                        </tr>
                    </thead>

                    <tbody>
                        @forelse($orderProducts ?? [] as $orderProduct)
                        <tr id="row_{{ $orderProduct->id }}">
                            <td>{{ $loop->iteration }}</td>

                            <td> <img loading="lazy" src="{{ getImage(@$orderProduct->product->image, 'original') }}" alt="product" class="rounded" width="40" height="40"></td>
                            <td> {{ $orderProduct->order->order_code  }}</td>
                            <td> {{ $orderProduct->quantity  }}</td>
                            <td> {{ priceFormat($orderProduct->quantity * $orderProduct->price)  }}</td>


                            <td>

                                @if($orderProduct->productDelivery)

                                @if (@$orderProduct->productDelivery->productStock->created_date)
                                <strong>{{___('label.created_date')}}:</strong> <span>{{@$orderProduct->productDelivery->productStock->created_date}}</span><br>
                                @endif

                                @if (@$orderProduct->productDelivery->productStock->email)
                                <strong>{{___('label.email')}}:</strong> <span>{{@$orderProduct->productDelivery->productStock->email}}</span><br>
                                @endif
                                @if (@$orderProduct->productDelivery->productStock->password)
                                <strong>{{___('label.password')}}:</strong> <span>{{@$orderProduct->productDelivery->productStock->password}}</span><br>
                                @endif

                                @if (@$orderProduct->productDelivery->productStock->account_type)
                                <strong>{{___('label.account_type')}}:</strong> <span>{{@$orderProduct->productDelivery->productStock->account_type}}</span><br>
                                @endif
                                @if (@$orderProduct->productDelivery->productStock->key)
                                <strong>{{___('label.key')}}:</strong> <span>{{@$orderProduct->productDelivery->productStock->key}}</span><br>
                                @endif

                                @if (@$orderProduct->productDelivery->productStock->account_email_password)
                                <strong>{{___('label.account_email_password')}}:</strong> <span>{{@$orderProduct->productDelivery->productStock->account_email_password}}</span><br>
                                @endif


                                @if (@$orderProduct->productDelivery->productStock->family_head_email)
                                <strong>{{___('label.family_head_email')}}:</strong> <span>{{@$orderProduct->productDelivery->productStock->family_head_email}}</span><br>
                                @endif
                                @if (@$orderProduct->productDelivery->productStock->family_head_password)
                                <strong>{{___('label.family_head_password')}}:</strong> <span>{{@$orderProduct->productDelivery->productStock->family_head_password}}</span><br>
                                @endif

                                @endif

                            </td>



                            <td> {{ $orderProduct->productDelivery != ""? dateFormat($orderProduct->productDelivery->start_date):'' }} </td>
                            <td> {{ $orderProduct->productDelivery != ""? dateFormat($orderProduct->productDelivery->end_date):'' }} </td>
                            <td>
                                {!! $orderProduct->productDelivery != ""? $orderProduct->productDelivery->status_button:'' !!}

                            </td>


                        </tr>
                        @empty
                        <x-no-data-found :colspan="8" />
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if (count(@$orderProducts ?? [] ))
            <x-paginate-show :items="$orderProducts" />
            @endif

        </div>
    </div>


</div>

@endsection()


{{-- @push('scripts')
<script src="{{ asset('backend/js/custom/delete_ajax.js') }}"></script>
<script src="{{ asset('backend/js/custom/review_request_ajax.js') }}"></script>
<script src="{{ asset('backend/js/custom/_create_product_stock.js') }}"></script>
@endPush --}}
