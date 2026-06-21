<?php

namespace App\Services;

use App\Models\Setting;
use Carbon\Carbon;

class AttendanceStatusService
{
    public const ON_TIME = 'tepat_waktu';
    public const LATE = 'terlambat';

    /**
     * Decide on-time vs late by comparing the check-in time-of-day against
     * the configured late_after threshold (both in the setting timezone).
     * Exactly at late_after counts as on time.
     */
    public function checkInStatus(Carbon $time, Setting $s): string
    {
        $tz = $s->timezone ?: config('app.timezone');

        $local = $time->copy()->setTimezone($tz);

        $threshold = Carbon::parse($s->late_after, $tz)
            ->setDate($local->year, $local->month, $local->day);

        return $local->greaterThan($threshold) ? self::LATE : self::ON_TIME;
    }
}
