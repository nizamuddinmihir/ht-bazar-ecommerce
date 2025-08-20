<?php

namespace App\View\Components\Frontend\Widgets;

use Closure;
use App\Enums\Status;
use App\Models\Widget;
use Illuminate\View\Component;
use App\Models\Backend\Product;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Cache;

class ProductGalleryFour extends Component
{
    private $widget;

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
        $cacheKey       = "widget-" . $this->widget->id;

        $categoryId     = $this->widget->data['category'] ?? '';
        $productIds     = $this->widget->data['products'] ?? [];

        $productCacheKey = "{$cacheKey}-products-{$categoryId}-" . json_encode($productIds) . getUserLocation(request()->ip());

        $data['products']  = Cache::remember($productCacheKey, now()->addMinutes(30), function () use ($categoryId, $productIds) {
            $paginate   = (floor(settings('paginate_value') / 5) * 5);
            return  Product::with('image', 'category', 'variants')->applyVisibility()->where('status', Status::ACTIVE)
                ->when($categoryId, fn($q) => $q->where('category_id', $categoryId))
                ->when(!empty($productIds), fn($q) => $q->whereIn('id', $productIds))
                ->latest()->paginate(min(10,$paginate));
        });

        $data['widget'] = $this->widget;

        return view('components.frontend.widgets.product-gallery-four', $data);
    }
}
