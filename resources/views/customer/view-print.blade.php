

<div class="container-fluid  dashboard-content d-none">

    <div class="card" id="invoice-content">

       
        <div class="card-body">

            <div class="row mb-2" id="contentasdfsf">
                <div class="col-xl-3 col-lg-3 col-md-3 col-sm-12 ">
                    <a href="" class="brand-logo mb-3 d-inline-block"> <img loading="lazy" src="{{ logo(settings('dark_logo'), 'original') }}" alt="Logo" class="w-100" /> </a>
                    
                    <span class="font-weight-bold">{{ settings('name')}}</span><br>
                    <span>{{ settings('email')}}</span><br>
                    <span>{{ settings('phone')}}</span><br>
                    <span>{{ settings('address')}}</span>
                </div>
                <div class="col-xl-9 col-lg-9 col-md-12 col-sm-12 d-flex justify-content-lg-end  justify-content-xs-start  text-right">
                    <div class="row align-items-center">
                        <div class="col-md-12">
                            <table class="table  table-borderless">
                                <tbody>
                                    <tr>
                                        <td class="text-right" colspan="2"><h2 class=" mb-4">{{ ___('menus.Invoice') }}</h2></td>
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

                        @php 
                            $total_price = 0; 
                        @endphp
                        
                        @forelse($order->orderProducts ?? [] as $orderProduct)
                           
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>
                                    <div class="view-product-thumb overflow-hidden rounded-3">
                                    <img loading="lazy" src="{{ getImage(@$orderProduct->product->image, 'original') }}" alt="product" class="rounded img-fluid" width="40" height="40">
                                    </div>
                                </td>
                                <td>{{ @$orderProduct->product->name }}</td>
                                <td>{{ $orderProduct->quantity }}</td>
                                <td>{{ $orderProduct->price }}</td>
                                <td>
                                    @php 
                                        $subTotalPrice = $orderProduct->price * $orderProduct->quantity;
                                        $total_price += $subTotalPrice; 
                                    @endphp

                                    {{ priceFormat($subTotalPrice) }}
                                </td>
                            </tr>
                            @empty

                            <x-no-data-found :colspan="6" />

                        @endforelse

                    </tbody>
                    <tfoot>
                        <tr>
                            <td class="text-right" colspan="5"><strong>Subtotal</strong></td>
                            <td class="right">
                                {{priceFormat($total_price)}}
                            </td>
                        </tr>
                        <tr>
                            <td class="text-right" colspan="5"><strong>Total</strong></td>
                            <td class="right"><strong>{{priceFormat($total_price)}}</strong><br>
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <div class="text-center mt-5 mb-5">
                <h3 class="text-body">Thank you for Using our service!!</h3>
                <div class="d-flex justify-content-end mt-5">
                    <div class="">
                        <p class="lead">
                            <a class="text-dark" href="{{ route('return.refund.policy') }}">Refund Policy</a>
                        </p>

                        <p class="lead">
                            <a class="text-dark" href="{{ route('terms.and.condition') }}">Terms and Conditions</a>
                        </p>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

