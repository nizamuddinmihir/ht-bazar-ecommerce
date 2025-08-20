<?php

namespace App\Models\Backend;

use App\Models\User;
use App\Enums\Status;
use App\Traits\CommonHelperTrait;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class SlidingNotice extends Model
{
    use HasFactory, CommonHelperTrait;

    protected $casts = [
        'status' => Status::class,
    ];

    public function customer()
    {
        return $this->belongsTo(User::class, 'customer_id', 'id');
    }

    
}
