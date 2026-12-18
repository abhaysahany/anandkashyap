<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;

class CaseDetail extends Model
{
    use SoftDeletes, LogsActivity;

    protected $table = 'case_details';

    protected $fillable = [
        'file_no',
        'title',
        'client_mobile',
        'client_name',
        'case_date',
        'court_name',
        'case_no',
        'case_type',
        'stage',
        'police_station',
        'sections',
        'act',
        'description',
        'case_status',
    ];

    protected function casts(): array
    {
        return [
            'case_date' => 'date',
        ];
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(ClientDetail::class, 'client_mobile', 'mobile');
    }

    public function tasks(): HasMany
    {
        return $this->hasMany(TaskDetail::class, 'case_no', 'case_no');
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['file_no', 'title', 'case_no', 'case_type', 'stage', 'case_status'])
            ->logOnlyDirty();
    }
}
