<?php

namespace App\Models;

use App\Enums\Gender;
use App\Enums\Status;
use App\Enums\UserStatus;
use App\Models\Backend\Order;
use App\Traits\CommonHelperTrait;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Activitylog\LogOptions;
use Illuminate\Notifications\Notifiable;
use Spatie\Activitylog\Traits\LogsActivity;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, LogsActivity, CommonHelperTrait, Notifiable, SoftDeletes;

    protected $fillable = ['name', 'email', 'phone', 'password',];

    protected $hidden = ['password', 'remember_token', 'two_factor_recovery_codes', 'two_factor_secret',];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'permissions'       => 'array',
        'status'            => UserStatus::class,
        'gender'            => Gender::class
    ];

    protected $appends = ['profile_photo_url',];

    /**
     * Activity Log
     */
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->useLogName('User')->logOnly(['name', 'email'])->setDescriptionForEvent(fn(string $eventName) => "{$eventName}");
    }

    public function role()
    {
        return $this->belongsTo(Role::class, 'role_id', 'id');
    }

    public function image()
    {
        return $this->belongsTo(Upload::class, 'image_id', 'id');
    }

    public function nid()
    {
        return $this->belongsTo(Upload::class, 'nid', 'id');
    }

    public function orders()
    {
        return $this->hasMany(Order::class, 'customer_id', 'id');
    }

    public function getProfilePhotoUrlAttribute()
    {
        return '';
    }



    public function getPolicyConsentBadgeAttribute()
    {
        $status = match ($this->accept_policies) {
            1       => 'Accepted',
            0       => 'Declined',
            default => 'Not Asked',
        };

        $class = match ($this->accept_policies) {
            1       => 'success',
            0       => 'danger',
            default => 'warning',
        };

        return "<span class='bullet-badge bullet-badge-{$class}'>" . ___("label.{$status}") . "</span>";
    }
}
