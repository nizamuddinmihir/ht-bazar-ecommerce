<?php

namespace App\View\Components\Frontend\Widgets\Popup;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class PolicyDeclaration extends Component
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
        return view('components.frontend.widgets.popup.policy-declaration');
    }

    public function shouldRender()
    {
        return auth()->check() && !auth()->user()->accept_policies;
    }
}
