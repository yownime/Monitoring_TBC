<?php

namespace App\Services;

class GeocodingService
{
    private string $cacheDir;

    public function __construct()
    {
        $this->cacheDir = storage_path('app/geocache');
        if (!is_dir($this->cacheDir)) { @mkdir($this->cacheDir, 0777, true); }
    }

    public function geocodeNominatim(string $query): ?array
    {
        $url = 'https://nominatim.openstreetmap.org/search?format=json&limit=1&addressdetails=0&q=' . urlencode($query);
        $opts = [
            'http' => [
                'method' => 'GET',
                'header' => [
                    'User-Agent: tbc-app/1.0 (contact: example@example.com)'
                ],
                'timeout' => 8,
            ],
            'ssl' => [ 'verify_peer' => true, 'verify_peer_name' => true ],
        ];
        $ctx = stream_context_create($opts);
        try {
            $resp = @file_get_contents($url, false, $ctx);
            if ($resp === false) { return null; }
            $arr = json_decode($resp, true);
            if (!is_array($arr) || empty($arr)) { return null; }
            $first = $arr[0];
            if (!isset($first['lat'], $first['lon'])) { return null; }
            return [ 'lat' => (float)$first['lat'], 'lng' => (float)$first['lon'] ];
        } catch (\Throwable $e) {
            return null;
        }
    }

    public function geocodeGoogle(string $query, ?string $apiKey): ?array
    {
        if (!$apiKey) return null;
        $url = 'https://maps.googleapis.com/maps/api/geocode/json?address=' . urlencode($query) . '&key=' . urlencode($apiKey);
        try {
            $resp = @file_get_contents($url);
            if ($resp === false) { return null; }
            $obj = json_decode($resp, true);
            if (!is_array($obj) || ($obj['status'] ?? '') !== 'OK') { return null; }
            $loc = $obj['results'][0]['geometry']['location'] ?? null;
            if (!$loc) return null;
            return [ 'lat' => (float)$loc['lat'], 'lng' => (float)$loc['lng'] ];
        } catch (\Throwable $e) {
            return null;
        }
    }

    public function geocodeWithCache(string $query, ?string $googleApiKey = null): ?array
    {
        $key = md5(strtolower(trim($query)));
        $file = $this->cacheDir . DIRECTORY_SEPARATOR . $key . '.json';
        if (is_file($file)) {
            $cached = json_decode((string)@file_get_contents($file), true);
            if (isset($cached['lat'], $cached['lng'])) return $cached;
        }
        $res = $this->geocodeNominatim($query) ?? $this->geocodeGoogle($query, $googleApiKey);
        if ($res) { @file_put_contents($file, json_encode($res)); }
        return $res;
    }
}


