<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\WeatherRecord;
use App\Models\Cities;
use App\Services\WeatherService;
use Illuminate\Http\Request;

class WeatherController extends Controller
{
    protected $weatherService;

    public function __construct(WeatherService $weatherService)
    {
        $this->weatherService = $weatherService;
    }

    // Get all weather records
    public function index()
    {
        $records = WeatherRecord::with('city')->get();
        return response()->json([
            'success' => true,
            'data' => $records
        ], 200);
    }

    // Store new weather record
    public function store(Request $request)
    {
        $request->validate([
            'city_id'           => 'required|exists:cities,id',
            'temperature'       => 'required|numeric',
            'humidity'          => 'required|numeric',
            'wind_speed'        => 'required|numeric',
            'weather_condition' => 'required|string',
            'forecast_date'     => 'required|date',
        ]);

        $record = WeatherRecord::create($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Weather record created successfully',
            'data'    => $record
        ], 201);
    }

    // Show single weather record
    public function show($id)
    {
        $record = WeatherRecord::with('city')->find($id);

        if (!$record) {
            return response()->json([
                'success' => false,
                'message' => 'Record not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data'    => $record
        ], 200);
    }

    // Update weather record
    public function update(Request $request, $id)
    {
        $record = WeatherRecord::find($id);

        if (!$record) {
            return response()->json([
                'success' => false,
                'message' => 'Record not found'
            ], 404);
        }

        $request->validate([
            'city_id'           => 'sometimes|exists:cities,id',
            'temperature'       => 'sometimes|numeric',
            'humidity'          => 'sometimes|numeric',
            'wind_speed'        => 'sometimes|numeric',
            'weather_condition' => 'sometimes|string',
            'forecast_date'     => 'sometimes|date',
        ]);

        $record->update($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Weather record updated successfully',
            'data'    => $record
        ], 200);
    }

    // Delete weather record
    public function destroy($id)
    {
        $record = WeatherRecord::find($id);

        if (!$record) {
            return response()->json([
                'success' => false,
                'message' => 'Record not found'
            ], 404);
        }

        $record->delete();

        return response()->json([
            'success' => true,
            'message' => 'Weather record deleted successfully'
        ], 200);
    }

    // Fetch from OpenWeatherMap and save to DB
    public function fetchAndStore(Request $request)
    {
        $request->validate([
            'city_id'   => 'required_without:city_name|exists:cities,id',
            'city_name' => 'required_without:city_id|string',
        ]);

        // Find city in DB
        $city = $request->city_id
            ? Cities::find($request->city_id)
            : Cities::where('name', $request->city_name)->first();

        if (!$city) {
            return response()->json([
                'success' => false,
                'message' => 'City not found in database'
            ], 404);
        }

        // Call OpenWeatherMap API using coordinates for better accuracy
        $data = $this->weatherService->getCurrentWeatherByCoords($city->lat, $city->lon);

        if (isset($data['cod']) && $data['cod'] != 200) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch from OpenWeatherMap: ' . ($data['message'] ?? 'Unknown error'),
            ], 400);
        }

        // Get the latest weather record for this city to check for changes
        $latestRecord = WeatherRecord::where('city_id', $city->id)
            ->orderBy('id', 'desc')
            ->first();

        if ($latestRecord &&
            (float)$latestRecord->temperature == (float)$data['main']['temp'] &&
            (float)$latestRecord->humidity == (float)$data['main']['humidity'] &&
            (float)$latestRecord->wind_speed == (float)$data['wind']['speed'] &&
            $latestRecord->weather_condition == $data['weather'][0]['description']
        ) {
            return response()->json([
                'success' => true,
                'message' => 'Weather is already up to date. No new record saved.',
                'data'    => $latestRecord
            ], 200);
        }

        // Save to DB if there is any change
        $record = WeatherRecord::create([
            'city_id'           => $city->id,
            'temperature'       => $data['main']['temp'],
            'humidity'          => $data['main']['humidity'],
            'wind_speed'        => $data['wind']['speed'],
            'weather_condition' => $data['weather'][0]['description'],
            'forecast_date'     => now()->toDateString(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Weather data fetched and saved successfully',
            'data'    => $record
        ], 201);
    }

    // Get forecast from OpenWeatherMap
    public function forecast(Request $request)
    {
        $request->validate([
            'city_id'   => 'required_without:city_name|exists:cities,id',
            'city_name' => 'required_without:city_id|string',
        ]);

        $city = $request->city_id
            ? Cities::find($request->city_id)
            : Cities::where('name', $request->city_name)->first();

        if (!$city) {
            return response()->json([
                'success' => false,
                'message' => 'City not found'
            ], 404);
        }

        $data = $this->weatherService->getForecastByCoords($city->lat, $city->lon);

        if (isset($data['cod']) && $data['cod'] != 200) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch forecast: ' . ($data['message'] ?? 'Unknown error'),
            ], 400);
        }

        return response()->json([
            'success' => true,
            'data' => $data
        ], 200);
    }
}