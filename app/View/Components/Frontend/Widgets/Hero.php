<?php

namespace App\View\Components\Frontend\Widgets;

use Closure;
use App\Models\Widget;
use App\Models\Backend\Slider;
use Illuminate\View\Component;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Cache;

class Hero extends Component
{
    protected $widget;

    /**
     * Create a new component instance.
     */
    public function __construct(Widget $widget)
    {
        $this->widget = $widget;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        $cacheKey           = "widget-" . $this->widget->id;

        // $data['sliders']    = Cache::remember("{$cacheKey}-sliders", now()->addMinutes(30), fn() =>  Slider::with('image')->where("status", true)->orderBy('position', 'asc')->get());

        $data['widget']     = $this->widget;

        return view('components.frontend.widgets.hero', $data);
    }
}
