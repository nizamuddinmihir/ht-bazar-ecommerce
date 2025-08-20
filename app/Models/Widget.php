<?php

namespace App\Models;

use App\Enums\Status;
use App\Enums\WidgetType;
use App\Traits\CommonHelperTrait;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Widget extends Model
{
    use HasFactory;

    use HasFactory, CommonHelperTrait;

    protected $casts = [
        'status'    => Status::class,
        'type'      => WidgetType::class,
        'data'      => 'array',
        'settings'  => 'array',
    ];
}
