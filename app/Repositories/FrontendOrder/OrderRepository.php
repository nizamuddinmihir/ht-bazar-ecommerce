<?php

namespace App\Repositories\FrontendOrder;

use App\Models\Backend\Order;
use Illuminate\Support\Facades\Auth;
use App\Enums\OrderStatus;

class OrderRepository implements OrderInterface
{
    /**
     * Store a new order
     */
    public function store(array $data)
    {
        $order = new Order();

        // Authenticated user or null
        $order->customer_id = Auth::id() ?? null;

        $order->order_code = 'ORD-' . strtoupper(uniqid());
        $order->name = $data['name'] ?? '';
        $order->email = $data['email'] ?? '';
        $order->phone = $data['phone'] ?? '';
        $order->address = $data['address'] ?? '';
        $order->city = $data['city'] ?? '';
        $order->postal_code = $data['postal_code'] ?? null;
        $order->order_notes = $data['order_notes'] ?? null;

        $order->payment_method = $data['payment_method'] ?? null;
        $order->bkash_number = $data['bkash_number'] ?? null;
        $order->rocket_number = $data['rocket_number'] ?? null;
        $order->transaction_id = $data['bkash_transaction_id'] ?? $data['rocket_transaction_id'] ?? null;

        $order->subscribe_newsletter = $data['subscribe_newsletter'] ?? false;
        $order->order_ip = request()->ip();
        $order->ordered_at = now();

        // Set default status
        $order->status = OrderStatus::Processing->value;

        $order->save();

        $totalPrice = 0;

        // Attach cart items (session-based)
        if (session()->has('cart') && count(session('cart')) > 0) {
            $cartItems = session()->get('cart', []);
            $orderProducts = collect($cartItems)->mapWithKeys(function ($item) use (&$totalPrice) {
                $price = $item['price'] ?? 0;
                $qty = $item['quantity'] ?? 1;
                $totalPrice += $price * $qty;

                return [
                    $item['product_id'] => [
                        'quantity' => $qty,
                        'price' => $price,
                    ]
                ];
            })->toArray();

            $order->products()->attach($orderProducts);
        } else {
            // Fallback to request total_price if session cart is empty
            $totalPrice = $data['total_price'] ?? 0;
        }

        // Save total price to order
        $order->total_price = $totalPrice;
        $order->save();

        return $order;
    }


    /**
     * Mark order as delivered (complete)
     */
    public function orderComplete(array $data)
    {
        $orderCode = $data['order_code'] ?? null;
        if (!$orderCode) return null;

        $order = Order::where('order_code', $orderCode)->first();
        if ($order) {
            $order->status = OrderStatus::Delivered->value;
            $order->save();

            // Remove cart session after completion
            $this->cartSessionRemove();

            return $order;
        }

        return null;
    }

    /**
     * Mark order as failed (on hold)
     */
    public function failure(array $data)
    {
        $orderCode = $data['order_code'] ?? null;
        if (!$orderCode) return null;

        $order = Order::where('order_code', $orderCode)->first();
        if ($order) {
            $order->status = OrderStatus::Hold->value;
            $order->save();
            return $order;
        }

        return null;
    }

    /**
     * Cancel an order
     */
    public function cancel(array $data)
    {
        $orderCode = $data['order_code'] ?? null;
        if (!$orderCode) return null;

        $order = Order::where('order_code', $orderCode)->first();
        if ($order) {
            $order->status = OrderStatus::Cancelled->value;
            $order->save();
            return $order;
        }

        return null;
    }

    /**
     * Remove cart session after order
     */
    public function cartSessionRemove()
    {
        session()->forget('cart');
    }

    /**
     * Get cart summary (subtotal, discount, total)
     */
    public function getCartSummary()
    {
        $carts = session()->get('cart', []); // session cart
        $subtotal = 0;
        $totalDiscount = 0;

        foreach ($carts as $cart) {
            $price = $cart['discount_price'] ?? $cart['selling_price'];
            $subtotal += $cart['selling_price'] * $cart['quantity'];

            if (!empty($cart['discount_price'])) {
                $totalDiscount += ($cart['selling_price'] - $cart['discount_price']) * $cart['quantity'];
            }
        }

        $total = $subtotal - $totalDiscount;

        return [
            'carts' => $carts,
            'subtotal' => $subtotal,
            'total_discount' => $totalDiscount,
            'total' => $total,
        ];
    }
}
