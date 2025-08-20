@php
if(is_array($metrics)) $metrics = (object) $metrics;

$colors = [
    'total_user'        => '#c8c7ff6b',
    'total_order'       => '#ffc4ea63',
    'total_customer'    => '#f6ffe7',
    'total_reseller'    => '#e8ffff',
    'total_product'     => '#f5fff7',
    'total_delivery'    => '#d7f7ff',
    'total_blog'        => '#cae9ff',
    'total_review'      => '#0bef6129',
];

$icons = [
    'total_user'        => "backend/icons/icon/user-green.png",
    'total_order'       => "backend/icons/icon/order.png",
    'total_customer'    => "backend/icons/icon/handshake.png",
    'total_reseller'    => "backend/icons/icon/reseller.png",
    'total_product'     => "backend/icons/icon/box.png",
    'total_delivery'    => "backend/icons/icon/cart-green.png",
    'total_blog'        => "backend/icons/icon/info.png",
    'total_review'      => "backend/icons/icon/best-seller.png",
]; 

$wave_image_url = asset('backend/images/shape/wave-green.png');

@endphp


<h4>{{ ___("label.Overview") }}</h4>

<div class="j-data-recv mb-20 grid-4">

    @forelse ($metrics as $key => $value)

        @php
            $data = ['title' => ___("label.$key"), 'value' => $value, 'bg_color' => $colors[$key] ?? '#fff', 'icon_image_url' => asset($icons[$key] ?? 'backend/icons/icon/info.png'), 'wave_image_url' => $wave_image_url, ];
        @endphp

        <x-dashboard.count-widget :data="$data" />
        
    @empty
        
    @endforelse

</div>
