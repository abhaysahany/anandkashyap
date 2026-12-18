<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;

class ClientDetail extends Authenticatable
{
    use HasApiTokens, Notifiable, SoftDeletes, LogsActivity;

    protected $table = 'client_details';

    protected $fillable = [
        'name',
        'email',
        'mobile',
        'relation',
        'relation_name',
        'address',
        'image',
        'password',
        'status',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    public function isActive(): bool
    {
        return $this->status === 'Active';
    }

    public function cases(): HasMany
    {
        return $this->hasMany(CaseDetail::class, 'client_mobile', 'mobile');
    }

    public function tasks(): HasMany
    {
        return $this->hasMany(TaskDetail::class, 'client_mobile', 'mobile');
    }

    public function payments(): HasMany
    {
        return $this->hasMany(PaymentDetail::class, 'client_mobile', 'mobile');
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['name', 'email', 'mobile', 'status'])
            ->logOnlyDirty();
    }
}
