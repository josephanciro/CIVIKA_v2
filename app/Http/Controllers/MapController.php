<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Request;

class MapController extends Controller
{
    public function index()
    {
        // Keep this user's existing project visibility and permission rules.
        $projects = auth()->user()->visibleProjects()->get();

        return view('map.index', [
            'projects' => $projects,
        ]);
    }

    public function reverseGeocode(Request $request)
    {
        $validated = $request->validate([
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
        ]);

        // Five decimal places are sufficient for a project pin and let repeated
        // lookups reuse cached results instead of repeatedly calling Nominatim.
        $latitude = round((float) $validated['latitude'], 5);
        $longitude = round((float) $validated['longitude'], 5);
        $cacheKey = 'civika:nominatim:'.sha1($latitude.','.$longitude);

        $place = Cache::get($cacheKey);
        if ($place !== null) {
            return response()->json($place);
        }

        // Nominatim's public server allows at most one request per second for
        // the whole application. Cache::add is atomic for supported stores.
        if (! Cache::add('civika:nominatim:last-request', true, now()->addSecond())) {
            return response()->json([
                'message' => 'Please wait a moment before looking up another map point.',
            ], 429)->header('Retry-After', '1');
        }

        $baseUrl = rtrim(config('services.nominatim.url', 'https://nominatim.openstreetmap.org'), '/');
        $response = Http::withHeaders([
            'User-Agent' => 'Civika/1.0 (project location lookup)',
            'Accept-Language' => 'en',
        ])->timeout(8)->get($baseUrl.'/reverse', [
            'format' => 'jsonv2',
            'lat' => $latitude,
            'lon' => $longitude,
            'zoom' => 18,
            'addressdetails' => 1,
        ]);

        if (! $response->successful()) {
            return response()->json([
                'message' => 'Place lookup is temporarily unavailable.',
            ], 503);
        }

        $result = $response->json();
        if (! is_array($result) || empty($result['display_name'])) {
            return response()->json([
                'message' => 'No place details were found for this point.',
            ], 404);
        }

        $place = [
            'display_name' => $result['display_name'],
            'address' => $result['address'] ?? [],
        ];
        Cache::put($cacheKey, $place, now()->addDays(30));

        return response()->json($place);
    }
}
