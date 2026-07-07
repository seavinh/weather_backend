<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class WeatherService
{
    protected $apiKey;
    protected $baseUrl = 'https://api.openweathermap.org/data/2.5';

    public function __construct()
    {
        $this->apiKey = env('WEATHER_API_KEY');
    }

    // Get current weather by city name
    public function getCurrentWeather($city)
    {
        $response = Http::get("{$this->baseUrl}/weather", [
            'q'     => $city,
            'appid' => $this->apiKey,
            'units' => 'metric'
        ]);

        return $response->json();
    }

    // Get current weather by coordinates
    public function getCurrentWeatherByCoords($lat, $lon)
    {
        $response = Http::get("{$this->baseUrl}/weather", [
            'lat'   => $lat,
            'lon'   => $lon,
            'appid' => $this->apiKey,
            'units' => 'metric'
        ]);

        return $response->json();
    }

    // Get forecast by city name
    public function getForecast($city)
    {
        $response = Http::get("{$this->baseUrl}/forecast", [
            'q'     => $city,
            'appid' => $this->apiKey,
            'units' => 'metric'
        ]);

        return $response->json();
    }

    // Get forecast by coordinates
    public function getForecastByCoords($lat, $lon)
    {
        $response = Http::get("{$this->baseUrl}/forecast", [
            'lat'   => $lat,
            'lon'   => $lon,
            'appid' => $this->apiKey,
            'units' => 'metric'
        ]);

        return $response->json();
    }
}