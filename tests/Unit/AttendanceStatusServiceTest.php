<?php

use App\Models\Setting;
use App\Services\AttendanceStatusService;
use Carbon\Carbon;

function lateAfterSetting(string $lateAfter = '08:00:00'): Setting
{
    return new Setting([
        'late_after' => $lateAfter,
        'timezone' => 'Asia/Jakarta',
    ]);
}

it('marks tepat_waktu when before late_after', function () {
    $svc = new AttendanceStatusService();
    $time = Carbon::parse('2026-06-21 07:59:59', 'Asia/Jakarta');
    expect($svc->checkInStatus($time, lateAfterSetting()))->toBe('tepat_waktu');
});

it('marks tepat_waktu exactly at late_after', function () {
    $svc = new AttendanceStatusService();
    $time = Carbon::parse('2026-06-21 08:00:00', 'Asia/Jakarta');
    expect($svc->checkInStatus($time, lateAfterSetting()))->toBe('tepat_waktu');
});

it('marks terlambat when after late_after', function () {
    $svc = new AttendanceStatusService();
    $time = Carbon::parse('2026-06-21 08:00:01', 'Asia/Jakarta');
    expect($svc->checkInStatus($time, lateAfterSetting()))->toBe('terlambat');
});
