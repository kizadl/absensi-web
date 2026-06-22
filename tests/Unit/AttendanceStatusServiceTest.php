<?php

use App\Models\Course;
use App\Models\Setting;
use App\Services\AttendanceStatusService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

function makeCourse(string $lateAfter): Course
{
    Setting::factory()->create(['timezone' => 'Asia/Jakarta']);

    return Course::factory()->create(['late_after' => $lateAfter]);
}

it('returns tepat_waktu before late_after', function () {
    $course = makeCourse('07:30:00');
    $time = Carbon::parse('2026-06-22 07:15:00', 'Asia/Jakarta');

    expect(app(AttendanceStatusService::class)->checkInStatus($time, $course))
        ->toBe('tepat_waktu');
});

it('returns tepat_waktu exactly at late_after', function () {
    $course = makeCourse('07:30:00');
    $time = Carbon::parse('2026-06-22 07:30:00', 'Asia/Jakarta');

    expect(app(AttendanceStatusService::class)->checkInStatus($time, $course))
        ->toBe('tepat_waktu');
});

it('returns terlambat after late_after', function () {
    $course = makeCourse('07:30:00');
    $time = Carbon::parse('2026-06-22 07:31:00', 'Asia/Jakarta');

    expect(app(AttendanceStatusService::class)->checkInStatus($time, $course))
        ->toBe('terlambat');
});

it('uses the per-course late_after, not a global one', function () {
    $strict = makeCourse('07:30:00');
    $lenient = Course::factory()->create(['late_after' => '09:00:00']);
    $time = Carbon::parse('2026-06-22 08:00:00', 'Asia/Jakarta');

    $svc = app(AttendanceStatusService::class);
    expect($svc->checkInStatus($time, $strict))->toBe('terlambat');
    expect($svc->checkInStatus($time, $lenient))->toBe('tepat_waktu');
});
