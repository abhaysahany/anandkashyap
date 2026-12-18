<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;

class PaymentDetail extends Model
{
    use SoftDeletes, LogsActivity;

    protected $table = 'payment_details';

    protected $fillable = [
        'receipt_no',
        'date',
        'client_mobile',
        'client_name',
        'case_title',
        'comment',
        'amount_fee',
        'amount_received',
        'receiving_mode',
        'paid_by',
        'entry_type',
    ];

    protected function casts(): array
    {
        return [
            'date' => 'date',
            'amount_fee' => 'decimal:2',
            'amount_received' => 'decimal:2',
        ];
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(ClientDetail::class, 'client_mobile', 'mobile');
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['receipt_no', 'client_mobile', 'amount_fee', 'amount_received', 'entry_type'])
            ->logOnlyDirty();
    }
}
