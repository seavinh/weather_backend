<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
class WeatherRecord extends Model
{
    protected $fillable = [
        'city_id', 'temperature', 'humidity',
        'wind_speed', 'weather_condition', 'forecast_date'
    ];

    public function city()
    {
        return $this->belongsTo(Cities::class);
    }
}

