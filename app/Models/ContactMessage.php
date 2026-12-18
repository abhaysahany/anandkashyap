<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ContactMessage extends Model
{
    use SoftDeletes;

    protected $table = 'contact_us';

    protected $fillable = ['date', 'name', 'mobile', 'subject', 'area', 'msg', 'status'];

    protected function casts(): array
    {
        return [
            'date' => 'date',
        ];
    }
}
