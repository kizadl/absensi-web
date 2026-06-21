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
            'check_in_start' => \Illuminate\Support\Carbon::parse($s->check_in_start)->format('H:i'),
            'late_after' => \Illuminate\Support\Carbon::parse($s->late_after)->format('H:i'),
            'check_out_start' => \Illuminate\Support\Carbon::parse($s->check_out_start)->format('H:i'),
            'timezone' => $s->timezone,
        ]);
    }
}
