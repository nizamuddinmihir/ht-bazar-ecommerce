<?php

namespace App\View\Components\Frontend\Widgets\Popup;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;
use Modules\Section\Enums\Type;

class Notice extends Component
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
        return view('components.frontend.widgets.popup.notice');
    }

    public function shouldRender()
    {
        $isOn               = customSection(Type::HOME_PAGE_NOTICE, 'home_page_notice') == 'on';

        $isTargetVisitor    = strtolower(getUserLocation(request()->ip())) == strtolower(customSection(Type::HOME_PAGE_NOTICE, 'visitors_from'));

        return ($isOn && $isTargetVisitor);
    }
}
