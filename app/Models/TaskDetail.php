<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;

class TaskDetail extends Model
{
    use SoftDeletes, LogsActivity;

    protected $table = 'task_details';

    protected $fillable = [
        'create_date',
        'due_date',
        'task_details',
        'assigned_to',
        'task_type',
        'task_priority',
        'case_no',
        'case_title',
        'court',
        'client_mobile',
        'task_comments',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'create_date' => 'date',
            'due_date' => 'date',
        ];
    }

    /**
     * Guard against legacy '0000-00-00' dates turning into -0001-11-30.
     */
    protected function asDateTime($value)
    {
        if (is_string($value) && str_starts_with($value, '0000-00-00')) {
            return null;
        }

        return parent::asDateTime($value);
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(ClientDetail::class, 'client_mobile', 'mobile');
    }

    public function caseDetail(): BelongsTo
    {
        return $this->belongsTo(CaseDetail::class, 'case_no', 'case_no');
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['due_date', 'task_type', 'task_priority', 'case_no', 'status'])
            ->logOnlyDirty();
    }
}
