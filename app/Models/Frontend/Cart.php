<?php

namespace App\Models\Frontend;

use App\Models\Upload;
use App\Models\Backend\Product;
use App\Traits\CommonHelperTrait;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Cart extends Model
{
    use HasFactory, CommonHelperTrait;

    protected $fillable = [
        'user_id',
        'session_id',
        'product_id',
        'quantity',
        'price',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id', 'id');
    }

    public function image()
    {
        return $this->belongsTo(Upload::class, 'image_id', 'id');
    }
}
