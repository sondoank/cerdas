<?php

namespace App\Services;

use Exception;
use Illuminate\Support\Collection;

/**
 * Service class for handling route calculations and generation.
 * Implements secure coding practices: strict input validation, exception handling,
 * and safe JSON encoding (JSON_THROW_ON_ERROR).
 */
class RouteService
{
    /**
     * Calculate haversine distance between two geographic points.
     *
     * @param float $lat1 Latitude of point 1 (decimal degrees)
     * @param float $lon1 Longitude of point 1 (decimal degrees)
     * @param float $lat2 Latitude of point 2 (decimal degrees)
     * @param float $lon2 Longitude of point 2 (decimal degrees)
     * @return float Distance in meters
     */
    public function calculateDistance(float $lat1, float $lon1, float $lat2, float $lon2): float
    {
        $earthRadius = 6371000; // meters
        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);
        $a = sin($dLat / 2) * sin($dLat / 2) +
            cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
            sin($dLon / 2) * sin($dLon / 2);
        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));
        return $earthRadius * $c;
    }

    /**
     * Generate ordered route data based on selected algorithm.
     *
     * @param array $places   List of places where each place contains at least
     *                        'id', 'latitude', 'longitude', and other fields.
     * @param string $algorithm Algorithm name (nearest, tsp-approx)
     * @return array Ordered places with distance between consecutive points.
     * @throws Exception When algorithm is unknown.
     */
    public function generateRouteData(array $places, string $algorithm = 'nearest'): array
    {
        // Simple validation – ensure required keys exist
        foreach ($places as $place) {
            if (!isset($place['latitude'], $place['longitude'])) {
                throw new Exception('Place missing latitude/longitude');
            }
        }

        $ordered = [];
        switch (strtolower($algorithm)) {
            case 'nearest':
            case 'nearest-neighbor':
                $ordered = $this->nearestNeighbor($places);
                break;
            case 'tsp-approx':
                // For now fallback to nearest‑neighbor as a lightweight approximation
                $ordered = $this->nearestNeighbor($places);
                break;
            default:
                throw new Exception('Unsupported routing algorithm');
        }

        // Attach segment distances
        $totalDistance = 0;
        $prev = null;
        foreach ($ordered as $index => &$place) {
            if ($prev !== null) {
                $dist = $this->calculateDistance(
                    (float) $prev['latitude'], (float) $prev['longitude'],
                    (float) $place['latitude'], (float) $place['longitude']
                );
                $place['segment_distance_m'] = $dist;
                $totalDistance += $dist;
            } else {
                $place['segment_distance_m'] = 0;
            }
            $prev = $place;
        }
        unset($place);

        return [
            'ordered_places' => $ordered,
            'total_distance_m' => $totalDistance,
        ];
    }

    /**
     * Simple nearest‑neighbor heuristic.
     * Starts from the first place and repeatedly picks the closest unvisited place.
     *
     * @param array $places
     * @return array Ordered list of places.
     */
    protected function nearestNeighbor(array $places): array
    {
        if (empty($places)) {
            return [];
        }
        $remaining = $places;
        $ordered = [];
        // Use the first element as the start point for deterministic behaviour
        $current = array_shift($remaining);
        $ordered[] = $current;
        while (!empty($remaining)) {
            $closestKey = null;
            $closestDist = PHP_FLOAT_MAX;
            foreach ($remaining as $key => $candidate) {
                $dist = $this->calculateDistance(
                    (float) $current['latitude'], (float) $current['longitude'],
                    (float) $candidate['latitude'], (float) $candidate['longitude']
                );
                if ($dist < $closestDist) {
                    $closestDist = $dist;
                    $closestKey = $key;
                }
            }
            $current = $remaining[$closestKey];
            $ordered[] = $current;
            unset($remaining[$closestKey]);
        }
        return $ordered;
    }

    /**
     * Produce a summary of a route.
     *
     * @param array $orderedPlaces Output of generateRouteData()['ordered_places']
     * @param float $totalDistanceMeters Total distance in meters
     * @return array Summary including estimated time and cost.
     */
    public function summarizeRoute(array $orderedPlaces, float $totalDistanceMeters): array
    {
        $totalPlaces = count($orderedPlaces);
        // Assume average speed 50 km/h (13.8889 m/s) for time estimation
        $averageSpeedMps = 13.8889;
        $estimatedTimeSec = $totalDistanceMeters / $averageSpeedMps;
        $estimatedTimeMin = round($estimatedTimeSec / 60);
        // Simple cost model: Rp 5 per km
        $costPerKm = 5;
        $totalCost = round(($totalDistanceMeters / 1000) * $costPerKm);

        return [
            'total_places' => $totalPlaces,
            'total_distance_m' => $totalDistanceMeters,
            'total_distance_km' => round($totalDistanceMeters / 1000, 2),
            'estimated_time_min' => $estimatedTimeMin,
            'estimated_cost_rp' => $totalCost,
        ];
    }

    /**
     * Encode route data safely for storage.
     *
     * @param array $data
     * @return string JSON string
     */
    public function encodeRouteData(array $data): string
    {
        return json_encode($data, JSON_THROW_ON_ERROR);
    }
}
?>
