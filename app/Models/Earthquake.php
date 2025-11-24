<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Earthquake extends Model
{
    protected $fillable = [
        'mag',
        'place',
        'quake_time',
        'url',
        'latitude',
        'longitude',
        'depth',
    ];
}

