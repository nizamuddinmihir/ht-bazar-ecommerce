@php

$icons = [
    'on-hold'       => asset('backend/icons/icon/clock.png'),
    'pending'       => asset('backend/icons/icon/clock.png'),
    'processing'    => asset('backend/icons/icon/process.png'),
    'delivered'     => asset('backend/icons/icon/check-mark.png'),
    'cancelled'     => asset('backend/icons/icon/cancelled.png'),
    'refunded'      => asset('backend/icons/icon/refund.png'),
];

@endphp

<div class="d-flex align-items-center justify-content-between mb-1 flex-wrap">
    <h4 class="title-site mb-1">Order metrics</h4>

    <div class="d-flex align-items-center gap-3">
        <input type="date" name="start_date" class="form-control input-style-1 metric-date" placeholder="{{ ___('label.start_date') }}" value="{{ $dateRange[0] }}">
        to
        <input type="date" name="end_date" class="form-control input-style-1 metric-date" placeholder="{{ ___('label.end_date') }}" value="{{ $dateRange[1] }}">
    </div>
</div>

<div class="j-data-recv mb-20 grid-3 show-metrics">

    @foreach ($metrics ?? [] as $status => $count)

    @php $data = [ 'title' => ___("label.total_{$status}"), 'value' => $count, 'icon_image_url' => $icons[$status] ?? '' ]; @endphp
    
    <x-dashboard.count-widget :data="$data" />

    @endforeach

</div>
