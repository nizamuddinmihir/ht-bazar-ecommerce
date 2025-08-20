<?php

namespace App\View\Components\Frontend;

use Closure;
use App\Enums\Status;
use Illuminate\View\Component;
use Illuminate\Contracts\View\View;
use App\Repositories\Product\ProductInterface;

class NewCollection extends Component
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
        $newCollections = $this->productRepo->all(null, Status::ACTIVE->value);
        return view('components.frontend.new-collection', compact('newCollections'));
    }
}
