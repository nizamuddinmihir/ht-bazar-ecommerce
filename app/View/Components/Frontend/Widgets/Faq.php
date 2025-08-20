<?php

namespace App\View\Components\Frontend\Widgets;

use Closure;
use App\Enums\Status;
use App\Enums\FaqType;
use App\Models\Widget;
use Illuminate\View\Component;
use Illuminate\Contracts\View\View;
use App\Models\FrequentlyAskQuestion;
use Illuminate\Support\Facades\Cache;

class Faq extends Component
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

        $data['widget']     = $this->widget;

        $data['best_faqs']  = Cache::remember("{$cacheKey}-best_faqs", now()->addMinutes(30), fn() => FrequentlyAskQuestion::where('status', Status::ACTIVE)->orderBy('position', 'desc')->where('type', FaqType::BestForYou->value)->get());

        $data['most_faqs']  = Cache::remember("{$cacheKey}-most_searched_faqs", now()->addMinutes(30), fn() => FrequentlyAskQuestion::where('status', Status::ACTIVE)->orderBy('position', 'desc')->where('type', FaqType::MostFrequentlySearched->value)->get());

        return view('components.frontend.widgets.faq', $data);
    }
}
