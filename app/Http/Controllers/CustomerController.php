<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Enums\Status;
use App\Models\Backend\Product;
use App\Traits\ReturnFormatTrait;
use Illuminate\Support\Facades\DB;
use App\Models\Backend\ProductBlog;
use App\Http\Controllers\Controller;
use App\Models\Backend\OrderProduct;
use App\Models\Backend\ProductDelivery;
use App\Repositories\Order\OrderInterface;

class CustomerController extends Controller
{
    use ReturnFormatTrait;


    protected $repo;

    public function __construct(OrderInterface $repo,)
    {
        $this->repo = $repo;
    }

    public function orders()
    {
        $orders =  $this->repo->all(paginate: settings('paginate_value'), user_id: auth()->user()->id);

        return view('customer.orders', compact('orders'));
    }

    public function ordersView($id)
    {
        $order          = $this->repo->get($id);

        if (@$order->customer_id != auth()->user()->id) {
            abort(403);
        }

        return view('customer.view', compact('order'));
    }


    public function activeProducts()
    {
        $today = Carbon::today()->format('Y-m-d');

        $products = ProductDelivery::where('end_date', '>=', $today)->whereHas('orderProduct.order', fn($q) => $q->where('customer_id', auth()->user()->id))->paginate(9);

        return view('customer.product-deliveries', compact('products'));
    }

    public function productDeliveryViewDetails($id)
    {
        $product_delivery = ProductDelivery::find($id);

        if ($product_delivery->agreed_at == null) {
            $product_delivery->agreed_at = now();
            $product_delivery->save();
        }

        return view('customer.product-delivery-details', compact('product_delivery'))->render();
    }

    public function expiredProducts()
    {
        $product_deliveries = ProductDelivery::whereDate('end_date', '<', now())->whereHas('orderProduct.order', fn($q) => $q->where('customer_id', auth()->user()->id))->paginate(10);

        return view('customer.expired-products', compact('product_deliveries'));
    }


    public function productDeliveryAgreement($id)
    {
        // update e field 
        try {

            $product_delivery            = ProductDelivery::find($id);
            $product_delivery->agreed_at = now();
            $product_delivery->save();

            return $this->responseWithSuccess(___('alert.successfully_agreed'));
        } catch (\Throwable $th) {
            return $this->responseWithError(___('alert.something_went_wrong'));
        }
    }
}
