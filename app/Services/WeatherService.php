<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;

class WeatherService
{
    protected $weatherUrl;
    protected $airQualityUrl;

    public function __construct()
    {
        $this->weatherUrl = config('services.weather.url');

        $this->airQualityUrl = config('services.air_quality.url');
    }

    /*
    |--------------------------------------------------------------------------
    | Current Weather + Forecast
    |--------------------------------------------------------------------------
    */

    public function getWeather($lat, $lon)
    {
        return Cache::remember(

            "weather_{$lat}_{$lon}",

            600,

            function () use ($lat, $lon) {

                $response = Http::get(

                    $this->weatherUrl,

                    [

                        'latitude' => $lat,

                        'longitude' => $lon,

                        'current' => implode(',', [

                            'temperature_2m',
                            'relative_humidity_2m',
                            'apparent_temperature',
                            'wind_speed_10m',
                            'wind_direction_10m',
                            'cloud_cover',
                            'rain',
                            'surface_pressure',

                        ]),

                        'hourly' => implode(',', [

                            'temperature_2m',
                            'relative_humidity_2m',
                            'rain',
                            'precipitation_probability',
                            'apparent_temperature',

                        ]),

                        'daily' => implode(',', [

                            'weather_code',
                            'temperature_2m_max',
                            'temperature_2m_min',
                            'sunrise',
                            'sunset',
                            'uv_index_max',

                        ]),

                        'forecast_days' => 7,

                        'timezone' => 'auto',

                    ]

                );

                if ($response->successful()) {

                    return $response->json();
                }

                return [

                    'error' => 'Unable to fetch weather data'

                ];
            }
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Air Quality
    |--------------------------------------------------------------------------
    */

    public function getAirQuality($lat, $lon)
    {
        return Cache::remember(

            "air_quality_{$lat}_{$lon}",

            600,

            function () use ($lat, $lon) {

                $response = Http::get(

                    $this->airQualityUrl,

                    [

                        'latitude' => $lat,

                        'longitude' => $lon,

                        'hourly' => implode(',', [

                            'pm10',
                            'pm2_5',
                            'carbon_monoxide',
                            'nitrogen_dioxide',
                            'sulphur_dioxide',
                            'ozone',
                            'us_aqi',

                        ]),

                        'timezone' => 'auto',

                    ]

                );

                if ($response->successful()) {

                    return $response->json();
                }

                return [

                    'error' => 'Unable to fetch air quality data'

                ];
            }
        );
    }
}