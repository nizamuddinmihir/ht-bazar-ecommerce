<?php

namespace App\Traits;

use App\Mail\Signup;
use App\Enums\Status;
use App\Enums\UserStatus;
use App\Enums\OrderStatus;
use App\Enums\ProductType;
use Illuminate\Support\Facades\Mail;

trait CommonHelperTrait
{
    public function scopeActive($query)
    {
        return $query->where('status', Status::ACTIVE);
    }

    public function getMyStatusAttribute()
    {
        $classes = [
            Status::ACTIVE->value   => 'success',
            Status::INACTIVE->value => 'danger',
        ];

        $class = $classes[$this->status?->value] ?? 'warning';

        return "<span class='bullet-badge  bullet-badge-{$class}'>" . ___("label.{$this->status?->name}") . "</span>";
    }

    public function getMyUserStatusAttribute()
    {
        $classes = [
            UserStatus::ACTIVE->value       => 'success',
            UserStatus::INACTIVE->value     => 'warning',
            UserStatus::SUSPENDED->value    => 'danger',
        ];

        $class = $classes[$this->status?->value] ?? 'warning';

        return "<span class='bullet-badge  bullet-badge-{$class}'>" . ___("label.{$this->status?->name}") . "</span>";
    }


    public function getMyProductStatusAttribute()
    {
        if ($this->status == Status::ACTIVE->value) { // Use ->value if Status is an enum
            $class =  "<span class='bullet-badge  bullet-badge-success'>" . ___('label.published') . "</span>";
        } else {
            $class =  "<span class='bullet-badge  bullet-badge-warning'>" . ___('label.draft') . "</span>";
        }
        return $class;
    }
    public function getMyProductSaleStatusAttribute()
    {
        // if current time is less than discount_time_upto then it is on sale
        $class = '';
        if ($this->discount_time_upto != "" && \Carbon\Carbon::create($this->discount_time_upto) >= \Carbon\Carbon::now()) {
            $class =  "<span class='bullet-badge  bullet-badge-success'>" . ___("label.Sale") . "</span>";
        }


        return $class;
    }

    public function getMyProductStockStatusAttribute()
    {
        // if current time is less than discount_time_upto then it is on sale
        $class = '';
        if ($this->quantity == 0 || $this->quantity == null) {
            $class =  "<span class='badge-one bg-danger'>" . ___("label.out of stock") . "</span>";
        }


        return $class;
    }

    public function getMyProductTypeAttribute()
    {
        $classes = [
            ProductType::OneToOne->value            => 'success',
            ProductType::SharedAccount->value       => 'info',
            ProductType::FamilyBasedProduct->value  => 'warning',
        ];

        $class = $classes[$this->product_type?->value] ?? 'danger';

        return "<span class='bullet-badge  bullet-badge-{$class}'>" . ___("label.{$this->product_type?->name}") . "</span>";
    }


    public function getStatusBadgeAttribute(): string
    {
        $classes = [
            OrderStatus::Pending->value    => 'warning',
            OrderStatus::Hold->value       => 'info',
            OrderStatus::Processing->value => 'primary',
            OrderStatus::Cancelled->value  => 'danger',
            OrderStatus::Refunded->value   => 'danger',
            OrderStatus::Delivered->value  => 'success',
        ];

        $class = $classes[$this->status] ?? 'dark';


        return "<span class='bullet-badge  bullet-badge-{$class}'>" . ___("label.{$this->status}") . "</span>";
    }
}
