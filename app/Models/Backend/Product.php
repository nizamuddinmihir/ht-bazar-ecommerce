<?php

namespace App\Models\Backend;

use App\Models\Cart;
use App\Models\Upload;
use App\Enums\ImageSize;
use App\Models\Backend\Order;
use App\Models\Backend\Category;
use App\Traits\CommonHelperTrait;
use App\Models\Backend\SubCategory;
use App\Models\Backend\ProductImage;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Product extends Model
{
    use HasFactory, CommonHelperTrait, SoftDeletes;

    protected $fillable = [
        'name',
        'permalink',
        'image',
        'gallery',
        'category_id',
        'sub_category_id',
        'quantity',
        'description',
        'selling_price',
        'discount_price',
        'position',
        'status',
        'meta_title',
        'meta_tags',
        'seo_keywords',
        'meta_description'
    ];

    protected $casts = [
        'gallery' => 'array', // JSON automatically converted to array
    ];

    public const IMAGE_SIZES = [
        'small'     => ImageSize::IMAGE_65x65,
        'medium'    => ImageSize::IMAGE_244x244,
        'large'     => [420, 420],
    ];

    public function image()
    {
        return $this->belongsTo(Upload::class, 'image_id', 'id');
    }

    public function ogImage()
    {
        return $this->belongsTo(Upload::class, 'og_image', 'id');
    }

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id', 'id')->withTrashed();
    }

    public function subCategory()
    {
        return $this->belongsTo(SubCategory::class, 'sub_category_id', 'id')->withTrashed();
    }

    public function orderProduct()
    {
        return $this->hasMany(OrderProduct::class, 'product_id', 'id')->withTrashed();
    }

    public function scopeByCategory($query, string $categorySlug)
    {
        return $query->whereHas('category', fn($q) => $q->where('slug', $categorySlug));
    }

    public function carts()
    {
        return $this->hasMany(Cart::class);
    }
    protected static function boot()
    {
        parent::boot();

        static::deleting(function ($product) {
            $product->carts()->delete();
        });
    }

    public function orders()
    {
        return $this->belongsToMany(
            Order::class,
            'order_products',
            'product_id',
            'order_id'
        )->withPivot(['quantity', 'price'])->withTimestamps();
    }

    public function images()
    {
        return $this->hasMany(ProductImage::class);
    }

    public function mainImage()
    {
        return $this->belongsTo(Upload::class, 'image_id');
    }
}
