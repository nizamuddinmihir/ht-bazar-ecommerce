<?php

namespace App\View\Components\Frontend;

use App\Enums\Status;
use App\Repositories\Cart\CartInterface;
use Closure;
use Illuminate\View\Component;
use Illuminate\Contracts\View\View;
use App\Repositories\Product\Category\CategoryInterface;
use App\Repositories\SlidingNotice\SlidingNoticeInterface;

class Header extends Component
{
    protected  $categoryRepo, $cartRepo, $slidingNoticeRepo;

    public function __construct(CategoryInterface $categoryRepo, CartInterface $cartRepo, SlidingNoticeInterface $slidingNoticeRepo)
    {
        $this->categoryRepo  = $categoryRepo;
        $this->cartRepo  = $cartRepo;
        $this->slidingNoticeRepo  = $slidingNoticeRepo;
    }
    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        $categories = $this->categoryRepo->all(null, Status::ACTIVE->value, 'id', 'desc')->take(4);
        $categories->load('subCategories');
        $cartItems = $this->cartRepo->all();
        $notices = $this->slidingNoticeRepo->all(status: Status::ACTIVE->value);

        return view('components.frontend.header', compact('categories', 'cartItems', 'notices'));
    }
}
