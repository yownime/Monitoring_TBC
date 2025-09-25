<?php

namespace App\Services;

class ClusteringService
{
    /**
     * Run clustering on points using selected method.
     * Each point is ['lat'=>float,'lng'=>float,'weight'=>int|null]
     * Returns array of clusters: [ ['id'=>int,'points'=>[...], 'center'=>[lat,lng]] ]
     */
    public function cluster(array $points, string $method, array $params = []): array
    {
        $method = strtolower(trim($method));
        switch ($method) {
            case 'kmeans':
                $k = max(1, (int)($params['k'] ?? 3));
                $maxIter = max(1, (int)($params['max_iter'] ?? 100));
                return $this->kmeans($points, $k, $maxIter);
            case 'dbscan':
                $eps = (float)($params['eps'] ?? 0.02); // ~2km at equator
                $minPts = max(1, (int)($params['min_pts'] ?? 3));
                return $this->dbscan($points, $eps, $minPts);
            case 'ahc':
            case 'hierarchical':
            case 'ward':
                $k = max(1, (int)($params['k'] ?? 3));
                return $this->agglomerativeWard($points, $k);
            default:
                return $this->kmeans($points, 3, 100);
        }
    }

    private function kmeans(array $points, int $k, int $maxIter): array
    {
        $n = count($points);
        if ($n === 0) return [];
        $k = min($k, $n);

        // Initialize centers by picking k random unique points
        $indices = range(0, $n - 1);
        shuffle($indices);
        $centers = [];
        for ($i = 0; $i < $k; $i++) {
            $p = $points[$indices[$i]];
            $centers[] = [$p['lat'], $p['lng']];
        }

        $assign = array_fill(0, $n, -1);
        for ($iter = 0; $iter < $maxIter; $iter++) {
            $changed = false;
            // Assignment step
            for ($i = 0; $i < $n; $i++) {
                $bestJ = 0; $bestD = INF;
                for ($j = 0; $j < $k; $j++) {
                    $d = $this->haversineDistance($points[$i]['lat'], $points[$i]['lng'], $centers[$j][0], $centers[$j][1]);
                    if ($d < $bestD) { $bestD = $d; $bestJ = $j; }
                }
                if ($assign[$i] !== $bestJ) { $assign[$i] = $bestJ; $changed = true; }
            }
            if (!$changed && $iter > 0) break;

            // Update step
            $sumLat = array_fill(0, $k, 0.0);
            $sumLng = array_fill(0, $k, 0.0);
            $cnt = array_fill(0, $k, 0);
            for ($i = 0; $i < $n; $i++) {
                $j = $assign[$i];
                if ($j < 0) continue;
                $sumLat[$j] += (float)$points[$i]['lat'];
                $sumLng[$j] += (float)$points[$i]['lng'];
                $cnt[$j]++;
            }
            for ($j = 0; $j < $k; $j++) {
                if ($cnt[$j] > 0) {
                    $centers[$j] = [$sumLat[$j] / $cnt[$j], $sumLng[$j] / $cnt[$j]];
                }
            }
        }

        // Build clusters
        $clusters = [];
        for ($j = 0; $j < $k; $j++) {
            $clusters[$j] = [ 'id' => $j, 'center' => $centers[$j], 'points' => [] ];
        }
        for ($i = 0; $i < $n; $i++) {
            $j = $assign[$i];
            if ($j >= 0) { $clusters[$j]['points'][] = $points[$i]; }
        }
        // Remove empty clusters
        return array_values(array_filter($clusters, function($c){ return count($c['points']) > 0; }));
    }

    private function dbscan(array $points, float $eps, int $minPts): array
    {
        $n = count($points);
        if ($n === 0) return [];
        $visited = array_fill(0, $n, false);
        $clusterId = array_fill(0, $n, -1);
        $clusters = [];
        $current = 0;

        for ($i = 0; $i < $n; $i++) {
            if ($visited[$i]) continue;
            $visited[$i] = true;
            $neighbors = $this->regionQuery($points, $i, $eps);
            if (count($neighbors) < $minPts) {
                $clusterId[$i] = -2; // noise
            } else {
                $clusters[$current] = [ 'id' => $current, 'center' => [0,0], 'points' => [] ];
                $this->expandCluster($points, $clusterId, $visited, $i, $neighbors, $current, $eps, $minPts, $clusters[$current]['points']);
                // compute center
                $sumLat = 0.0; $sumLng = 0.0; $cnt = 0;
                foreach ($clusters[$current]['points'] as $p) { $sumLat += $p['lat']; $sumLng += $p['lng']; $cnt++; }
                if ($cnt > 0) { $clusters[$current]['center'] = [$sumLat/$cnt, $sumLng/$cnt]; }
                $current++;
            }
        }
        return array_values($clusters);
    }

    private function expandCluster(array $points, array &$clusterId, array &$visited, int $i, array $neighbors, int $current, float $eps, int $minPts, array &$outPoints): void
    {
        $clusterId[$i] = $current;
        $outPoints[] = $points[$i];
        $k = 0;
        while ($k < count($neighbors)) {
            $j = $neighbors[$k];
            if (!$visited[$j]) {
                $visited[$j] = true;
                $neighbors2 = $this->regionQuery($points, $j, $eps);
                if (count($neighbors2) >= $minPts) {
                    $neighbors = array_values(array_unique(array_merge($neighbors, $neighbors2)));
                }
            }
            if ($clusterId[$j] < 0) {
                $clusterId[$j] = $current;
                $outPoints[] = $points[$j];
            }
            $k++;
        }
    }

    private function regionQuery(array $points, int $idx, float $eps): array
    {
        $nbrs = [];
        for ($j = 0; $j < count($points); $j++) {
            $d = $this->haversineDistance($points[$idx]['lat'], $points[$idx]['lng'], $points[$j]['lat'], $points[$j]['lng']);
            if ($d <= $eps) { $nbrs[] = $j; }
        }
        return $nbrs;
    }

    private function agglomerativeWard(array $points, int $k): array
    {
        $n = count($points);
        if ($n === 0) return [];
        $k = max(1, min($k, $n));

        // Start with each point as a cluster
        $clusters = [];
        foreach ($points as $i => $p) {
            $clusters[$i] = [ 'id' => $i, 'points' => [$p], 'center' => [$p['lat'], $p['lng']] ];
        }

        // Precompute distance matrix (Euclidean over lat/lng degrees)
        while (count($clusters) > $k) {
            $keys = array_keys($clusters);
            $bestA = -1; $bestB = -1; $bestDelta = INF;
            for ($i = 0; $i < count($keys); $i++) {
                for ($j = $i + 1; $j < count($keys); $j++) {
                    $a = $clusters[$keys[$i]]; $b = $clusters[$keys[$j]];
                    $delta = $this->wardMergeCost($a, $b);
                    if ($delta < $bestDelta) { $bestDelta = $delta; $bestA = $keys[$i]; $bestB = $keys[$j]; }
                }
            }
            // Merge best pair
            if ($bestA === -1 || $bestB === -1) break;
            $mergedPoints = array_merge($clusters[$bestA]['points'], $clusters[$bestB]['points']);
            $sumLat = 0.0; $sumLng = 0.0; $cnt = 0;
            foreach ($mergedPoints as $p) { $sumLat += $p['lat']; $sumLng += $p['lng']; $cnt++; }
            $center = [$sumLat/$cnt, $sumLng/$cnt];
            $clusters[$bestA] = [ 'id' => $bestA, 'points' => $mergedPoints, 'center' => $center ];
            unset($clusters[$bestB]);
        }
        // Reindex ids 0..k-1
        $out = array_values($clusters);
        foreach ($out as $i => &$c) { $c['id'] = $i; }
        return $out;
    }

    private function wardMergeCost(array $a, array $b): float
    {
        // Ward's linkage: increase in SSE if merging clusters
        $centerA = $a['center']; $centerB = $b['center'];
        $sizeA = max(1, count($a['points']));
        $sizeB = max(1, count($b['points']));
        $newCenter = [
            ($centerA[0] * $sizeA + $centerB[0] * $sizeB) / ($sizeA + $sizeB),
            ($centerA[1] * $sizeA + $centerB[1] * $sizeB) / ($sizeA + $sizeB),
        ];
        $sseBefore = $this->clusterSSE($a) + $this->clusterSSE($b);
        $merged = [ 'points' => array_merge($a['points'], $b['points']), 'center' => $newCenter ];
        $sseAfter = $this->clusterSSE($merged);
        return $sseAfter - $sseBefore;
    }

    private function clusterSSE(array $cluster): float
    {
        $sum = 0.0;
        foreach ($cluster['points'] as $p) {
            $sum += $this->euclid2($p['lat'], $p['lng'], $cluster['center'][0], $cluster['center'][1]);
        }
        return $sum;
    }

    private function haversineDistance(float $lat1, float $lng1, float $lat2, float $lng2): float
    {
        $R = 6371.0; // km
        $dLat = deg2rad($lat2 - $lat1);
        $dLng = deg2rad($lng2 - $lng1);
        $a = sin($dLat/2) * sin($dLat/2) + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLng/2) * sin($dLng/2);
        $c = 2 * atan2(sqrt($a), sqrt(1-$a));
        return $R * $c / 111.32; // return in degrees approx to compare with eps in degrees
    }

    private function euclid2(float $x1, float $y1, float $x2, float $y2): float
    {
        $dx = $x1 - $x2; $dy = $y1 - $y2;
        return $dx*$dx + $dy*$dy;
    }
}


