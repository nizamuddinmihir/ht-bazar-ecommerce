<?php

namespace App\Repositories\Delivery;

use Carbon\Carbon;
use App\Enums\Status;
use App\Enums\ProductType;
use App\Traits\ReturnFormatTrait;
use Illuminate\Support\Facades\DB;
use App\Models\Backend\ProductStock;
use App\Models\Backend\ProductDelivery;
use App\Repositories\Upload\UploadInterface;

class DeliveryRepository implements DeliveryInterface
{

    use ReturnFormatTrait;

    protected $model, $upload;

    public function __construct(ProductDelivery $model, UploadInterface $upload)
    {
        $this->model  = $model;
        $this->upload = $upload;
    }

    public function all(?int $paginate = null, $stock_id = null)
    {
        $query = $this->model::query();

        if ($stock_id != null) {
            $query->where('stock_id', $stock_id);
        }

        $query->orderBy(request('order_by', 'id'), request('sort_by', 'desc'));

        return  $paginate != null ? $query->paginate($paginate) : $query->get();
    }

    public function find($id)
    {
        return $this->model::find($id);
    }

    public function orderProductCheck($order_product_id)
    {
        return $this->model::where('order_product_id', $order_product_id)->first();
    }

    public function store($request, $purpose = 'delivery')
    {
        try {
            DB::beginTransaction();

            $stock = ProductStock::find($request->stock_id);
            // if($stock->remainAssign()  == 0) {
            //     return $this->responseWithError(___('alert.stock not available'));
            // }

            // this is for record old delivery if assigned new product, it's use for delivery order default & also for order
            if (\Request()->id != "" && $purpose != 'order') {

                $delivery                 = $this->model::findOrFail(\Request()->id);
                $delivery->status         = Status::INACTIVE->value;
                $delivery->save();
            }

            $delivery                      = new $this->model;

            $delivery->stock_id            = $request->stock_id;
            $delivery->order_product_id    = $request->order_product_id;
            $delivery->customer_email      = $request->customer_email;
            $delivery->start_date          = $request->start_date;
            $delivery->end_date            = $request->end_date;
            $delivery->delivery_attachment_id = $this->upload->uploadImage($request->file('delivery_attachment'), 'product-delivery');
            $delivery->save();

            $orderProduct                   = $delivery->orderProduct;
            $orderProduct->purchase_price   = $request->purchase_price ?? $orderProduct->purchase_price;
            $orderProduct->save();

            DB::commit();

            if (\Request()->id != "") {

                return $this->responseWithSuccess(___('alert.successfully_renew'));
            }
            return $this->responseWithSuccess(___('alert.successfully_added'));
        } catch (\Throwable $th) {
            DB::rollback();
            return $this->responseWithError(___('alert.something_went_wrong'));
        }
    }

    public function update($request, $id)
    {
        try {

            $stock = ProductStock::find($request->stock_id);

            if (($stock->remainAssign() + 1)  == 0) {
                return $this->responseWithError(___('alert.stock not available'));
            }

            $delivery                      = $this->model::findOrFail($id);
            $delivery->stock_id            = $request->stock_id;
            $delivery->order_product_id    = $request->order_product_id;
            $delivery->customer_email      = $request->customer_email;
            $delivery->start_date          = $request->start_date;
            $delivery->end_date            = $request->end_date;
            $delivery->delivery_attachment_id = $this->upload->uploadImage($request->file('delivery_attachment'), 'product-delivery', [], $delivery->delivery_attachment_id);
            $delivery->save();

            $orderProduct                   = $delivery->orderProduct;
            $orderProduct->purchase_price   = $request->purchase_price ?? $orderProduct->purchase_price;
            $orderProduct->save();

            return $this->responseWithSuccess(___('alert.successfully_updated'));
        } catch (\Throwable $th) {
            return $this->responseWithError(___('alert.something_went_wrong'));
        }
    }


    public function delete($id)
    {
        try {
            $delivery  = $this->model::find($id);
            $delivery->delete();

            return $this->responseWithSuccess(___('alert.successfully_deleted'));
        } catch (\Throwable $th) {
            return $this->responseWithError(___('alert.something_went_wrong'));
        }
    }

    public function activeProducts($id, $delivery_id = null)
    {
        $currentDate = Carbon::now()->toDateString();

        return $this->model::where('stock_id', $id)
            ->when($delivery_id, function ($query) use ($delivery_id) {
                $query->where('id', '!=', $delivery_id); // Exclude the current delivery ID
            })
            // ->whereDate('start_date', '<=', $currentDate)
            ->whereDate('end_date', '>=', $currentDate)
            ->get();
    }

    public function remainAssign($stock, $delivery_id = null)
    {
        $active_products = $this->activeProducts($stock->id, $delivery_id);


        if ($stock->product->product_type == ProductType::OneToOne->value) {
            $max_limit = 1;
        } elseif ($stock->product->product_type == ProductType::SharedAccount->value) {
            $max_limit = 1000000;
        } elseif ($stock->product->product_type == ProductType::FamilyBasedProduct->value) {
            $max_limit = 5;
        }


        return $max_limit - $active_products->count();
    }
}
