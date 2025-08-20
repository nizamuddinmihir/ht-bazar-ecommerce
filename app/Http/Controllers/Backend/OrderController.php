<?php

namespace App\Http\Controllers\Backend;

use App\Models\User;
use App\Enums\OrderStatus;
use Illuminate\Http\Request;
use App\Models\Backend\Order;
use App\Http\Controllers\Controller;
use App\Repositories\User\UserInterface;
use App\Repositories\Product\ProductInterface;
use App\Repositories\Order\OrderInterface;

class OrderController extends Controller
{
    protected $repo, $customerRepo, $productRepo, $model;

    public function __construct(OrderInterface $repo, UserInterface $customerRepo, ProductInterface $productRepo, Order $model)
    {
        $this->repo           = $repo;
        $this->customerRepo   = $customerRepo;
        $this->productRepo    = $productRepo;
        $this->model          = $model;
    }

    // List all orders with pagination
    public function index()
    {
        $orders = $this->model::with(['customer', 'products', 'orderProducts'])
            ->orderBy('ordered_at', 'desc')
            ->paginate(settings('paginate_value')); // Paginate using settings

        return view('backend.order.index', compact('orders'));
    }

    // View single order
    public function view($id)
    {
        $order = $this->model::with(['customer', 'products', 'orderProducts'])
            ->findOrFail($id); // throws 404 if not found

        return view('backend.order.view', compact('order'));
    }

    public function delete($id)
    {
        $result = $this->repo->delete($id);
        return response()->json($result, $result['status_code']);
    }


    public function addProduct(Request $request)
    {
        $products        = $this->productRepo->all();

        return view('backend.order.add-product', compact('products'))->render();
    }

    public function changeStatus(Request $request, $id)
    {
        $order = Order::findOrFail($id);
        $order->status = $request->status;
        $order->save();

        $data['order'] = $order;
        $data['user']  = User::find($order->customer_id);

        if ($request->status == OrderStatus::Processing->value) {
            $data['greetings'] = "Thanks for your order!";
            $data['subject'] = "Your Order $order->order_code is confirmed & being processed";
            $data['message'] = "We’re excited to let you know that your order $order->order_code is currently being held. You will receive another update once your order is delivered.";
        } elseif ($request->status == OrderStatus::Delivered->value) {
            $data['greetings'] = "Your Order is delivered";
            $data['subject'] = "Your Order $order->order_code is delivered";
            $data['message'] = "We’re excited to let you know that your order $order->order_code is delivered. Hopefully you will enjoy.";
        } elseif ($request->status == OrderStatus::Cancelled->value) {
            $data['greetings'] = "Your Order is cancelled";
            $data['subject'] = "Your Order $order->order_code is cancelled";
            $data['message'] = "We’re excited to let you know that your order $order->order_code is cancelled. You will receive another update once your order status is changed.";
        }

        // Success message directly
        return redirect()->back()->with('success', "Order status updated successfully!");
    }



    public function orderFilter(Request $request)
    {

        $query = Order::query();

        if ($request->has('customer_name') && $request->customer_name) {
            $query->whereHas('customer', function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->customer_name . '%');
            });
        }

        if ($request->has('email') && $request->email) {
            $query->whereHas('customer', function ($q) use ($request) {
                $q->where('email', 'like', '%' . $request->email . '%');
            });
        }

        if ($request->has('phone') && $request->phone) {
            $query->whereHas('customer', function ($q) use ($request) {
                $q->where('phone', 'like', '%' . $request->phone . '%');
            });
        }

        if ($request->has('order_code') && $request->order_code) {
            $query->whereHas('customer', function ($q) use ($request) {
                $q->where('order_code', 'like', '%' . $request->order_code . '%');
            });
        }

        $orders = $query->paginate(10);

        return view('backend.order.index', compact('orders'));
    }
}
