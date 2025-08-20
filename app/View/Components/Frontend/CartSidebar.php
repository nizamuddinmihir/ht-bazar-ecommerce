<?php

namespace App\View\Components\Frontend;

use App\Repositories\Cart\CartInterface;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class CartSidebar extends Component
{
    protected $cartRepo;

    public function __construct(CartInterface $cartRepo)
    {
        $this->cartRepo = $cartRepo;
    }


    public function render(): View|Closure|string
    {

        $cartItems = $this->cartRepo->all();
        return view('components.frontend.cart-sidebar', compact('cartItems'));
    }
}
