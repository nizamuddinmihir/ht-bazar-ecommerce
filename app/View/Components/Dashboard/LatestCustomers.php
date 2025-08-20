<?php

namespace App\View\Components\Dashboard;

use Closure;
use App\Models\User;
use App\Enums\FixedRole;
use Illuminate\View\Component;
use Illuminate\Contracts\View\View;

class LatestCustomers extends Component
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
        $data['customers']  = User::with('role', 'image', 'nid')->whereHas('role', fn($q) => $q->whereIn('slug', [FixedRole::Customer, FixedRole::Reseller]))->latest()->take(10)->get();

        return view('components.dashboard.latest-customers', $data);
    }
}
