<div class="quixnav j-custom-style">
    <div class="quixnav-scroll">
        <ul class="metismenu" id="menu">

            <li> <a href="{{ route('dashboard') }}" aria-expanded="true"> <i class="icon-chart"></i> <span class="nav-text">{{ ___('menus.dashboard') }}</span> </a> </li>

            <li> <a href="{{ route('customer.active.products') }}" aria-expanded="true"> <i class="icon-basket-loaded"></i> <span class="nav-text">{{ ___('menus.active_products') }}</span> </a> </li>
            
            <li> <a href="{{ route('customer.expired.products') }}" aria-expanded="true"> <i class="icon-bag"></i> <span class="nav-text">{{ ___('menus.expired_products') }}</span> </a> </li>
        </ul>
    </div>
</div>
