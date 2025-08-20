<?php

namespace App\View\Components\Frontend\Widgets;

use Closure;
use App\Enums\Status;
use App\Models\Backend\Category;
use App\Models\Widget;
use Illuminate\View\Component;
use App\Models\Backend\Product;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Cache;

class ProductByCategory extends Component
{
    protected  $widget;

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

        $categoryIds        = $widget->data['categories'] ?? [];

        $categoryCacheKey   = "{$cacheKey}-category-" . json_encode($categoryIds);

        $data['categories'] = Cache::remember($categoryCacheKey, now()->addMinutes(30), fn() => Category::when(!empty($categoryIds), fn($q) => $q->whereIn('id', $categoryIds))->where('status', Status::ACTIVE)->orderBy('position', 'asc')->take(4)->get());

        $slug               = $data['categories']->first()->slug;

        $productsCacheKey   = "{$cacheKey}-products-{$slug}-" . getUserLocation(request()->ip());

        $data['products']   = Cache::remember($productsCacheKey, now()->addMinutes(30), fn() => Product::with('image', 'category', 'variants')->applyVisibility()->where('status', Status::ACTIVE)->byCategory($slug)->latest()->paginate(20));

        $data['widget']     = $this->widget;

        return view('components.frontend.widgets.product-by-category', $data);
    }
}
