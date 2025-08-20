@extends('frontend.master')

@section('title', ___('Checkout') . ' | ' . settings('name'))

@section('mainContent')

<!-- Bootstrap 5 Checkout Section -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row g-4">

            <!-- Left Column -->
            <div class="col-lg-8">

                <!-- Cart Products -->
                <div class="card mb-4 shadow-sm border-0">
                    <div class="card-header bg-white fw-bold">{{ ___('label.your_cart') }}</div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>{{ ___('label.product') }}</th>
                                        <th>{{ ___('label.qty') }}</th>
                                        <th>{{ ___('label.price') }}</th>
                                        <th>{{ ___('label.total') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($carts as $cart)
                                        @php
                                            $product = $cart->product;
                                            $unitPrice = !empty($product->discount_price) ? $product->discount_price : $product->selling_price;
                                            $totalPrice = $unitPrice * $cart->quantity;
                                        @endphp
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <img src="{{ asset('storage/'.$product->image) }}" class="rounded me-2" alt="{{ $product->name }}" width="50" height="50">
                                                    <span>{{ $product->name }}</span>
                                                </div>
                                            </td>
                                            <td>{{ $cart->quantity }}</td>
                                            <td>
                                                @if(!empty($product->discount_price))
                                                    <span class="fw-bold text-dark">{{ number_format($product->discount_price, 2) }} {{ settings('currency_symbol') }}</span>
                                                    <del class="text-muted ms-2">{{ number_format($product->selling_price, 2) }} {{ settings('currency_symbol') }}</del>
                                                @else
                                                    <span class="fw-bold text-dark">{{ number_format($product->selling_price, 2) }} {{ settings('currency_symbol') }}</span>
                                                @endif
                                            </td>
                                            <td>{{ number_format($totalPrice, 2) }} {{ settings('currency_symbol') }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Delivery Details Form -->
                <form action="{{ route('customer.order.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="total_price" value="{{ $totalPrice }}">
                    <div class="card shadow-sm border-0 mb-4">
                        <div class="card-header bg-white fw-bold">{{ ___('label.delivery_details') }}</div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">{{ ___('label.full_name') }}</label>
                                    <input type="text" name="name" class="form-control" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">{{ ___('label.email') }}</label>
                                    <input type="email" name="email" class="form-control" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">{{ ___('label.phone_number') }}</label>
                                    <input type="text" name="phone" class="form-control" required>
                                </div>
                                <div class="col-12">
                                    <label class="form-label">{{ ___('label.address') }}</label>
                                    <textarea name="address" class="form-control" rows="3" required></textarea>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">{{ ___('label.city') }}</label>
                                    <input type="text" name="city" class="form-control" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">{{ ___('label.postal_code') }}</label>
                                    <input type="text" name="postal_code" class="form-control" required>
                                </div>
                                <div class="col-12">
                                    <label class="form-label">{{ ___('label.order_notes') }}</label>
                                    <textarea name="order_notes" class="form-control" rows="2"></textarea>
                                </div>
                            </div>
                        </div>
                    </div>

                    </div> <!-- /.col-lg-8 -->

                    <!-- Right Column -->
                    <div class="col-lg-4">

                    <div class="card mb-4 shadow-sm border-0">
                        <div class="card-header bg-white fw-bold">{{ ___('label.order_summery') }}</div>
                        <div class="card-body">
                            <div class="d-flex justify-content-between mb-2">
                                <span>{{ ___('label.subtotal') }}</span>
                                <span>{{ number_format($subtotal, 2) }} {{ settings('currency_symbol') }}</span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span>{{ ___('label.discount') }}</span>
                                <span>-{{ number_format($total_discount, 2) }} {{ settings('currency_symbol') }}</span>
                            </div>
                            <div class="d-flex justify-content-between fw-bold border-top pt-2">
                                <span>{{ ___('label.total') }}</span>
                                <span>{{ number_format($total, 2) }} {{ settings('currency_symbol') }}</span>
                            </div>
                        </div>
                    </div>


                        <!-- Payment Method -->
                        <div class="card shadow-sm border-0">
                            <div class="card-header bg-white fw-bold">{{ ___('label.payment_method') }}</div>
                            <div class="card-body">

                                <!-- Payment Options (Static) -->
                                <div class="form-check mb-2">
                                    <input class="form-check-input payment-option" type="radio" name="payment_method" value="stripe" id="pm-stripe" required>
                                    <label class="form-check-label" for="pm-stripe">{{ ___('label.pay_with_stripe') }}</label>
                                </div>
                                <div class="form-check mb-2">
                                    <input class="form-check-input payment-option" type="radio" name="payment_method" value="bkash-offline" id="pm-bkash" required>
                                    <label class="form-check-label" for="pm-bkash">{{ ___('label.pay_with_bkash') }}</label>
                                </div>
                                <div class="form-check mb-3">
                                    <input class="form-check-input payment-option" type="radio" name="payment_method" value="rocket-offline" id="pm-rocket" required>
                                    <label class="form-check-label" for="pm-rocket">{{ ___('label.pay_with_nagad') }}</label>
                                </div>

                                <!-- Stripe Form -->
                                <div id="stripe-form" class="payment-form d-none mt-3">
                                    <label class="form-label">{{ ___('label.card_details') }}</label>
                                    <input type="text" class="form-control mb-2" placeholder="Card Number">
                                    <div class="row g-2">
                                        <div class="col">
                                            <input type="text" class="form-control" placeholder="MM/YY">
                                        </div>
                                        <div class="col">
                                            <input type="text" class="form-control" placeholder="CVC">
                                        </div>
                                    </div>
                                </div>

                                <!-- Offline bKash Form -->
                                <div id="bkash-offline-fields" class="payment-form d-none mt-3">
                                    <p class="text-success">bKash Send Money Number: {{settings('bkash_send_money_number')}}</p>
                                    <label class="form-label">{{ ___('label.bkash_number') }}</label>
                                    <input type="text" name="bkash_number" class="form-control mb-2">
                                    <label class="form-label">{{ ___('label.transaction_id') }}</label>
                                    <input type="text" name="bkash_transaction_id" class="form-control">
                                </div>

                                <!-- Offline Rocket Form -->
                                <div id="rocket-offline-fields" class="payment-form d-none mt-3">
                                    <p class="text-success">Nagad Send Money Number: {{settings('nagad_send_money_number')}}</p>
                                    <label class="form-label">{{ ___('label.rocket_number') }}</label>
                                    <input type="text" name="rocket_number" class="form-control mb-2">
                                    <label class="form-label">{{ ___('label.transaction_id') }}</label>
                                    <input type="text" name="rocket_transaction_id" class="form-control">
                                </div>

                                <button type="submit" class="btn btn-primary w-100 mt-3">{{ ___('label.place_order') }}</button>

                            </div>
                        </div>

                </form>

            </div> <!-- /.col-lg-4 -->

        </div>
    </div>
</section>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const paymentRadios = document.querySelectorAll('.payment-option');
    const forms = {
        'stripe': document.getElementById('stripe-form'),
        'bkash-offline': document.getElementById('bkash-offline-fields'),
        'rocket-offline': document.getElementById('rocket-offline-fields'),
    };

    // Hide all forms initially
    Object.values(forms).forEach(f => f.classList.add('d-none'));

    paymentRadios.forEach(radio => {
        radio.addEventListener('change', function () {
            // Hide all forms
            Object.values(forms).forEach(f => f.classList.add('d-none'));

            // Show selected payment form
            if(forms[this.value]){
                forms[this.value].classList.remove('d-none');
            }
        });
    });

    // Select first option by default
    if(paymentRadios.length > 0){
        paymentRadios[0].checked = true;
        paymentRadios[0].dispatchEvent(new Event('change'));
    }
});
</script>
@endpush
