<?php

namespace App\Models\Backend;

use App\Models\User;
use App\Models\Backend\Product;
use App\Traits\CommonHelperTrait;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Order extends Model
{
    use HasFactory, CommonHelperTrait, SoftDeletes;

    protected $fillable = [
        'customer_id',
        'total_price',
        'ordered_at',
        'payment_method',
        'order_notes',
        'name',
        'email',
        'phone',
        'address',
        'city',
        'postal_code',
        'bkash_number',
        'rocket_number',
        'transaction_id',
        'order_code',
        'sales_by',
        'status',
    ];

    protected $casts = [
        'total_price' => 'decimal:2', // ensures 2 decimal places
        'ordered_at'  => 'datetime',
    ];

    protected $appends = ['total_discount', 'date'];

    /**
     * Customer relation
     */
    public function customer()
    {
        return $this->belongsTo(User::class, 'customer_id', 'id')->withTrashed();
    }

    /**
     * One-to-Many relation for order_products pivot table
     */
    public function orderProducts()
    {
        return $this->hasMany(OrderProduct::class, 'order_id', 'id');
    }

    /**
     * Many-to-Many relation with Product model
     */
    public function products()
    {
        return $this->belongsToMany(
            Product::class,          // related model
            'order_products',        // pivot table
            'order_id',              // foreign key on pivot table
            'product_id'             // related key on pivot table
        )->withPivot(['quantity', 'price'])->withTimestamps();
    }

    /**
     * Accessor for order date
     */
    public function getDateAttribute()
    {
        return $this->ordered_at ? $this->ordered_at->format('d-m-Y') : null;
    }

    /**
     * Optional: calculate total discount
     */
    public function getTotalDiscountAttribute()
    {
        return $this->orderProducts->sum(function ($item) {
            $originalPrice = $item->product->selling_price ?? 0;
            $discountedPrice = $item->price ?? $originalPrice;
            return ($originalPrice - $discountedPrice) * $item->quantity;
        });
    }
}
