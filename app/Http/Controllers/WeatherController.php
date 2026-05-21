<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\WeatherService;

class WeatherController extends Controller
{
    protected $weatherService;

    public function __construct(
        WeatherService $weatherService
    ) {
        $this->weatherService = $weatherService;
    }

    /*
    |--------------------------------------------------------------------------
    | Weather Page
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        return view('dashboard.weather.index');
    }

    /*
    |--------------------------------------------------------------------------
    | Fetch Weather API
    |--------------------------------------------------------------------------
    */

    public function getWeather(Request $request)
    {
        $request->validate([

            'lat' => 'required',

            'lon' => 'required',

        ]);

        $lat = $request->lat;
        $lon = $request->lon;

        /*
        |--------------------------------------------------------------------------
        | WEATHER
        |--------------------------------------------------------------------------
        */

        $weather = $this->weatherService
            ->getWeather($lat, $lon);

        /*
        |--------------------------------------------------------------------------
        | AIR QUALITY
        |--------------------------------------------------------------------------
        */

        $airQuality = $this->weatherService
            ->getAirQuality($lat, $lon);

        /*
        |--------------------------------------------------------------------------
        | RETURN JSON
        |--------------------------------------------------------------------------
        */

        return response()->json([

            'weather' => $weather,

            'air_quality' => $airQuality,

        ]);
    }
}