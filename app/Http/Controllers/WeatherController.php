<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache; // Add the Cache facade

class WeatherController extends Controller
{
    public function index(Request $request)
    {
        $city = $request->input('city', 'Jakarta'); 
        $apiKey = env('OPENWEATHER_API_KEY');

        // Create a unique cache key based on the city name (e.g., "weather_jakarta")
        $cacheKey = 'weather_' . strtolower($city);

        // Cache::remember checks if 'weather_{city}' exists. 
        // If yes, it returns the cached data. 
        // If no, it runs the function, stores the result for 600 seconds (10 minutes), and returns it.
        $weatherData = Cache::remember($cacheKey, 600, function () use ($city, $apiKey) {
            
            $response = Http::get("https://api.openweathermap.org/data/2.5/weather", [
                'q' => $city,
                'appid' => $apiKey,
                'units' => 'metric'
            ]);

            // Only return the JSON if the request was successful
            if ($response->successful()) {
                return $response->json();
            }

            // Return null if there was an error (e.g., typo in city name)
            return null; 
        });

        // If weatherData is null, it means the API call failed or the city wasn't found
        if (!$weatherData) {
            $error = "City not found or API error.";
            
            // We clear the cache key here so we don't accidentally cache a "null" result for 10 minutes
            Cache::forget($cacheKey); 
            
            return view('weather', compact('error'));
        }

        return view('weather', compact('weatherData'));
    }
}