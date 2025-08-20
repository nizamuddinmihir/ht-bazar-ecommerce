<?php

namespace App\Http\Controllers\Frontend;

use DB;
use Illuminate\Http\Request;
use App\Models\Frontend\Cart;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Repositories\Cart\CartInterface;
use App\Http\Requests\Cart\CartStoreRequest;

class CartController extends Controller
{
    protected $cartRepo;

    public function __construct(CartInterface $cartRepo)
    {
        $this->cartRepo = $cartRepo;
    }


    public function store(Request $request)
    {
        $result = $this->cartRepo->store($request);
        if (isset($result['success']) && $result['success']) {
            // Use 'success' session key for SweetAlert
            return redirect()->back()->with('success', $result['message']);
        }
        // Use 'error' session key for SweetAlert
        return back()->with('error', $result['message'])->withInput();
    }


    public function updateQuantity(Request $request)
    {
        try {
            $cart = Cart::where('id', $request->cart_id)
                ->when(Auth::check(), function ($q) {
                    $q->where('user_id', Auth::id());
                }, function ($q) {
                    $q->where('session_id', session()->getId());
                })
                ->first();

            if (!$cart) {
                return response()->json(['success' => false, 'message' => 'Cart item not found']);
            }

            $cart->quantity = $request->quantity;
            $cart->save();

            // Optionally recalculate total
            $cartItems = Cart::where('session_id', session()->getId());
            if (Auth::check()) {
                $cartItems = $cartItems->orWhere('user_id', Auth::id());
            }
            $total = $cartItems->sum(DB::raw('quantity * price'));

            return response()->json([
                'success' => true,
                'message' => 'Quantity updated',
                'total_price' => number_format($total, 2)
            ]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Something went wrong']);
        }
    }



    public function delete($id)
    {
        // actually delete it
        $deleted = $this->cartRepo->delete($id);

        // if it's an AJAX/API call, return JSON
        if (request()->expectsJson()) {
            return response()->json($deleted, $deleted['status_code']);
        }

        // otherwise (normal form submission) redirect back
        return redirect()->back()->with('success', $deleted['message'] ?? 'Successfully deleted');
    }
}
