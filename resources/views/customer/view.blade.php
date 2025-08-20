@extends('frontend.master')

@section('title', ___("menus.Dashboard") . ' | ' . settings('name'))

@section('mainContent')

<section class="user-dashboard mt-30 pb-80">
    <div class="container">

        {{-- Customer Sliding Notice --}}

        <x-frontend.top-bar.customer-panal-sliding-notice />

        {{-- End Customer Sliding Notice --}}

        <div class="row">
            <div class="col-12 d-lg-none mb-20">
                <button class="btn btn-primary dashboard-tools" type="button" data-bs-toggle="offcanvas" data-bs-target="#userdashboard" aria-controls="offcanvasExample">
                    <i class="ti-angle-double-right"></i>
                </button>
            </div>

            <div class="col-lg-3">

                @include('customer.sidebar')


            </div>

            <div class="col-lg-9">
                <div class="dashboard-right-container">
                    <div class="dashboard-right-table-top rounded-3">
                        <div class="">
                            <h4 class="title-site">{{ ___('menus.Order Details') }}</h4>
                        </div>

                        <div class="row mb-40 mt-40 justify-content-between g-4">

                            <div class="col-md-6 col-12">

                                <h4 class="mb-2 fs-5">{{ @$order->customer->name}}</h4>
                                <p class="mb-2">{{ @$order->customer->email}}</p>
                                <p class="mb-2">{{ @$order->customer->phone}}</p>
                                <p class="mb-2">{{ @$order->customer->address}}</p>
                            </div>

                            <input type="hidden" value="{{$order->order_code}}" name="order_code" id="order_code">

                            <div class="col-md-6 col-12 d-flex justify-content-lg-end">
                                <div class="row ">
                                    <div class="col-md-12">
                                        <table class="table table-borderless order-right align-middle">
                                            <tbody>
                                                <tr>
                                                    <td class="text-start">Delivery Status</td>
                                                    <td class="badge bg-info bg-opacity-50 my-3 py-2"> {{ ___("label.{$order->status}")  }}</td>
                                                </tr>

                                                <tr>
                                                    <td class="text-left">Order no</td>
                                                    <td class="text-left">#{{ $order->order_code }}</td>
                                                </tr>
                                                <tr>
                                                    <td class="text-left">Order date</td>
                                                    <td class="text-left">{{ dateFormat($order->date) }}</td>
                                                </tr>

                                                <tr @class(['d-none'=> !$order->payment_method])>
                                                    <td class="text-left">{{ ___('label.payment_method') }}</td>
                                                    <td class="text-left">{{ ___("label.{$order->payment_method}") }}</td>
                                                </tr>

                                                <tr @class(['d-none'=> !$order->bkash_number])>
                                                    <td class="text-left">bKash number</td>
                                                    <td class="text-left">{{ $order->bkash_number }}</td>
                                                </tr>
                                                <tr @class(['d-none'=> !$order->rocket_number])>
                                                    <td class="text-left">Rocket number</td>
                                                    <td class="text-left">{{ $order->rocket_number }}</td>
                                                </tr>

                                                <tr @class(['d-none'=> !$order->transaction_id])>
                                                    <td class="text-left">Transaction ID</td>
                                                    <td class="text-left">{{ $order->transaction_id }}</td>
                                                </tr>

                                                <tr @class(['d-none'=> !$order->order_notes])>
                                                    <td class="text-left">Additional Info</td>
                                                    <td class="text-left">{{ $order->order_notes }}</td>
                                                </tr>

                                                <tr @class(['d-none'=> !$order->note])>
                                                    <td class="text-left">Note</td>
                                                    <td class="text-left">{{ $order->note }}</td>
                                                </tr>

                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>


                        <div class="table-responsive order-info rounded-3">
                            <table class="table ">
                                <thead>
                                    <tr>
                                        <th>{{ ___('label.id') }}</th>
                                        <th>{{ ___('label.photo') }}</th>
                                        <th>{{ ___('label.product_name') }}</th>
                                        <th>{{ ___('label.variant') }}</th>
                                        <th>{{ ___('label.qty') }}</th>
                                        <th>{{ ___('label.Price') }}</th> 
                                        <th>{{ ___('label.Total') }}</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @forelse($order->orderProducts ?? [] as $orderProduct)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>
                                            <div class="view-product-thumb overflow-hidden rounded-3">
                                                <img loading="lazy" src="{{ getImage(@$orderProduct->product->image, 'image_one') }}" alt="product" class="rounded img-fluid" width="40" height="40">
                                            </div>
                                        </td>
                                        <td>{{ @$orderProduct->product->name }}</td>
                                        <td>{{ @$orderProduct->productVariant->variant_names  }}</small>
                                        <td>{{ $orderProduct->quantity }}</td>
                                        <td>{{ $orderProduct->price_before_discount}}</td> 
                                        <td>{{ priceFormat($orderProduct->price_before_discount * $orderProduct->quantity) }} </td>
                                    </tr>
                                    @empty
                                    <x-no-data-found :colspan="7" />
                                    @endforelse
                                </tbody>

                                <tfoot>
                                    <tr>
                                        <td colspan="6" class="text-end"><strong>Sub Total =</strong></td>
                                        <td><strong>{{priceFormat($order->total_price + $order->total_discount)}}</strong></td>
                                    </tr>
 
                                    <tr>
                                        <td colspan="6" class="text-end"><strong>Discount =</strong></td>
                                        <td><strong>{{priceFormat($order->total_discount)}}</strong></td>
                                    </tr> 
                                    
                                    <tr>
                                        <td colspan="6" class="text-end"><strong>Total =</strong></td>
                                        <td><strong>{{priceFormat($order->total_price)}}</strong></td>
                                    </tr>
                                </tfoot>

                            </table>
                        </div>


                        <div class="text-center mt-5">
                            <h3 >Thank you for Using our service!</h3>

                            <div class="d-flex justify-content-end mt-3">
                                <div >
                                    <p class="lead">
                                        <a  href="{{ route('return.refund.policy') }}">Refund Policy</a>
                                    </p>

                                    <p class="lead">
                                        <a  href="{{ route('terms.and.condition') }}">Terms and Conditions</a>
                                    </p>
                                </div>
                            </div>
                        </div>


                        <div class="print-btn mt-3">
                            @if (hasPermission('order_invoice_print'))
                            @if(Auth::user()->role_id == 2)

                            @if($order->status == \App\Enums\OrderStatus::Delivered->value)
                            <button class="btn" id="printInvoice"><i class="fa fa-print me-2"></i> {{ ___('menus.print') }}</button>
                            @endif

                            @endif
                            @endif
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>
</section>


@include("customer.view-print")


@endsection
