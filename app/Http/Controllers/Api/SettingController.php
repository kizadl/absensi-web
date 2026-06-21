<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\JsonResponse;

class SettingController extends Controller
{
    public function location(): JsonResponse
    {
        $s = Setting::current();

        return response()->json([
            'campus_name' => $s->campus_name,
            'campus_lat' => (float) $s->campus_lat,
            'campus_lng' => (float) $s->campus_lng,
            'radius_meters' => (int) $s->radius_meters,
            'check_in_start' => substr((string) $s->check_in_start, 0, 8),
            'late_after' => substr((string) $s->late_after, 0, 8),
            'check_out_start' => substr((string) $s->check_out_start, 0, 8),
            'timezone' => $s->timezone,
        ]);
    }
}
