<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CaseStage extends Model
{
    protected $table = 'case_stage';

    protected $fillable = ['case_type', 'case_stage'];
}
