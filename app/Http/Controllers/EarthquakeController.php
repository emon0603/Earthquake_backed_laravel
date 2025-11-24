<?php

namespace App\Http\Controllers;

use App\Models\Earthquake;
use Illuminate\Support\Facades\Http;

class EarthquakeController extends Controller
{
   public function fetchFromUSGS()
{
    $url = "https://earthquake.usgs.gov/earthquakes/feed/v1.0/summary/all_day.geojson";

    $response = Http::get($url);
    $data = $response->json();

    foreach ($data['features'] as $row) {
        $mag = $row['properties']['mag'];
        $place = $row['properties']['place'];
        $time = $row['properties']['time'];
        $eventUrl = $row['properties']['url'];
        $latitude = $row['geometry']['coordinates'][1];
        $longitude = $row['geometry']['coordinates'][0];
        $depth = $row['geometry']['coordinates'][2];

        // ➤ updateOrCreate ব্যবহার
        Earthquake::updateOrCreate(
            ['quake_time' => $time], // Unique column check
            [
                'mag'        => $mag,
                'place'      => $place,
                'url'        => $eventUrl,
                'latitude'   => $latitude,
                'longitude'  => $longitude,
                'depth'      => $depth,
            ]
        );
    }

    return response()->json([
        'status' => 'success',
        'message' => 'Earthquake data imported/updated successfully!'
    ]);
}

    // ➤ Server থেকে ডেটা আপনার অ্যাপে পাঠানো
    public function getEarthquakes()
{
    // Pagination: 20 items per page
    $earthquakes = Earthquake::orderBy('id', 'desc')->paginate(20);

    return response()->json($earthquakes);
}

}
