<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;
use App\Models\TbcCase;
use App\Services\GeocodingService;
use App\Services\GeoFenceService;

class AcehUtaraSeeder extends Seeder
{
    public function run(): void
    {
        // Reset table
        Schema::disableForeignKeyConstraints();
        TbcCase::truncate();
        Schema::enableForeignKeyConstraints();

        // Bounding box around Aceh Utara (approx)
        $latMin = 4.90; $latMax = 5.40;
        $lngMin = 96.90; $lngMax = 97.60;

        // Kecamatan + perkiraan koordinat pusat (centroid) di Aceh Utara (aproksimasi)
        $subdistrictCenters = [
            ['name' => 'Lhoksukon',        'lat' => 5.1182, 'lng' => 97.2930],
            ['name' => 'Samudera',          'lat' => 5.1710, 'lng' => 97.1950],
            ['name' => 'Matangkuli',        'lat' => 5.0610, 'lng' => 97.2380],
            ['name' => 'Tanah Luas',        'lat' => 5.0580, 'lng' => 97.3250],
            ['name' => 'Tanah Pasir',       'lat' => 5.1720, 'lng' => 97.3430],
            ['name' => 'Seunudon',          'lat' => 5.2740, 'lng' => 97.4930],
            ['name' => 'Baktiya',           'lat' => 5.2210, 'lng' => 97.4420],
            ['name' => 'Baktiya Barat',     'lat' => 5.2360, 'lng' => 97.3880],
            ['name' => 'Tanah Jambo Aye',   'lat' => 5.2900, 'lng' => 97.3920],
            ['name' => 'Langkahan',         'lat' => 5.0490, 'lng' => 97.5410],
            ['name' => 'Paya Bakong',       'lat' => 4.9990, 'lng' => 97.3320],
            ['name' => 'Cot Girek',         'lat' => 5.2000, 'lng' => 97.3110],
            ['name' => 'Nibong',            'lat' => 5.2910, 'lng' => 97.2150],
            ['name' => 'Sawang',            'lat' => 5.1280, 'lng' => 96.9990],
            ['name' => 'Dewantara',         'lat' => 5.2190, 'lng' => 97.0620],
            ['name' => 'Muara Batu',        'lat' => 5.1870, 'lng' => 97.0870],
            ['name' => 'Syamtalira Aron',   'lat' => 5.0430, 'lng' => 97.1500],
            ['name' => 'Syamtalira Bayu',   'lat' => 5.1320, 'lng' => 97.1590],
            ['name' => 'Geureudong Pase',   'lat' => 4.9690, 'lng' => 97.0970],
            ['name' => 'Meurah Mulia',      'lat' => 5.1020, 'lng' => 97.2110],
        ];

        $statuses = ['active','recovered','treatment','deceased'];

        $polygon = include resource_path('geo/aceh_utara_polygon.php');
        $geocoder = new GeocodingService();
        $fence = new GeoFenceService();

        $cases = [];
        for ($i = 1; $i <= 40; $i++) {
            $center = $subdistrictCenters[array_rand($subdistrictCenters)];
            $sub = $center['name'];
            $address = $sub.', Aceh Utara';

            // 1) Geocoding address via Nominatim
            $googleKey = env('GOOGLE_GEOCODING_KEY');
            $geo = $geocoder->geocodeWithCache($address, $googleKey);
            $lat = $geo['lat'] ?? $center['lat'];
            $lng = $geo['lng'] ?? $center['lng'];

            // 2) Geofence check; if out, snap back near centroid
            if (!$fence->contains($polygon, $lat, $lng)) {
                [$lat, $lng] = $fence->coerceInside($polygon, $lat, $lng);
            }
            $status = $statuses[array_rand($statuses)];
            $cases[] = [
                'patient_name' => 'Pasien AU '.$i,
                'patient_id' => 'AU'.str_pad((string)$i, 3, '0', STR_PAD_LEFT),
                'date_of_birth' => date('Y-m-d', strtotime('-'.rand(15,70).' years -'.rand(0,364).' days')),
                'gender' => rand(0,1) ? 'male' : 'female',
                'address' => $address,
                'district' => 'Aceh Utara',
                'subdistrict' => $sub,
                'latitude' => $lat,
                'longitude' => $lng,
                'diagnosis_date' => date('Y-m-d', strtotime('2024-01-01 +'.rand(0,330).' days')),
                'status' => $status,
                'symptoms' => null,
                'treatment_notes' => null,
                'doctor_name' => 'Dr. AU '.rand(1,20),
                'hospital_name' => 'RSUD Cut Meutia',
            ];
        }

        foreach ($cases as $case) {
            TbcCase::create($case);
        }
    }

    private function randFloat(float $min, float $max): float
    {
        return $min + (mt_rand() / mt_getrandmax()) * ($max - $min);
    }
}


