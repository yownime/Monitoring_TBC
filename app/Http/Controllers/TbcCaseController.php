<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TbcCase;
use Illuminate\Support\Facades\DB;
use App\Services\ClusteringService;

class TbcCaseController extends Controller
{
    // API Methods for Dashboard
    public function getRecentCases(Request $request)
    {
        $limit = (int) ($request->query('limit') ?: 10);
        $limit = max(1, min(100, $limit));

        $rows = TbcCase::select('id', 'patient_name', 'subdistrict', 'status', 'diagnosis_date')
            ->orderBy('diagnosis_date', 'desc')
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get()
            ->map(function ($r) {
                return [
                    'id' => (int) $r->id,
                    'patient_name' => (string) $r->patient_name,
                    'subdistrict' => (string) ($r->subdistrict ?? ''),
                    'status' => (string) $r->status,
                    'diagnosis_date' => $r->diagnosis_date ? $r->diagnosis_date->format('Y-m-d') : null,
                ];
            });

        return response()->json($rows)
            ->header('Access-Control-Allow-Origin', '*')
            ->header('Access-Control-Allow-Methods', 'GET, OPTIONS')
            ->header('Access-Control-Allow-Headers', 'Content-Type, Authorization, X-Requested-With');
    }
    public function getStats()
    {
        $stats = [
            'total' => TbcCase::count(),
            'active' => TbcCase::active()->count(),
            'recovered' => TbcCase::recovered()->count(),
            'deceased' => TbcCase::deceased()->count(),
        ];

        return response()->json($stats)
            ->header('Access-Control-Allow-Origin', '*')
            ->header('Access-Control-Allow-Methods', 'GET, POST, PUT, DELETE, OPTIONS')
            ->header('Access-Control-Allow-Headers', 'Content-Type, Authorization, X-Requested-With');
    }

    public function getMapData()
    {
        try {
            $cases = TbcCase::select('patient_name', 'district', 'subdistrict', 'latitude', 'longitude', 'status', 'diagnosis_date')
                ->whereNotNull('latitude')
                ->whereNotNull('longitude')
                ->get()
                ->map(function ($case) {
                    return [
                        'name' => $case->subdistrict,
                        'lat' => (float) $case->latitude,
                        'lng' => (float) $case->longitude,
                        'cases' => 1, // For now, each record represents 1 case
                        'status' => $case->status,
                        'patient_name' => $case->patient_name,
                        'diagnosis_date' => $case->diagnosis_date ? $case->diagnosis_date->format('Y-m-d') : null
                    ];
                });
        } catch (\Exception $e) {
            \Log::error('Error in getMapData: ' . $e->getMessage());
            return response()->json(['error' => 'Failed to load map data'], 500);
        }

        return response()->json($cases)
            ->header('Access-Control-Allow-Origin', '*')
            ->header('Access-Control-Allow-Methods', 'GET, POST, PUT, DELETE, OPTIONS')
            ->header('Access-Control-Allow-Headers', 'Content-Type, Authorization, X-Requested-With');
    }

    public function getMonthlyTrend(Request $request)
    {
        $year = (int) ($request->query('year') ?: date('Y'));
        $trend = TbcCase::select(
                DB::raw('MONTH(diagnosis_date) as month'),
                DB::raw('COUNT(*) as count')
            )
            ->whereYear('diagnosis_date', $year)
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        $monthlyData = [];
        for ($i = 1; $i <= 12; $i++) {
            $monthData = $trend->where('month', $i)->first();
            $monthlyData[] = $monthData ? $monthData->count : 0;
        }

        return response()->json($monthlyData)
            ->header('Access-Control-Allow-Origin', '*')
            ->header('Access-Control-Allow-Methods', 'GET, POST, PUT, DELETE, OPTIONS')
            ->header('Access-Control-Allow-Headers', 'Content-Type, Authorization, X-Requested-With');
    }

    public function getAvailableYears()
    {
        $years = TbcCase::select(DB::raw('YEAR(diagnosis_date) as year'))
            ->distinct()
            ->orderBy('year', 'desc')
            ->pluck('year')
            ->filter()
            ->values();

        return response()->json($years)
            ->header('Access-Control-Allow-Origin', '*')
            ->header('Access-Control-Allow-Methods', 'GET, POST, PUT, DELETE, OPTIONS')
            ->header('Access-Control-Allow-Headers', 'Content-Type, Authorization, X-Requested-With');
    }

    public function getForecast(Request $request)
    {
        $validated = $request->validate([
            'model' => 'required|string|in:linear,xgboost,lstm',
            'horizon' => 'required|integer|min:1|max:24',
            'year' => 'nullable|integer|min:2000|max:2100',
            'lag' => 'nullable|integer|min:2|max:48',
            'epochs' => 'nullable|integer|min:5|max:1000',
            'estimators' => 'nullable|integer|min:50|max:2000',
        ]);

        $requestedModel = $validated['model'];
        $horizon = $validated['horizon'];

        // Build monthly time series across requested or all years
        $query = TbcCase::select(
                DB::raw("DATE_FORMAT(diagnosis_date, '%Y-%m-01') as month_start"),
                DB::raw('COUNT(*) as count')
            );
        if (!empty($validated['year'])) {
            $query->whereYear('diagnosis_date', (int) $validated['year']);
        }
        $rawSeries = $query->groupBy('month_start')->orderBy('month_start')->get();

        // If no data, return empty forecast
        if ($rawSeries->isEmpty()) {
            return response()->json([
                'model_used' => 'none',
                'history' => [
                    'labels' => [],
                    'counts' => [],
                    'cumulative' => [],
                ],
                'forecast' => [
                    'labels' => [],
                    'counts' => [],
                    'cumulative' => [],
                ],
                'note' => 'No data available for forecasting',
            ]);
        }

        // Ensure continuous monthly series (fill missing months with 0)
        $startMonth = new \DateTime($rawSeries->first()->month_start);
        $endMonth = new \DateTime($rawSeries->last()->month_start);
        $endMonth = $endMonth->modify('first day of this month');

        $counts = [];
        $historyLabels = [];
        $current = (clone $startMonth);
        $index = 0;
        while ($current <= $endMonth) {
            $monthKey = $current->format('Y-m-01');
            $row = $rawSeries->firstWhere('month_start', $monthKey);
            $count = $row ? (int) $row->count : 0;
            $counts[] = $count;
            $historyLabels[] = $current->format('M Y');
            $current->modify('+1 month');
            $index++;
        }

        // Compute cumulative history
        $cumulativeHistory = [];
        $runningTotal = 0;
        foreach ($counts as $c) {
            $runningTotal += $c;
            $cumulativeHistory[] = $runningTotal;
        }

        $n = count($counts);
        $modelUsed = 'linear';

        // If requested XGBoost/LSTM, try Python runner first
        if (in_array($requestedModel, ['xgboost', 'lstm'])) {
            try {
                $pythonParams = [
                    'lag' => (int) ($validated['lag'] ?? 0),
                    'epochs' => (int) ($validated['epochs'] ?? 0),
                    'estimators' => (int) ($validated['estimators'] ?? 0),
                ];
                $pythonResult = $this->runPythonForecast($requestedModel, $counts, $horizon, $pythonParams);
                if ($pythonResult && isset($pythonResult['ok']) && $pythonResult['ok'] === true) {
                    $modelUsed = $pythonResult['model_used'] ?? $requestedModel;
                    $forecastCounts = array_map('intval', $pythonResult['forecast_counts'] ?? []);

                    // Forecast labels
                    $forecastLabels = [];
                    $lastMonth = new \DateTime($endMonth->format('Y-m-01'));
                    for ($i = 0; $i < $horizon; $i++) {
                        $lastMonth->modify('+1 month');
                        $forecastLabels[] = $lastMonth->format('M Y');
                    }

                    // Cumulative forecast from last historical cumulative
                    $cumulativeForecast = [];
                    $cum = $runningTotal;
                    foreach ($forecastCounts as $fc) {
                        $cum += max(0, (int) $fc);
                        $cumulativeForecast[] = $cum;
                    }

                    return response()->json([
                        'model_used' => $modelUsed,
                        'history' => [
                            'labels' => $historyLabels,
                            'counts' => $counts,
                            'cumulative' => $cumulativeHistory,
                        ],
                        'forecast' => [
                            'labels' => $forecastLabels,
                            'counts' => $forecastCounts,
                            'cumulative' => $cumulativeForecast,
                        ],
                        'note' => null,
                    ])
                    ->header('Access-Control-Allow-Origin', '*')
                    ->header('Access-Control-Allow-Methods', 'GET, POST, PUT, DELETE, OPTIONS')
                    ->header('Access-Control-Allow-Headers', 'Content-Type, Authorization, X-Requested-With');
                }
                // if not ok or missing, fall through to linear
            } catch (\Throwable $e) {
                // fall back to linear
            }
        }

        // Linear regression default or fallback
        if ($requestedModel === 'linear' || in_array($requestedModel, ['xgboost', 'lstm'])) {
            // Simple univariate linear regression on time index
            $sumX = 0.0; $sumY = 0.0; $sumXX = 0.0; $sumXY = 0.0;
            for ($i = 0; $i < $n; $i++) {
                $x = (float) $i;
                $y = (float) $counts[$i];
                $sumX += $x;
                $sumY += $y;
                $sumXX += $x * $x;
                $sumXY += $x * $y;
            }

            $den = ($n * $sumXX - $sumX * $sumX);
            if ($den == 0.0) {
                $slope = 0.0;
                $intercept = $n > 0 ? ($sumY / $n) : 0.0;
            } else {
                $slope = ($n * $sumXY - $sumX * $sumY) / $den;
                $intercept = ($sumY - $slope * $sumX) / $n;
            }

            $forecastCounts = [];
            for ($i = 0; $i < $horizon; $i++) {
                $x = $n + $i;
                $yhat = $intercept + $slope * $x;
                if (!is_finite($yhat)) { $yhat = 0.0; }
                $forecastCounts[] = max(0, (int) round($yhat));
            }

            // Forecast labels
            $forecastLabels = [];
            $lastMonth = new \DateTime($endMonth->format('Y-m-01'));
            for ($i = 0; $i < $horizon; $i++) {
                $lastMonth->modify('+1 month');
                $forecastLabels[] = $lastMonth->format('M Y');
            }

            // Cumulative forecast from last historical cumulative
            $cumulativeForecast = [];
            $cum = $runningTotal;
            foreach ($forecastCounts as $fc) {
                $cum += $fc;
                $cumulativeForecast[] = $cum;
            }

            // If requested xgboost/lstm, mark fallback note
            $note = null;
            if (in_array($requestedModel, ['xgboost', 'lstm'])) {
                $modelUsed = 'linear';
                $note = strtoupper($requestedModel) . ' not available. Falling back to linear regression.';
            }

            return response()->json([
                'model_used' => $modelUsed,
                'history' => [
                    'labels' => $historyLabels,
                    'counts' => $counts,
                    'cumulative' => $cumulativeHistory,
                ],
                'forecast' => [
                    'labels' => $forecastLabels,
                    'counts' => $forecastCounts,
                    'cumulative' => $cumulativeForecast,
                ],
                'note' => $note,
            ])
            ->header('Access-Control-Allow-Origin', '*')
            ->header('Access-Control-Allow-Methods', 'GET, POST, PUT, DELETE, OPTIONS')
            ->header('Access-Control-Allow-Headers', 'Content-Type, Authorization, X-Requested-With');
        }

        // Should not reach here, but return safe default
        return response()->json([
            'model_used' => 'linear',
            'history' => [
                'labels' => $historyLabels,
                'counts' => $counts,
                'cumulative' => $cumulativeHistory,
            ],
            'forecast' => [
                'labels' => [],
                'counts' => [],
                'cumulative' => [],
            ],
            'note' => 'Invalid model. Falling back to linear.',
        ]);
    }

    public function getClusters(Request $request)
    {
        $validated = $request->validate([
            'method' => 'required|string|in:kmeans,dbscan,ahc,hierarchical,ward',
            'k' => 'nullable|integer|min:1|max:20',
            'max_iter' => 'nullable|integer|min:1|max:1000',
            'eps' => 'nullable|numeric|min:0.0001|max:1',
            'min_pts' => 'nullable|integer|min:1|max:100',
            'scope' => 'nullable|string|in:points,subdistrict,district',
        ]);

        $scope = $validated['scope'] ?? 'points';

        // Coordinate sanity helpers
        $isValid = function($lat, $lng) {
            return is_finite($lat) && is_finite($lng) && $lat >= -10 && $lat <= 10 && $lng >= 90 && $lng <= 110;
        };
        $normalize = function($lat, $lng) use ($isValid) {
            $lat = (float)$lat; $lng = (float)$lng;
            if ($isValid($lat, $lng)) { return [$lat, $lng]; }
            // Auto-swap if looks reversed (e.g., 97, 5)
            if ($isValid($lng, $lat)) { return [(float)$lng, (float)$lat]; }
            // Fallback: return NaNs to be filtered out
            return [NAN, NAN];
        };

        if ($scope === 'subdistrict') {
            // Aggregate by subdistrict centroid (only valid coordinates)
            $rows = TbcCase::select('subdistrict', DB::raw('AVG(latitude) as lat'), DB::raw('AVG(longitude) as lng'), DB::raw('COUNT(*) as weight'))
                ->whereNotNull('latitude')->whereNotNull('longitude')
                ->whereBetween('latitude', [-10, 10])
                ->whereBetween('longitude', [90, 110])
                ->groupBy('subdistrict')
                ->get();
            $points = $rows->map(function($r) use ($normalize) {
                [$lat, $lng] = $normalize($r->lat, $r->lng);
                return ['name' => $r->subdistrict, 'lat' => $lat, 'lng' => $lng, 'weight' => (int)$r->weight];
            })->filter(fn($p) => is_finite($p['lat']) && is_finite($p['lng']))->values()->all();
        } elseif ($scope === 'district') {
            // Limit to Aceh Utara boundary (approx bbox) and district name
            $rows = TbcCase::select('district', DB::raw('AVG(latitude) as lat'), DB::raw('AVG(longitude) as lng'), DB::raw('COUNT(*) as weight'))
                ->where('district', 'Aceh Utara')
                ->whereNotNull('latitude')->whereNotNull('longitude')
                ->whereBetween('latitude', [4.8, 5.5])
                ->whereBetween('longitude', [96.7, 97.7])
                ->groupBy('district')
                ->get();
            $points = $rows->map(function($r) use ($normalize) {
                [$lat, $lng] = $normalize($r->lat, $r->lng);
                return ['name' => $r->district, 'lat' => $lat, 'lng' => $lng, 'weight' => (int)$r->weight];
            })->filter(fn($p) => is_finite($p['lat']) && is_finite($p['lng']))->values()->all();
        } else {
            $rows = TbcCase::select('patient_name', 'subdistrict', 'latitude', 'longitude')
                ->whereNotNull('latitude')
                ->whereNotNull('longitude')
                ->get();
            $points = $rows->map(function($r) use ($normalize) {
                [$lat, $lng] = $normalize($r->latitude, $r->longitude);
                return ['name' => $r->subdistrict ?: $r->patient_name, 'lat' => $lat, 'lng' => $lng, 'weight' => 1];
            })->filter(fn($p) => is_finite($p['lat']) && is_finite($p['lng']))->values()->all();
        }

        $service = new ClusteringService();
        $method = strtolower($validated['method']);
        $params = [
            'k' => $validated['k'] ?? null,
            'max_iter' => $validated['max_iter'] ?? null,
            'eps' => $validated['eps'] ?? null,
            'min_pts' => $validated['min_pts'] ?? null,
        ];
        // If only one point (e.g., single district), return one cluster directly
        if (count($points) <= 1) {
            $clusters = count($points) === 1
                ? [['id' => 0, 'center' => [$points[0]['lat'], $points[0]['lng']], 'points' => [$points[0]]]]
                : [];
        } else {
            $clusters = $service->cluster($points, $method, $params);
        }

        return response()->json([
            'ok' => true,
            'method' => $method,
            'scope' => $scope,
            'params' => $params,
            'clusters' => $clusters,
        ])
        ->header('Access-Control-Allow-Origin', '*')
        ->header('Access-Control-Allow-Methods', 'GET, POST, PUT, DELETE, OPTIONS')
        ->header('Access-Control-Allow-Headers', 'Content-Type, Authorization, X-Requested-With');
    }

    private function runPythonForecast(string $model, array $counts, int $horizon, array $extra = []): ?array
    {
        $scriptPath = base_path('resources/python/forecast.py');
        if (!file_exists($scriptPath)) {
            return null;
        }

        $input = [
            'model' => $model,
            'counts' => array_values(array_map('intval', $counts)),
            'horizon' => (int) $horizon,
        ] + $extra;

        $tmpDir = storage_path('app');
        if (!is_dir($tmpDir)) {
            @mkdir($tmpDir, 0777, true);
        }
        $tmpFile = tempnam($tmpDir, 'fc_');
        file_put_contents($tmpFile, json_encode($input));

        // Build candidate python commands (Windows/Laragon friendly)
        $configured = env('PYTHON_BIN');
        $commands = [];
        if (!empty($configured)) {
            $commands[] = trim((string) $configured);
        }
        // Common Windows launchers and direct path
        $commands[] = 'C:\\Windows\\py.exe -3';
        $commands[] = 'C:\\Windows\\py.exe';
        $commands[] = 'py -3';
        $commands[] = 'py';
        $commands[] = 'python';
        $commands[] = 'python3';

        $output = null;
        foreach ($commands as $cmd) {
            // If command contains spaces/args, keep as-is; otherwise, just the binary name
            $envPrefix = 'set "TF_CPP_MIN_LOG_LEVEL=2" && set "TF_ENABLE_ONEDNN_OPTS=0" && ';
            $full = $envPrefix . $cmd . ' ' . escapeshellarg($scriptPath) . ' --input ' . escapeshellarg($tmpFile);
            $lastLine = @exec($full, $outLines, $ret);
            // Prefer the last printed line; but if list present, join
            if (!empty($outLines)) {
                $output = implode("\n", $outLines);
            } else {
                $output = $lastLine;
            }
            if ($output) {
                break;
            }
        }

        @unlink($tmpFile);

        if (!$output) {
            return null;
        }
        $decoded = json_decode($output, true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            // Try to find last JSON-looking line
            $lines = explode("\n", $output);
            for ($i = count($lines) - 1; $i >= 0; $i--) {
                $try = json_decode($lines[$i], true);
                if (json_last_error() === JSON_ERROR_NONE && is_array($try)) {
                    $decoded = $try;
                    break;
                }
            }
        }
        if (!is_array($decoded)) {
            return null;
        }
        // If xgboost/tf not available, script returns ok:false with error
        if (isset($decoded['ok']) && $decoded['ok'] === false) {
            return null;
        }
        return $decoded;
    }
}