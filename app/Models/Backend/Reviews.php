<?php

namespace App\Models\Backend;

use App\Models\User;
use App\Enums\Status;
use App\Models\Upload;
use App\Enums\ReviewRating;
use App\Traits\CommonHelperTrait;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Reviews extends Model
{
    use HasFactory, CommonHelperTrait;

    protected $casts = [
        'status' => Status::class,
        'rating' => ReviewRating::class,
    ];

    public function image()
    {
        return $this->belongsTo(Upload::class, 'file_id', 'id');
    }
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }
}
