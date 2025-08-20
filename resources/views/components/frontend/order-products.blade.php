@props(['orderProducts', 'guestView' => false])

<div class="row g-4">
    @forelse($orderProducts ?? [] as $orderProduct)
    <div class="col-md-6 col-lg-3">

        @php
        if($guestView){
        $deliveredProductUrl = URL::signedRoute('orders.guest.product.deliveries', ['id' => $orderProduct->product->id, 'email' => $orderProduct->order->customer->email]);
        }else{
        $deliveredProductUrl = route('customer.product.deliveries', @$orderProduct->product->id );
        }
        @endphp

        <a href="{{ $deliveredProductUrl }}" class="d-block c-pointer active-product">
            <div class="pr-details-container d-flex flex-column gap-3 rounded-3 overflow-hidden">
                <div class="product-thumb rounded-3 overflow-hidden">
                    <img loading="lazy" src="{{ getImage(@$orderProduct->product->image, 'image_one') }}" alt="product" class="rounded">
                </div>
                <div class="product-info">
                    <div class="delivery-info">
                        <span>{{@$orderProduct->product->name}}</span><br>
                    </div>
                </div>
            </div>
        </a>
    </div>

    @empty
    <x-no-data-found message="Once your order delivered you can see the delivery details in here" />
    @endforelse
</div>
