<?php

namespace App\Models;

use App\Models\Backend\ProductImage;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Upload extends Model
{
    use HasFactory;

    public function productImages()
    {
        return $this->hasMany(ProductImage::class, 'upload_id');
    }
}
