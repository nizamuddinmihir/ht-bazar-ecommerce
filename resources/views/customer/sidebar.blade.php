<div class="offcanvas offcanvas-start user-dashboard-nav" tabindex="-1" id="userdashboard" aria-labelledby="offcanvasExampleLabel">
    <div class="offcanvas-header d-lg-none">
        <h5 class="offcanvas-title" id="offcanvasExampleLabel"><img loading="lazy" src="./assets/img/web-logo-FN.png" alt="" height="30"></h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body rounded-3">

        <div class="user-profile d-flex flex-column align-items-center justify-content-center gap-1 mb-4">
            <div class="profile-thumb mb-2 rounded-circle overflow-hidden"><img loading="lazy" src="{{ getImage(auth()->user()->image) }}" class=" rounded-circle" alt="" ></div>
            <h5 class="mb-0">{{Auth::user()->name}}</h5>
            <p class="mb-0 text-dark-emphasis">{{Auth::user()->phone}}</p>
        </div>
{{-- Menus link start --}}
        <div class="dashboard-navbar rounded-3">
            <div class="dashboard-wraper">
                <a href="{{ route('dashboard') }}" class="dashboard-nav-item mb-2 d-flex align-items-center gap-3 rounded-2 {{ request()->is('dashboard') ? 'active' : ''}}"> 
                    <i class="ti-bar-chart-alt"></i> <span>Dashboard</span> 
                </a>

                <a href="{{ route('customer.orders') }}" class="dashboard-nav-item mb-2 d-flex align-items-center gap-3 rounded-2 {{ request()->is('customer/orders*') ? 'active' : ''}}"> 
                    <i class="ti-pencil-alt"></i> <span>Orders</span> 
                </a>

                <a href="{{ route('customer.products.active') }}" class="dashboard-nav-item mb-2 d-flex align-items-center gap-3 rounded-2 {{ request()->is('customer/products/active') ? 'active' : ''}}">
                    <i class="ti-shopping-cart-full"></i> <span>Delivered Products</span> 
                </a>
                
                <a href="{{ route('customer.expired.products') }}" class="dashboard-nav-item mb-2 d-flex align-items-center gap-3 rounded-2 {{ request()->is('customer/expired/products') ? 'active' : ''}}">
                    <i class="ti-shopping-cart"></i> <span>Expired Products</span> 
                </a>
                
                <a href="{{ route('password.update') }}" class="dashboard-nav-item mb-2 d-flex align-items-center gap-3 rounded-2 {{ request()->is('password/update') ? 'active' : ''}}"> 
                    <i class="ti-key"></i> <span>Change Password</span> 
                </a>

                <a href="{{ route('logout') }}" class="dashboard-nav-item d-flex align-items-center gap-3 rounded-2" onclick="event.preventDefault();document.getElementById('logout-form').submit();">
                    <i class="ti-shift-right"></i> <span>{{ ___('label.Logout') }}</span> 
                </a>

            </div>
        </div>
    </div>  
</div>
