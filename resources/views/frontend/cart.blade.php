@extends('frontend.master')

@section('title', ___('Shopping Cart') . ' | ' . settings('name'))

@section('maincontent')

<main id="maincontent"></main>

<!-- shop grid banner Start -->

<section class="shop-grid-banner">
    <div class="shop-grid-banner-container d-flex align-items-center">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">

                    <div class="shop-grid-banner-item py-4">
                        <h2 class="d-flex align-items-center gap-3 justify-content-start mb-4"><i class="fa-solid fa-arrow-left-long "></i> <span>Shopping Cart</span></h2>

                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb justify-content-start">
                                <li class="breadcrumb-item"><a href="{{route('home')}}">Home</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Shopping Cart</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- shop grid banner Ends -->



<!-- Cart section Start -->

<section class="cart section-padding">
    <div class="container mb-4">
        <div class="step-container mx-auto mb-4">
            <div class="indicator-bar">
                <div class="step">
                    <div class="bullet">
                        <span>1</span>
                    </div>
                    <p>Cart</p>
                    {{-- <div class="check fas fa-check"></div> --}}
                </div>
                <div class="step">
                    <div class="bullet">
                        <span>2</span>
                    </div>
                    <p>Checkout</p>
                    {{-- <div class="check fas fa-check"></div> --}}
                </div>
            </div>
        </div>
        

        <div class="row">
            <div class="col-lg-8">
                <div class="cart-container table-responsive mb-4 pb-4 rounded-3">
                    <table class="table table-responsive">
                        <thead>
                            <tr>
                                <th class="id"></th>
                                <th class="pr-thumb">Image</th>
                                <th class="pr-name">Product</th>
                                <th class="pr-price">Price</th>
                                <th class="pr-quantity">Quantity</th>
                                <th class="pr-total ">Sub Total</th>
                            </tr>
                        </thead>
                        <tbody>

                            @php $total_price = 0; @endphp
                            @foreach($carts as $cart)
                            @php $total_price += $cart->price * $cart->quantity; @endphp

                            <tr class="view-cart-item-container">
                                <td><i class="fa-solid fa-xmark remove-item" data-id="{{ $cart->id }}"></i></td>
                                <td><img loading="lazy" class="img-fluid rounded-2" src="{{ getImage(@$cart->product->image, 'original') }}" alt=""></td>
                                <td><a href="#">{{ @$cart->product->name }}</a></td>
                                <td><span>{{$cart->price}} ৳</span></td>
                                <td>
                                    <div
                                        class="quantity cart-update rounded-pill border border-2 border-secondary border-opacity-50">
                                        <input type="button" value="-" class="minus" data-id="{{ $cart->id }}">
                                        <input type="text" value="{{ $cart->quantity }}" class="quantity-input" data-id="{{ $cart->id }}">
                                        <input type="button" value="+" class="plus" data-id="{{ $cart->id }}">
                                    </div>
                                </td>

                                <td class=""><span class="sub-total item-total-price" data-id="{{ $cart->id }}">{{$cart->price * $cart->quantity}} ৳</span></td>
                            </tr>

                            @endforeach

                        </tbody>
                    </table>

                </div>
                <div class="continue-shipping">
                    <a href="{{route("shop")}}" class="btn "><span class="fa-solid fa-arrow-left-long fw-bold"></span> Continue To
                        Shopping</a>

                </div>
            </div>

            <div class="col-lg-4">
                <div class="card checkout-card rounded-3">
                    <div class="card-body">
                        <h5 class="card-title mb-4">Cart Totals</h5>

                        <div class="card-checkout-container">

                            <div
                                class="ceckout-item d-flex justify-content-between border border-2 border-secondary border-top-0 border-end-0 border-start-0 border-opacity-25 mb-4 pb-3">
                                <span>Subtotal</span>

                                <span class="total-price">{{priceFormat($total_price)}} ৳</span>
                            </div>

                            <div class="ceckout-item d-flex justify-content-between mb-4 pb-3">
                                <h5>Total</h5>

                                <h4 class="total-price">{{priceFormat($total_price)}} ৳</h4>
                            </div>

                            <a href="{{route("checkout")}}" id="nextBtn" class="btn btn-primary text-center w-100 rounded-pill mb-4">Proceed To
                                Checkout</a>


                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</section>



<!-- Cart section Ends -->



</main>




@endsection

@push('styles')
    <link rel="stylesheet" href="{{asset('frontend')}}/assets/css/custom.css">
@endpush

@push('scripts')
<script src="{{asset('frontend/assets/js/wizard.js')}}"></script>
@endpush