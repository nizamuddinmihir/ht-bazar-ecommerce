<?php

namespace App\Repositories\Cart;

use App\Models\Frontend\Cart;
use App\Models\Backend\Product;
use Illuminate\Support\Facades\Auth;

class CartRepository implements CartInterface
{
    protected $model;

    public function __construct(Cart $model)
    {
        $this->model  = $model;
    }

    /**
     * Get all carts (admin panel use case)
     */
    public function all(?int $paginate = null, ?int $status = null)
    {
        $query = $this->model::query();

        if ($status !== null) {
            $query->where('status', $status);
        }

        // Validate order direction
        $sortBy = strtolower(request('sort_by', 'desc'));
        $sortBy = in_array($sortBy, ['asc', 'desc']) ? $sortBy : 'desc';

        // Validate order column
        $allowedOrderColumns = ['id', 'name', 'created_at', 'updated_at'];
        $orderBy = request('order_by', 'id');
        $orderBy = in_array($orderBy, $allowedOrderColumns) ? $orderBy : 'id';

        $query->orderBy($orderBy, $sortBy);

        return $paginate ? $query->paginate($paginate) : $query->get();
    }

    /**
     * Get carts for logged-in user
     */
    public function getUserCart($userId)
    {
        return $this->model::with('product')
            ->where('user_id', $userId)
            ->get();
    }

    /**
     * Get carts for guest (session ভিত্তিক)
     */
    public function getSessionCart()
    {
        $sessionId = session()->getId();

        return $this->model::with('product')
            ->whereNull('user_id')
            ->where('session_id', $sessionId)
            ->get();
    }

    /**
     * Clear logged-in user carts
     */
    public function clearUserCart($userId)
    {
        return $this->model::where('user_id', $userId)->delete();
    }

    /**
     * Store or update cart item
     */
    public function store($request)
    {
        try {
            $userId = Auth::id();
            $sessionId = session()->getId();

            $existingCart = $this->model
                ->where('product_id', $request->product_id)
                ->when($userId, function ($query) use ($userId) {
                    return $query->where('user_id', $userId);
                }, function ($query) use ($sessionId) {
                    return $query->where('session_id', $sessionId);
                })
                ->first();

            $unitPrice = $this->getProductPrice($request->product_id);

            if ($existingCart) {
                $existingCart->quantity += $request->quantity;
                $existingCart->price = $unitPrice;
                $existingCart->save();
            } else {
                $cart = new $this->model;
                $cart->product_id = $request->product_id;
                $cart->quantity   = $request->quantity;
                $cart->user_id    = $userId;
                $cart->session_id = $sessionId;
                $cart->price      = $unitPrice;
                $cart->save();
            }

            return $this->responseWithSuccess(___('alert.successfully_added'));
        } catch (\Throwable $th) {
            return $this->responseWithError(___('alert.something_went_wrong'));
        }
    }

    /**
     * Get product price (discount > selling > 0)
     */
    protected function getProductPrice($productId)
    {
        $product = Product::find($productId);
        if (!$product) return 0;

        return $product->discount_price ?? $product->selling_price ?? 0;
    }

    /**
     * Delete cart item
     */
    public function delete($id)
    {
        try {
            $cart = $this->model::find($id);
            if (!$cart) {
                return $this->responseWithError(___('alert.not_found'), 404);
            }
            $cart->delete();

            return $this->responseWithSuccess(___('alert.successfully_deleted'));
        } catch (\Throwable $th) {
            return $this->responseWithError(___('alert.something_went_wrong'));
        }
    }

    /**
     * Response helpers
     */
    protected function responseWithSuccess($message, $data = [])
    {
        return [
            'success'     => true,
            'message'     => $message,
            'data'        => $data,
            'status_code' => 200
        ];
    }

    protected function responseWithError($message, $data = [])
    {
        return [
            'success'     => false,
            'message'     => $message,
            'data'        => $data,
            'status_code' => 500
        ];
    }
}
