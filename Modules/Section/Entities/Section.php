<?php

namespace Modules\Section\Entities;

use App\Models\Upload;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Section extends Model
{
    use HasFactory;

    protected $fillable = ['type', 'key', 'value'];

    public function upload()
    {
        return $this->belongsTo(Upload::class, 'value', 'id');
    }
}
