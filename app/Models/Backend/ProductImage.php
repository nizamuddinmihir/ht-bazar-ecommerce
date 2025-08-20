<?php

namespace App\Models\Backend;

use App\Models\Upload;
use Illuminate\Database\Eloquent\Model;

class ProductImage extends Model
{
    protected $fillable = ['product_id', 'upload_id'];

    public function upload()
    {
        return $this->belongsTo(Upload::class, 'upload_id');
    }
}
