<?php

namespace App\Http\Controllers\Frontend;

use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Models\Backend\Order;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Repositories\Cart\CartInterface;
use App\Repositories\Order\OrderInterface;

class OrderController extends Controller
{
    protected $orderRepo, $cartRepo;

    public function __construct(OrderInterface $orderRepo, CartInterface $cartRepo)
    {
        $this->orderRepo = $orderRepo;
        $this->cartRepo  = $cartRepo;
    }

    // Checkout page
    public function checkout()
    {
        if (!Auth::check()) {
            return redirect()->route('customerloginForm');
        }

        if (!in_array(Auth::user()->role_id, [2, 3])) {
            return back()->with('danger', 'Sorry! You are not Customer or Reseller');
        }

        // Eager load product to avoid undefined relationship
        $carts = $this->cartRepo->all()->load('product');

        if (count($carts) == 0) {
            return back();
        }

        $subtotal = 0;
        $totalDiscount = 0;

        foreach ($carts as $cart) {
            $product = $cart->product;
            $price = $product->discount_price ?? $product->selling_price;
            $subtotal += $product->selling_price * $cart->quantity;

            if (!empty($product->discount_price)) {
                $totalDiscount += ($product->selling_price - $product->discount_price) * $cart->quantity;
            }
        }

        $total = $subtotal - $totalDiscount;

        return view("frontend.checkout", [
            'carts'          => $carts,
            'subtotal'       => $subtotal,
            'total_discount' => $totalDiscount,
            'total'          => $total,
        ]);
    }

    // Store order
    public function orderStore(Request $request)
    {
        $carts = auth()->check() ? $this->cartRepo->getUserCart(auth()->id())->load('product') : $this->cartRepo->getSessionCart()->load('product');

        $orderData = $request->all();
        $orderData['carts'] = $carts;

        $order = $this->orderRepo->store($orderData);

        // Save total price to session
        session(['order_total_price' => $order->total_price]);

        // Clear cart
        if (auth()->check()) {
            $this->cartRepo->clearUserCart(auth()->id());
        } else {
            $this->orderRepo->cartSessionRemove();
        }

        return redirect()->route('thank.you', ['order_code' => $order->order_code]);
    }

    // Thank-you page
    public function thankyou(Request $request)
    {
        $order_complete = auth()->check()
            ? Order::with('products')->where('customer_id', auth()->id())->latest()->first()
            : null;

        if (!$order_complete) {
            return redirect()->route('home')->with('danger', 'No order found!');
        }

        session()->forget('cart');
        $total_price = session('order_total_price', 0);

        return view('frontend.thank-you', compact('order_complete', 'total_price'));
    }

    public function failure(Request $request)
    {
        return $this->orderRepo->failure($request->all());
    }

    public function cancel(Request $request)
    {
        return $this->orderRepo->cancel($request->all());
    }
}
