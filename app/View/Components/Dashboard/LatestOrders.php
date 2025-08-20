<?php

namespace App\View\Components\Dashboard;

use Closure;
use App\Enums\OrderStatus;
use App\Models\Backend\Order;
use Illuminate\View\Component;
use Illuminate\Contracts\View\View;

class LatestOrders extends Component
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
        $data['orders']     = Order::with('customer')->withSum('orderProducts', 'quantity')->whereIn('status', [OrderStatus::Hold, OrderStatus::Processing])->latest()->take(5)->get();

        return view('components.dashboard.latest-orders', $data);
    }
}
