<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class MapController extends Controller
{
    public function index()
    {
        return view('map');
    }
    public function getWeather($city)
    {
        $response = Http::get('https://api.openweathermap.org/data/2.5/weather', [
            'q' => $city,
            'units' => 'metric',
            'lang' => 'nl',
            'appid' => config('services.weather.api_key'),
        ]);

        return $response->json();
    }
}
