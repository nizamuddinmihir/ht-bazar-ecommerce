<?php

namespace App\Models\Backend;

use App\Enums\OrderStatus;
use App\Traits\CommonHelperTrait;
use App\Models\Backend\ProductDelivery;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class OrderProduct extends Model
{
    use HasFactory, CommonHelperTrait, SoftDeletes;

    protected $appends = ['price_before_discount'];

    protected $casts = [
        'status' => OrderStatus::class,
        'asking_information' => 'array'
    ];

    public function order()
    {
        return $this->belongsTo(Order::class, 'order_id', 'id');
    }

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id', 'id')->withTrashed();
    }

    public function productDelivery()
    {
        return $this->hasOne(ProductDelivery::class, 'order_product_id', 'id');
    }

    public function productDeliveries()
    {
        return $this->hasMany(ProductDelivery::class, 'order_product_id', 'id');
    }


    public function getPriceBeforeDiscountAttribute()
    {
        return $this->price + $this->discount;
    }

    public function getStatusBadgeAttribute()
    {
        $classes = [
            OrderStatus::Delivered->value   => 'success',
            OrderStatus::Cancelled->value    => 'danger',
            OrderStatus::Hold->value        => 'warning',
            OrderStatus::Processing->value  => 'light',
            OrderStatus::Refunded->value    => 'info',
        ];

        $class = $classes[$this->status?->value] ?? 'warning';

        return "<span class='bullet-badge bullet-badge-{$class}'>" . ___("label.{$this->status?->name}") . "</span>";
    }
}
