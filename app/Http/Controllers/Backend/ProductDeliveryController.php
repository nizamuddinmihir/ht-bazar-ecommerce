<?php

namespace App\Http\Controllers\Backend;

use Carbon\Carbon;
use App\Enums\OrderStatus;
use App\Enums\ProductType;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Backend\OrderProduct;
use App\Models\Backend\ProductStock;
use App\Models\Backend\ProductDelivery;
use App\Repositories\Order\OrderInterface;
use App\Http\Requests\Product\DeliveryRequest;
use App\Repositories\Delivery\DeliveryInterface;
use App\Repositories\ProductStock\ProductStockInterface;

class ProductDeliveryController extends Controller
{
    protected $repo, $orderRepo, $stockRepo;

    public function __construct(DeliveryInterface $repo, OrderInterface $orderRepo, ProductStockInterface $stockRepo)
    {
        $this->repo         = $repo;
        $this->orderRepo    = $orderRepo;
        $this->stockRepo    = $stockRepo;
    }


    public function index()
    {
        $data['deliveries'] = $this->repo->all(paginate: settings('paginate_value'), stock_id: \Request()->stock_id);

        if (\Request()->stock_id) {
            $data['stock'] = ProductStock::find(\Request()->stock_id);

            $data['remain_assign_count'] = $this->repo->remainAssign($data['stock']);
        }


        return view('backend.product-delivery.index', compact('data'));
    }

    public function create()
    {
        $data['stocks'] = $this->stockRepo->all();

        if (request('stock_id')) {
            $stock = $data['stocks']->where('id', request('stock_id'))->first();

            if ($stock) {
                $data['orderProducts'] = OrderProduct::where('product_id', $stock->product_id)
                    ->whereHas('order', fn($q) => $q->whereIn('status', [OrderStatus::Processing, OrderStatus::Hold]))
                    ->get();
            }
        }

        // return $data;

        return view('backend.product-delivery.create', $data);
    }

    public function store(DeliveryRequest $request)
    {
        $result = $this->repo->store($request);
        return response()->json($result, $result['status_code']);
    }

    public function edit($id)
    {
        $data['stocks'] = $this->stockRepo->all();

        $data['delivery']      = $this->repo->find($id);

        $stock = $data['stocks']->where('id', $data['delivery']->stock_id)->first();
        if ($stock) {
            $data['orderProducts'] = OrderProduct::where('product_id', $stock->product_id)
                // ->where('product_variant_id', $stock->product_variant_id)
                ->whereHas('order', function ($query) use ($data) {
                    $query->whereIn('status', [OrderStatus::Processing, OrderStatus::Hold, OrderStatus::Delivered])->orWhere('id', $data['delivery']->order_product_id);
                })
                ->get();
        }


        return view('backend.product-delivery.edit', $data);
    }

    public function update(DeliveryRequest $request, $id)
    {
        $result = $this->repo->update($request, $id);
        return response()->json($result, $result['status_code']);
    }

    public function delete($id)
    {
        $result = $this->repo->delete($id);
        return response()->json($result, $result['status_code']);
    }

    public function getCustomerEmail(Request $request)
    {
        $orderProductId = $request->get('order_product_id');

        $orderProduct = OrderProduct::with('order.customer')->find($orderProductId);

        if ($orderProduct) {
            return response()->json([
                'success' => true,
                'email' => $orderProduct->order->customer->email,
                'purchase_price' => $orderProduct->purchase_price,
            ]);
        }

        return response()->json(['success' => false, 'message' => 'Order product not found.']);
    }
}
