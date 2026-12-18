<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;

class UserDetail extends Authenticatable
{
    use HasApiTokens, Notifiable, SoftDeletes, LogsActivity;

    protected $table = 'user_details';

    protected $fillable = [
        'user_name',
        'email',
        'mobile',
        'password',
        'status',
        'department',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    public function isActive(): bool
    {
        return $this->status === 'Active';
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['user_name', 'email', 'mobile', 'status', 'department'])
            ->logOnlyDirty();
    }
}
