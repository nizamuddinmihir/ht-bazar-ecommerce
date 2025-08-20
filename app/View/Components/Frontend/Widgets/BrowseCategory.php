<?php

namespace App\View\Components\Frontend\Widgets;

use Closure;
use App\Enums\Status;
use App\Models\Widget;
use Illuminate\View\Component;
use App\Models\Backend\Category;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Cache;
use App\Repositories\Product\Category\CategoryInterface;

class BrowseCategory extends Component
{
    protected $widget, $categoryRepo;

    public function __construct(CategoryInterface $categoryRepo, Widget $widget)
    {
        $this->widget       = $widget;
        $this->categoryRepo = $categoryRepo;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        $cacheKey           = "widget-" . $this->widget->id;

        $data['widget']     = $this->widget;

        $categoryIds        = $this->widget->data['categories'] ?? [];
        
        $categoriesCacheKey = "{$cacheKey}-categories-" . json_encode($categoryIds);
        
        $data['categories'] = Cache::remember($categoriesCacheKey, now()->addMinutes(30), fn() => Category::with('image')->when(!empty($categoryIds), fn($q) => $q->whereIn('id', $categoryIds))->where('status', Status::ACTIVE)->orderBy('position', 'desc')->get());
        
        return view('components.frontend.widgets.browse-category', $data);
    }
}
