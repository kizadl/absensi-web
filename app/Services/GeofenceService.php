<?php

namespace App\Services;

use App\Models\Setting;

class GeofenceService
{
    private const EARTH_RADIUS_METERS = 6_371_000;

    /**
     * Great-circle distance between two coordinates, in meters (haversine).
     */
    public function distanceMeters(float $lat1, float $lng1, float $lat2, float $lng2): float
    {
        $lat1Rad = deg2rad($lat1);
        $lat2Rad = deg2rad($lat2);
        $dLat = deg2rad($lat2 - $lat1);
        $dLng = deg2rad($lng2 - $lng1);

        $a = sin($dLat / 2) ** 2
            + cos($lat1Rad) * cos($lat2Rad) * sin($dLng / 2) ** 2;

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return self::EARTH_RADIUS_METERS * $c;
    }

    /**
     * True when the point lies within the campus radius defined in settings.
     */
    public function isWithinRadius(float $lat, float $lng, Setting $s): bool
    {
        $distance = $this->distanceMeters(
            $lat,
            $lng,
            (float) $s->campus_lat,
            (float) $s->campus_lng,
        );

        return $distance <= (float) $s->radius_meters;
    }
}
