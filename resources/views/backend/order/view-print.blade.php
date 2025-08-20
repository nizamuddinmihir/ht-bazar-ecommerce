<div class="container-fluid  dashboard-content d-none">

    <div class="card" id="invoice-content">


        <div class="card-body">

            <div class="row mb-2" id="contentasdfsf">
                <div class="col-xl-4 col-lg-3 col-md-3 col-sm-12 ">
                    <a href="#" class="brand-logo mb-3 d-inline-block"> <img loading="lazy" src="{{ logo(settings('light_logo'), 'original') }}" alt="Logo" class="w-100" /> </a>
                    <span class="font-weight-bold">{{ settings('name')}}</span><br>
                    <span class="mb-1">{{ settings('email')}}</span><br>
                    <span class="mb-1">{{ settings('phone')}}</span><br>
                    <span class="mb-1">{{ settings('address')}}</span>
                </div>
                <div class="col-xl-8 col-lg-9 col-md-12 col-sm-12 d-flex justify-content-lg-end  justify-content-xs-start  text-right">
                    <div class="row align-items-center">
                        <div class="col-md-12">
                            <table class="table  table-borderless">
                                <tbody>
                                    <tr>
                                        <td class="text-right" colspan="2">
                                            <h2 class=" mb-4">{{ ___('menus.Invoice') }}</h2>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="text-left">{{ ___('label.Delivery Status') }}</td>
                                        <td class="text-left">{{ ___("label.$order->status") }}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-left">Order</td>
                                        <td class="text-left">#{{ $order->order_code }}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-left">Order date</td>
                                        <td class="text-left">{{ dateFormat($order->date) }}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-left">{{ ___('label.payment_method') }}</td>
                                        <td class="text-left">{{ $order->payment_method }}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-left">Transaction ID</td>
                                        <td class="text-left">{{ $order->transaction_id }}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-left">Additional Info</td>
                                        <td class="text-left">{{ $order->order_notes }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row mb-3" id="contentasdfsf">
                <div class="mt-2 col-md-6 ">
                    <span class="font-weight-bold">{{ @$order->customer->name}}</span><br>
                    <span>{{ @$order->customer->email}}</span><br>
                    <span>{{ @$order->customer->phone}}</span><br>
                    <span>{{ @$order->customer->address}}</span>
                </div>
            </div>
            <div class="table-responsive-sm">
                <table class="table table-responsive-sm">
                    <thead class="bg">
                        <tr>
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
                            <td> <img loading="lazy" src="{{ asset('storage/' . @$orderProduct->product->image) }}" alt="product" class="rounded" width="40" height="40"> </td>
                            <td>{{ @$orderProduct->product->name }}</td>
                            <td>{{ $orderProduct->quantity }}</td>
                            <td>{{ $orderProduct->price_before_discount }}</td>
                            <td> {{priceFormat( $orderProduct->price_before_discount * $orderProduct->quantity)}} </td>
                        </tr>
                        @empty
                        <x-no-data-found :colspan="5" />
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

                <div class="mt-5">
                    <p class="mb-1">{{ route('return.refund.policy') }} </p>
                    <p class="mb-1">{{ route('terms.and.condition') }} </p>
                </div>
            </div>

        </div>
    </div>
</div>
