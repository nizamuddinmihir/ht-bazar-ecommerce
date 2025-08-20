<?php

namespace App\Http\Controllers\Backend;

use App\Models\User;
use App\Enums\FixedRole;
use App\Models\Backend\Order;
use App\Http\Controllers\Controller;
use App\Models\Backend\OrderProduct;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use App\Models\Backend\ProductDelivery;
use App\View\Components\Dashboard\OrderMetrics;

class DashboardController extends Controller
{
    public function index()
    {
        if ($this->isAdmin()) {
            $data = $this->adminDashboardData();

            return view('backend.dashboard', $data);
        }

        $orderProducts      = OrderProduct::with('order', 'product')->whereHas('order', fn($q) => $q->where('customer_id', Auth::user()->id))->latest()->take(10)->get();

        $orders             = Order::with('customer')->withSum('orderProducts', 'quantity')->where('customer_id', Auth::user()->id)->latest()->take(10)->get();

        $data['statistics'] = $this->customerStatistics();

        return view('customer.dashboard', $data, compact('orderProducts', 'orders'));
    }

    protected function isAdmin(): bool
    {
        $role = auth()->user()?->role?->slug;
        return !in_array($role, [FixedRole::Customer->value, FixedRole::Reseller->value,]);
    }

    public function orderMetrics()
    {
        abort_if(!request()->ajax(), 404);

        abort_unless($this->isAdmin(), 403);

        return (new OrderMetrics())->render();
    }

    private function adminDashboardData()
    {
        $data = [];

        $data['customer_order_delivery']  = [
            'customer' => Cache::remember('total_customer', 60, fn() => User::whereHas('role', fn($q) => $q->where('slug', FixedRole::Customer))->count()),
            'order'    => Cache::remember('total_order', 60, fn() => Order::count()),
            'delivery' => Cache::remember('total_delivery', 60, fn() => ProductDelivery::count()),
        ];

        $dates = [now()->subMonth()->startOfMonth(), now()->subMonth()->endOfMonth()];

        $data['order_product_delivery_last_month'] = [
            'delivery'       => Cache::remember('total_delivery_last_month', 60, fn() => ProductDelivery::whereBetween('created_at', $dates)->count()),
            'order'          => Cache::remember('total_order_last_month', 60, fn() => OrderProduct::whereBetween('created_at', $dates)->count()),
        ];

        for ($i = 7; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $data['order_and_delivery_by_day'][$date->format('D')] = [
                'delivery'  => Cache::remember('total_delivery_' . $date->format('D'), 60, fn() => ProductDelivery::whereDate('created_at', $date)->count()),
                'order'     => Cache::remember('total_order_' . $date->format('D'), 60, fn() => OrderProduct::whereDate('created_at', $date)->count()),
            ];
        }

        return $data;
    }




    private function customerStatistics()
    {
        $statistics['total_order']              = Order::where('customer_id', Auth::user()->id)->count();
        $statistics['total_delivery']           = Order::where('customer_id', Auth::user()->id)->where('status', 'delivered')->count();
        $statistics['total_order_pending']      = Order::where('customer_id', Auth::user()->id)->where('status', 'pending')->count();
        $statistics['total_order_processing']   = Order::where('customer_id', Auth::user()->id)->where('status', 'processing')->count();
        $statistics['total_order_cancelled']    = Order::where('customer_id', Auth::user()->id)->where('status', 'cancelled')->count();
        $statistics['total_order_refunded']     = Order::where('customer_id', Auth::user()->id)->where('status', 'refunded')->count();

        $dates = [now()->subMonth()->startOfMonth(), now()->subMonth()->endOfMonth()];
        $statistics['order_product_delivery_last_month'] = [
            'delivery'  => ProductDelivery::whereBetween('created_at', $dates)->count(),
            'order'     => OrderProduct::whereBetween('created_at', $dates)->count(),
        ];

        return $statistics;
    }
}
