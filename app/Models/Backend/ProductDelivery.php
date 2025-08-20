<?php

namespace App\Models\Backend;

use Carbon\Carbon;
use App\Models\Backend\OrderProduct;
use App\Models\Backend\ProductStock;
use App\Models\Upload;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ProductDelivery extends Model
{
    use HasFactory;

    public function productStock()
    {
        return $this->belongsTo(ProductStock::class, 'stock_id', 'id');
    }

    public function orderProduct()
    {
        return $this->belongsTo(OrderProduct::class, 'order_product_id', 'id');
    }

    public function attachment()
    {
        return $this->belongsTo(Upload::class, 'delivery_attachment_id', 'id');
    }

    public function getStatusButtonAttribute()
    {
        $endDate = Carbon::parse($this->end_date, 'Asia/Dhaka')->endOfDay(); // End of the stored day
        $now = Carbon::now('Asia/Dhaka'); // Current date/time in Bangladesh

        if ($now->greaterThan($endDate)) { // Check if the current time is past the end of the day
            return "<span class='bullet-badge bullet-badge-danger'>" . ___("label.expired") . "</span>";
        } else {
            return "<span class='bullet-badge bullet-badge-success'>" . ___("label.active") . "</span>";
        }

    }

    public function getIsActiveAttribute()
    {

        $endDate = Carbon::parse($this->end_date, 'Asia/Dhaka')->endOfDay(); // End of the stored day
        $now = Carbon::now('Asia/Dhaka'); // Current date/time in Bangladesh

        if ($now->greaterThan($endDate)) { // Check if the current time is past the end of the day
            return false;
        } else {
            return true;
        }

    }


}
