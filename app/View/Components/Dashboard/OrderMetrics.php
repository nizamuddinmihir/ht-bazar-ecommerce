<?php

namespace App\View\Components\Dashboard;

use Closure;
use Carbon\Carbon;
use App\Enums\OrderStatus;
use App\Models\Backend\Order;
use Illuminate\View\Component;
use Illuminate\Support\Facades\DB;
use Illuminate\Contracts\View\View;

class OrderMetrics extends Component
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
        $dateRange  = request('date_range', [now()->subMonths(1), now()]); 

        $dateRange  = array_pad($dateRange, 2, now()); // Ensure both start and end dates exist 

        $dateRange  = array_map(fn($date) => is_string($date) ? Carbon::parse($date) : $date, $dateRange); // Convert to Carbon instances

        $metrics    = Order::whereBetween('ordered_at', $dateRange)->select('status', DB::raw('count(*) as count'))->groupBy('status')->pluck('count', 'status'); // returns [ 'status' => count ]

        $metrics    = array_merge(array_fill_keys(array_column(OrderStatus::cases(), 'value'), 0), $metrics->toArray());

        return view('components.dashboard.order-metrics', compact('metrics', 'dateRange'));
    }
}
