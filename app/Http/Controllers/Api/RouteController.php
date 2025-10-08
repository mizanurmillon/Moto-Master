<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class RouteController extends Controller
{
    private $graphhopperKey = "5645705d-773e-496b-8e68-cb8fa07af239";

    public function getRoute(Request $request)
    {
        $start = $request->query('start');
        $end = $request->query('end');
        $curvy = $request->query('curvy', 'low');

        if (!$start || !$end) {
            return response()->json(['error' => 'Start and end coordinates are required'], 400);
        }

        // 🔹 Determine weighting
        $weighting = match ($curvy) {
            'low' => 'fastest',
            'medium' => 'shortest',
            'high' => 'curvature',
            default => 'fastest',
        };

        // 🔹 Adjust points for curvy routes
        $start_adj = $this->adjustPointForCurvy($start, $curvy);
        $end_adj = $this->adjustPointForCurvy($end, $curvy);

        // 🔹 Call GraphHopper API
        $url = "https://graphhopper.com/api/1/route?point={$start_adj}&point={$end_adj}&vehicle=car&locale=it&points_encoded=false&ch.disable=true&weighting={$weighting}&key={$this->graphhopperKey}";

        $response = Http::get($url);
        $data = $response->json();
        // dd($data);

        if (!isset($data['paths']) || empty($data['paths'])) {
            return response()->json(['error' => 'Nessun percorso trovato']);
        }

        $path = $data['paths'][0];
        $distance_m = $path['distance'];
        $time_s = $path['time'] / 1000;
        $points = $path['points']['coordinates'];

        // 🔹 Calculate curvature index
        $curv_index = $this->curvatureIndex($points);

        return response()->json([
            'curvy' => $curvy,
            'curvature_index' => round($curv_index, 3),
            'distance_km' => round($distance_m / 1000, 1) . ' km',
            'time_hm' => intval($time_s / 3600) . 'h ' . intval(($time_s % 3600) / 60) . 'm',
            'geometry' => $path['points'],
            'instructions' => $path['instructions']
        ]);
    }

    // -----------------------------
    // Adjust points for curvy routes
    private function adjustPointForCurvy($point, $level)
    {
        [$lat, $lon] = array_map('floatval', explode(',', $point));

        if ($level === 'high') {
            $lat += rand(-20, 20) / 1000; // -0.02 to 0.02
            $lon += rand(-20, 20) / 1000;
        } elseif ($level === 'medium') {
            $lat += rand(-10, 10) / 1000; // -0.01 to 0.01
            $lon += rand(-10, 10) / 1000;
        }

        return $lat . ',' . $lon;
    }

    // -----------------------------
    // Calculate curvature index
    private function curvatureIndex(array $points)
    {
        $angles = [];

        for ($i = 1; $i < count($points) - 1; $i++) {
            $b1 = $this->bearing($points[$i - 1], $points[$i]);
            $b2 = $this->bearing($points[$i], $points[$i + 1]);
            $diff = abs($b2 - $b1);
            if ($diff > 180) $diff = 360 - $diff;
            $angles[] = $diff;
        }

        return !empty($angles) ? array_sum($angles) / count($angles) : 0;
    }

    // -----------------------------
    // Calculate bearing between two points
    private function bearing(array $p1, array $p2)
    {
        $lat1 = deg2rad($p1[1]);
        $lon1 = deg2rad($p1[0]);
        $lat2 = deg2rad($p2[1]);
        $lon2 = deg2rad($p2[0]);

        $dlon = $lon2 - $lon1;
        $y = sin($dlon) * cos($lat2);
        $x = cos($lat1) * sin($lat2) - sin($lat1) * cos($lat2) * cos($dlon);

        return rad2deg(atan2($y, $x));
    }
}
