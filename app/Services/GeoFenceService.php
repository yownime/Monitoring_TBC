<?php

namespace App\Services;

class GeoFenceService
{
    /**
     * Ray-casting point-in-polygon test. Polygon: array of [lat, lng]
     */
    public function contains(array $polygon, float $lat, float $lng): bool
    {
        $inside = false;
        $n = count($polygon);
        if ($n < 3) return false;
        for ($i = 0, $j = $n - 1; $i < $n; $j = $i++) {
            $xi = $polygon[$i][0]; $yi = $polygon[$i][1];
            $xj = $polygon[$j][0]; $yj = $polygon[$j][1];
            $intersect = (($yi > $lng) != ($yj > $lng)) &&
                ($lat < ($xj - $xi) * ($lng - $yi) / (($yj - $yi) ?: 1e-12) + $xi);
            if ($intersect) $inside = !$inside;
        }
        return $inside;
    }

    /**
     * If a point is outside, move it towards polygon centroid until inside.
     */
    public function coerceInside(array $polygon, float $lat, float $lng): array
    {
        if ($this->contains($polygon, $lat, $lng)) return [$lat, $lng];
        $centroid = $this->centroid($polygon);
        // Move in 10 small steps towards centroid
        for ($i = 0; $i < 10; $i++) {
            $lat = ($lat + $centroid[0]) / 2.0;
            $lng = ($lng + $centroid[1]) / 2.0;
            if ($this->contains($polygon, $lat, $lng)) break;
        }
        return [$lat, $lng];
    }

    public function centroid(array $polygon): array
    {
        $area = 0.0; $cx = 0.0; $cy = 0.0; $n = count($polygon);
        for ($i = 0, $j = $n - 1; $i < $n; $j = $i++) {
            $p1 = $polygon[$j]; $p2 = $polygon[$i];
            $f = ($p1[0] * $p2[1] - $p2[0] * $p1[1]);
            $area += $f;
            $cx += ($p1[0] + $p2[0]) * $f;
            $cy += ($p1[1] + $p2[1]) * $f;
        }
        $area = $area * 0.5;
        if (abs($area) < 1e-12) { // fallback average
            $sumx = 0.0; $sumy = 0.0;
            foreach ($polygon as $p) { $sumx += $p[0]; $sumy += $p[1]; }
            return [$sumx / max(1,count($polygon)), $sumy / max(1,count($polygon))];
        }
        $cx = $cx / (6.0 * $area);
        $cy = $cy / (6.0 * $area);
        return [$cx, $cy];
    }
}


