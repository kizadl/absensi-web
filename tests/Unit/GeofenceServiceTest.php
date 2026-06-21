<?php

use App\Models\Setting;
use App\Services\GeofenceService;

it('returns ~0 meters for identical coordinates', function () {
    $svc = new GeofenceService();
    expect($svc->distanceMeters(-6.200000, 106.816666, -6.200000, 106.816666))
        ->toBeLessThan(0.001);
});

it('computes haversine distance between two known points', function () {
    // Monas (-6.1754,106.8272) to Kota Tua (-6.1352,106.8133) ~ 4.7 km
    $svc = new GeofenceService();
    $d = $svc->distanceMeters(-6.1754, 106.8272, -6.1352, 106.8133);
    expect($d)->toBeGreaterThan(4500.0)->toBeLessThan(4900.0);
});

it('is symmetric regardless of argument order', function () {
    $svc = new GeofenceService();
    $a = $svc->distanceMeters(-6.1754, 106.8272, -6.1352, 106.8133);
    $b = $svc->distanceMeters(-6.1352, 106.8133, -6.1754, 106.8272);
    expect(abs($a - $b))->toBeLessThan(0.001);
});

it('reports a point inside the radius as within', function () {
    $s = new Setting([
        'campus_lat' => -6.200000,
        'campus_lng' => 106.816666,
        'radius_meters' => 100,
    ]);
    $svc = new GeofenceService();
    // ~11m north
    expect($svc->isWithinRadius(-6.199900, 106.816666, $s))->toBeTrue();
});

it('reports a point outside the radius as not within', function () {
    $s = new Setting([
        'campus_lat' => -6.200000,
        'campus_lng' => 106.816666,
        'radius_meters' => 100,
    ]);
    $svc = new GeofenceService();
    // ~1.1km north
    expect($svc->isWithinRadius(-6.190000, 106.816666, $s))->toBeFalse();
});
