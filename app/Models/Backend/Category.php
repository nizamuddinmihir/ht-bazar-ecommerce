<?php

namespace App\Models\Backend;

use App\Enums\Status;
use App\Models\Upload;
use App\Traits\CommonHelperTrait;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Category extends Model
{
    use HasFactory, CommonHelperTrait, SoftDeletes;

    protected $casts = [
        'status' => Status::class,
    ];


    public function image()
    {
        return $this->belongsTo(Upload::class, 'image_id', 'id');
    }

    public function subCategories()
    {
        return $this->hasMany(SubCategory::class, 'category_id', 'id');
    }

    
}
