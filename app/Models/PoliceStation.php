<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PoliceStation extends Model
{
    protected $table = 'police_station';

    protected $fillable = ['station_name', 'city'];
}
