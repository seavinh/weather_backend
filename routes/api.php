<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\RegisterController;
use App\Http\Controllers\API\BlogController;
use App\Http\Controllers\API\WeatherController;
use App\Http\Controllers\API\CitieController;
use App\Http\Middleware\EnsureTokenIsValid;
Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::post('/register', [RegisterController::class, 'register']);
Route::post('/login', [RegisterController::class, 'login'])->middleware(EnsureTokenIsValid::class);
Route::get('/blog',[BlogController::class,'index']);
Route::post('/blog', [BlogController::class, 'store'])->middleware(EnsureTokenIsValid::class);
Route::post('weather/fetch', [WeatherController::class, 'fetchAndStore']);
Route::get('/weather',[WeatherController::class,'index']);
Route::post('/weather/forecast', [WeatherController::class, 'forecast']);
Route::get('/cities',[CitieController::class,'index']);
Route::post('/cities',[CitieController::class, 'store'])->middleware(EnsureTokenIsValid::class);
Route::post('/weather', [WeatherController::class, 'store'])->middleware(EnsureTokenIsValid::class);
Route::get('/weather/{id}', [WeatherController::class, 'show'])->middleware(EnsureTokenIsValid::class);
Route::put('/weather/{id}', [WeatherController::class, 'update'])->middleware(EnsureTokenIsValid::class);
Route::delete('/weather/{id}', [WeatherController::class, 'destroy'])->middleware(EnsureTokenIsValid::class);
Route::get('/cities/{id}', [CitieController::class, 'show'])->middleware(EnsureTokenIsValid::class);
Route::put('/cities/{id}', [CitieController::class, 'update'])->middleware(EnsureTokenIsValid::class);
Route::delete('/cities/{id}', [CitieController::class, 'destroy']);
Route::get('/blog/{id}', [BlogController::class, 'show'])->middleware(EnsureTokenIsValid::class);
Route::put('/blog/{id}', [BlogController::class, 'update'])->middleware(EnsureTokenIsValid::class);
Route::delete('/blog/{id}', [BlogController::class, 'destroy'])->middleware(EnsureTokenIsValid::class);
