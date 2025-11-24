<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EarthquakeController;

Route::get('/fetch-earthquakes', [EarthquakeController::class, 'fetchFromUSGS']);
Route::get('/earthquakes', [EarthquakeController::class, 'getEarthquakes']);