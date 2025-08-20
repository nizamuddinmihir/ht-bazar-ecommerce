<?php

namespace App\View\Composers;

use Illuminate\View\View;
use Illuminate\Support\Facades\Session;
use App\Repositories\Cart\CartInterface;
use Illuminate\Support\Facades\Cache;

class CartComposer
{
    // protected $repo;

    // public function __construct(CartInterface $repo)
    // {

    //     $this->repo     = $repo;
    // }

    /**
     * @param View $view
     */
    // public function compose(View $view)
    // {
    //     $cartCacheKey   = auth()->check() ? "carts_user_" . auth()->id() : "carts_session_" . Session::getId();

    //     $data = [
    //         'carts'         => Cache::remember($cartCacheKey, now()->addMinutes(1), fn() => $this->repo->all()),
    //         "total_price"   => $this->repo->totalPrice(),
    //     ];

    //     $view->with($data);
    // }
}
