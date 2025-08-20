<?php

namespace App\View\Components\Frontend;

use Closure;
use Illuminate\View\Component;
use Illuminate\Contracts\View\View;
use App\Repositories\Product\Category\CategoryInterface;

class NewCategory extends Component
{
    protected  $categoryRepo;

    public function __construct(CategoryInterface $categoryRepo)
    {
        $this->categoryRepo  = $categoryRepo;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        $categories = $this->categoryRepo->all(null, true, 'id', 'desc')->take(6);

        return view('components.frontend.new-category', compact('categories'));
    }
}
