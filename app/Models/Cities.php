<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cities extends Model
{
    protected $fillable = [
        'name',
        'country',
        'lat',
        'lon'
    ];

    public function weatherRecords()
    {
        return $this->hasMany(WeatherRecord::class, 'city_id');
    }
}