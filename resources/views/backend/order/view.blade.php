@extends('backend.partials.master')

@section('title', ___('menus.orders') )


@section('maincontent')

<div class="container-fluid  dashboard-content">

    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="#" class="breadcrumb-link">{{ ___('label.dashboard') }}</a></li>
            <li class="breadcrumb-item"><a href="{{ route('order.index') }}" class="breadcrumb-link">{{ ___('menus.orders') }}</a></li>
            <li class="breadcrumb-item"><a href="" class="breadcrumb-link active">{{ ___('label.order details') }}</a></li>
        </ol>
    </nav>

    <div class="card" id="">

        <div class="card-header mb-3">
            <h4 class="title-site">{{ ___('menus.Order Details') }}</h4>
        </div>

        <hr>

        <div class="card-body">
            <div class="row mb-5" id="contentasdfsf">
                <div class="mt-4 col-xl-3 col-lg-3 col-md-3 col-sm-12 ">
                    <span class="font-weight-bold">{{ @$order->customer->name}}</span><br>
                    <span>{{ @$order->customer->email}}</span><br>
                    <span>{{ @$order->customer->phone}}</span><br>
                    <span>{{ @$order->customer->address}}</span>
                </div>
                <div class="mt-4 col-xl-9 col-lg-9 col-md-12 col-sm-12 d-flex justify-content-lg-end  justify-content-xs-start  text-right">
                    <div class="row align-items-center">
                        <div class="col-md-12">
                            <table class="table  table-borderless">
                                <tbody>
                                    <tr>
                                        <td class="text-left">{{ ___('label.Delivery Status') }}</td>
                                        <td class="text-left">
                                            <form id="order-status-update" action="{{ route('order.change.status', $order->id) }}" method="POST">
                                                @csrf
                                                <input type="hidden" value="{{$order->order_code}}" name="order_code" id="order_code">

                                                <select class="form-control input-style-1 order-status" name="status">
                                                    @foreach (App\Enums\OrderStatus::cases() as $case)
                                                    <option id="{{ $case->value }}" name="status" value="{{ $case->value }}" {{$order->status == $case->value ? 'selected':''}}> {{ $case->name }} </option>
                                                    @endforeach
                                                </select>

                                                <div style="display: none;">
                                                    <textarea name="note" class="form-control text-white" id="status-note"></textarea>
                                                </div>
                                            </form>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="text-left">Order #</td>
                                        <td class="text-left">{{ $order->order_code }}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-left">Order date</td>
                                        <td class="text-left">{{ dateFormat($order->date) }}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-left">{{ ___('label.payment_method') }}</td>
                                        <td class="text-left">{{ $order->payment_method }}</td>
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
                                        <td class="text-left">Note</td>
                                        <td class="text-left">{{ $order->order_notes }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table">
                    <thead class="bg">
                        <tr class="whitespace-nowrap">
                            <th>{{ ___('label.id') }}</th>
                            <th>{{ ___('label.photo') }}</th>
                            <th>{{ ___('label.product_name') }}</th>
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
                                    <img loading="lazy" src="{{ asset('storage/' . @$orderProduct->product->image) }}" alt="product" class="rounded" width="40" height="40">
                                </td>
                                <td>{{ @$orderProduct->product->name }}</td>
                                <td>{{ $orderProduct->quantity }}</td>
                                <td>{{ $orderProduct->price_before_discount }}</td>
                                <td>{{ priceFormat($orderProduct->price_before_discount * $orderProduct->quantity) }}</td>
                            </tr>
                        @empty
                            <x-no-data-found :colspan="7" />
                        @endforelse
                    </tbody>

                    <tfoot>
                        <tr>
                            <td class="text-right" colspan="5"><strong>Subtotal</strong></td>
                            <td class="right"> {{priceFormat($order->total_price + $order->total_discount)}} </td>
                        </tr>
                        <tr>
                            <td class="text-right" colspan="5"><strong>Discount</strong></td>
                            <td class="right"><strong>{{priceFormat($order->total_discount)}}</strong> </td>
                        </tr>
                        <tr>
                            <td class="text-right" colspan="5"><strong>Total</strong></td>
                            <td class="right"><strong>{{priceFormat($order->total_price)}}</strong> </td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <div class="text-center mt-5">
                <h3 class="text-white">Thank you for Using our service!</h3>

                <div class="d-flex justify-content-lg-end">
                    <div class="col-xl-9 col-lg-9 col-md-12 col-sm-12 d-flex justify-content-lg-end  justify-content-xs-start mt-4 text-right ">
                        <div class=" row align-items-center">
                            <div class="">
                                <p class="lead"> <a class="" href="{{ route('return.refund.policy') }}">Refund Policy</a> </p>
                            </div>
                            <div class=" ">
                                <p class="lead pl-3"> <a class="" href="{{ route('terms.and.condition') }}">Terms and Conditions</a> </p>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <button class="j-td-btn" id="invoice"><i class="fa fa-print"></i> {{ ___('menus.print') }}</button>

        </div>
    </div>
</div>

@include("backend.order.view-print")

<!--**********************************
    Content body end
***********************************-->



{{-- modal  --}}

<!-- Confirmation Modal -->
<div id="order-status-update-modal" class="modal order-status-update-modal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Confirm Status Change</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"> <span aria-hidden="true">&times;</span> </button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to change the order status?</p>
                <div id="note-container" style="display: none;">
                    <textarea class="form-control" id="status-note-modal" placeholder="Enter a note (optional)"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" id="cancel-button" data-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" id="confirm-button">Confirm</button>
            </div>
        </div>
    </div>
</div>


@endsection
