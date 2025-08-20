<?php

namespace App\Models;

use App\Enums\CustomerInquiryStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CustomerInquiry extends Model
{
    use HasFactory;

    protected $fillable = ['status',];

    protected $casts = ['status' => CustomerInquiryStatus::class];

    protected $appends = ['name'];

    public function getNameAttribute()
    {
        return $this->first_name . ' ' . $this->last_name;
    }

    public function getStatusBadgeAttribute()
    {
        $classes = [
            CustomerInquiryStatus::New->value       => 'info',
            CustomerInquiryStatus::Reviewed->value  => 'primary',
            CustomerInquiryStatus::Resolved->value  => 'success',
        ];

        $class = $classes[$this->status?->value] ?? 'warning';

        return "<span class='bullet-badge bullet-badge-{$class}'>" . ___("label.{$this->status?->name}") . "</span>";
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            $model->ip_address = $model->ip_address ?? request()->ip();
        });
    }
}
