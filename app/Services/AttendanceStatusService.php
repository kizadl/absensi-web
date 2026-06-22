<?php

namespace App\Services;

use App\Models\Course;
use App\Models\Setting;
use Carbon\Carbon;
use Carbon\CarbonInterface;

class AttendanceStatusService
{
    public const ON_TIME = 'tepat_waktu';

    public const LATE = 'terlambat';

    /**
     * Decide on-time vs late by comparing the check-in time-of-day against
     * the course's late_after threshold (in the global setting timezone).
     * Exactly at late_after counts as on time.
     */
    public function checkInStatus(Carbon $time, Course $course): string
    {
        $tz = Setting::current()->timezone ?: config('app.timezone');

        $local = $time->copy()->setTimezone($tz);

        $threshold = Carbon::parse(
            $course->late_after instanceof CarbonInterface
                ? $course->late_after->format('H:i:s')
                : $course->late_after,
            $tz,
        )->setDate($local->year, $local->month, $local->day);

        return $local->greaterThan($threshold) ? self::LATE : self::ON_TIME;
    }
}
