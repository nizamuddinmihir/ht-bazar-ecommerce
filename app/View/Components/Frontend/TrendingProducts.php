<?php

namespace App\View\Components\Frontend;

use Closure;
use Illuminate\View\Component;
use Illuminate\Contracts\View\View;
use App\Repositories\Product\ProductInterface;

class TrendingProducts extends Component
{
    protected $productRepo;


    public function __construct(ProductInterface $productRepo)
    {
        $this->productRepo = $productRepo;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {

        $products = $this->productRepo->all(8, true, true);
        return view('components.frontend.trending-products', compact('products'));
    }
}
