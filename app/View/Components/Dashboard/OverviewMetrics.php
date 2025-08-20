<?php

namespace App\View\Components\Dashboard;

use Closure;
use App\Models\User;
use App\Enums\FixedRole;
use App\Models\Backend\Blog;
use App\Models\Backend\Order;
use Illuminate\View\Component;
use App\Models\Backend\Product;
use App\Models\Backend\Reviews;
use Illuminate\Contracts\View\View;
use App\Models\Backend\ProductDelivery;
use Illuminate\Support\Facades\Cache;

class OverviewMetrics extends Component
{
    /**
     * Create a new component instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        $metrics = Cache::remember('dashboard_overview_metrics', 60, fn() => (object) $this->metrics());

        return view('components.dashboard.overview-metrics', compact('metrics'));
    }


    private function metrics(): array
    {
        return  [
            'total_user'       => Cache::remember('total_user', 60, fn() => User::whereHas('role', fn($q) => $q->whereNotIn('slug', [FixedRole::Customer, FixedRole::Reseller]))->count()),
            'total_customer'   => Cache::remember('total_customer', 60, fn() => User::whereHas('role', fn($q) => $q->where('slug', FixedRole::Customer))->count()),
            'total_reseller'   => Cache::remember('total_reseller', 60, fn() => User::whereHas('role', fn($q) => $q->where('slug', FixedRole::Reseller))->count()),
            'total_product'    => Cache::remember('total_product', 60, fn() => Product::count()),
            'total_order'      => Cache::remember('total_order', 60, fn() => Order::count()),
            'total_delivery'   => Cache::remember('total_delivery', 60, fn() => ProductDelivery::count()),
            'total_review'     => Cache::remember('total_review', 60, fn() => Reviews::count()),
        ];
    }
}
