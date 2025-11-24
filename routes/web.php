<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\EarthquakeController;

Route::get('/', function () {
    return view('welcome');
});


Route::get('/fetch-earthquakes', [EarthquakeController::class, 'fetchFromUSGS']);
Route::get('/earthquakes', [EarthquakeController::class, 'getEarthquakes']);