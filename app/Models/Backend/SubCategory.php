<?php

namespace App\Models\Backend;

use App\Enums\Status;
use App\Traits\CommonHelperTrait;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class SubCategory extends Model
{
    use HasFactory, CommonHelperTrait, SoftDeletes;

    protected $casts = [
        'status' => Status::class,
    ];

    public function Category(){
        return $this->belongsTo(Category::class,'category_id','id')->withTrashed();
    }
}
