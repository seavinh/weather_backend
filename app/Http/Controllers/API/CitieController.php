<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Cities;
use Illuminate\Http\Request;

class CitieController extends Controller
{
    // Get all cities
    public function index()
    {
        $cities = Cities::all();
        return response()->json([
            'success' => true,
            'data'    => $cities
        ], 200);
    }

    // Store new city
    public function store(Request $request)
    {
        $request->validate([
            'name'    => 'required|string|max:255',
            'country' => 'required|string|max:255',
            'lat'     => 'nullable|numeric',
            'lon'     => 'nullable|numeric',
        ]);

        $city = Cities::create($request->all());

        return response()->json([
            'success' => true,
            'message' => 'City created successfully',
            'data'    => $city
        ], 201);
    }

    // Show single city
    public function show($id)
    {
        $city = Cities::find($id);

        if (!$city) {
            return response()->json([
                'success' => false,
                'message' => 'City not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data'    => $city
        ], 200);
    }

    // Update city
    public function update(Request $request, $id)
    {
        $city = Cities::find($id);

        if (!$city) {
            return response()->json([
                'success' => false,
                'message' => 'City not found'
            ], 404);
        }

        $request->validate([
            'name'    => 'sometimes|string|max:255',
            'country' => 'sometimes|string|max:255',
            'lat'     => 'nullable|numeric',
            'lon'     => 'nullable|numeric',
        ]);

        $city->update($request->all());

        return response()->json([
            'success' => true,
            'message' => 'City updated successfully',
            'data'    => $city
        ], 200);
    }

    // Delete city
    public function destroy($id)
    {
        $city = Cities::find($id);

        if (!$city) {
            return response()->json([
                'success' => false,
                'message' => 'City not found'
            ], 404);
        }

        $city->delete();

        return response()->json([
            'success' => true,
            'message' => 'City deleted successfully'
        ], 200);
    }

    // Get city with weather records
    public function weatherRecords($id)
    {
        $city = Cities::with('weatherRecords')->find($id);

        if (!$city) {
            return response()->json([
                'success' => false,
                'message' => 'City not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data'    => $city
        ], 200);
    }
}