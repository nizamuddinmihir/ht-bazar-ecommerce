@extends('frontend.master')

@section('title', ___('Thank You') . ' | ' . settings('name'))

@section('mainContent')
<div class="order-container">

    <!-- Success Icon -->
    <div class="success-icon text-center">
        <svg xmlns="http://www.w3.org/2000/svg" fill="#28a745" viewBox="0 0 24 24" width="48px" height="48px">
            <path d="M12 0C5.3725 0 0 5.3725 0 12s5.3725 12 12 12 12-5.3725 12-12S18.6275 0 12 0zm6 9.375l-7.2375 7.2375c-.2925.2925-.675.4395-1.0575.4395s-.765-.147-1.0575-.4395L6 13.0575c-.585-.585-.585-1.53 0-2.115s1.53-.585 2.115 0l2.2425 2.2425 6.18-6.18c.585-.585 1.53-.585 2.115 0s.585 1.53 0 2.115z"/>
        </svg>
        <h2 class="mt-3">Thank you!<br>Your order has been received.</h2>
    </div>

    <!-- Order Info -->
    <div class="order-info">
        <div class="d-flex justify-content-between align-items-center mb-3">
            Order Number: <strong>#{{ $order_complete->order_code }}</strong>
        </div>

        <div class="d-flex justify-content-between fw-bold border-top pt-2">
            <span>{{ ___('label.total') }}</span>
            <span>{{ number_format($total_price, 2) }} {{ settings('currency_symbol') }}</span>
        </div>
    </div>

    @if(isset($outsideServiceTime) && $outsideServiceTime)
    <div id="warningBox" class="warning-box">
        <i class="fa-regular fa-clock"></i>
        <span>
            As we are currently unavailable, your order will be processed after
            <strong id="serviceTime">{{ $start->format('g:i A') }}</strong>.
        </span>
    </div>
    @endif

    <div class="info-box">
        <i class="fa-solid fa-chart-line"></i>
        You will receive delivery updates in your dashboard!
    </div>

</div>

<style>
    .order-container {
        background-color: #fff;
        padding: 25px 20px;
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        max-width: 500px;
        margin: 50px auto;
        width: 100%;
    }
    .success-icon { font-size: 40px; margin-bottom: 10px; }
    h2 { margin: 5px 0 15px; font-size: 22px; }
    .order-info { padding: 15px; border-radius: 10px; margin-bottom: 15px; text-align: left; font-size: 16px; border: 1px solid #e0e0e0; }
    .warning-box { background-color: #fff3cd; color:#856404; border:1px solid #fae5a7; padding:12px 15px; border-radius:10px; display:flex; align-items:center; gap:10px; margin-bottom:15px; font-size:15px; }
    .warning-box i { font-size:20px; }
    .info-box { background-color:#fde2e2; border:1px solid #f5c2c2; color:#d9534f; padding:12px 15px; border-radius:10px; font-size:15px; margin-bottom:10px; display:flex; align-items:flex-start; gap:10px; }
    .info-box i { font-size:20px; }
</style>
@endsection

@push('scripts')
<script>
    @if(isset($order_complete) && $order_complete)
    fbq('track', 'Purchase', {
        content_ids: {!! json_encode(optional($order_complete->orderProducts)->pluck("product_id")) !!},
        content_name: 'Order Purchase',
        content_type: 'product',
        currency: 'BDT',
        value: {{ $total_price }},
        order_id: '{{ $order_complete->id }}'
    });
    @endif
</script>
@endpush
