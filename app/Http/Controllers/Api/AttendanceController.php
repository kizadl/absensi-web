<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\AttendanceCheckRequest;
use App\Http\Requests\HistoryRequest;
use App\Http\Resources\AttendanceResource;
use App\Models\Attendance;
use App\Models\Setting;
use App\Services\AttendanceStatusService;
use App\Services\GeofenceService;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    public function __construct(
        private GeofenceService $geofence,
        private AttendanceStatusService $status,
    ) {}

    public function today(Request $request): JsonResponse
    {
        $s = Setting::current();
        $now = $this->now($s);
        $date = $now->toDateString();

        $attendance = Attendance::where('user_id', $request->user()->id)
            ->where('date', $date)
            ->first();

        $hasCheckIn = $attendance && $attendance->check_in_at !== null;
        $hasCheckOut = $attendance && $attendance->check_out_at !== null;

        return response()->json([
            'date' => $date,
            'has_check_in' => (bool) $hasCheckIn,
            'has_check_out' => (bool) $hasCheckOut,
            'can_check_in' => ! $hasCheckIn && $this->afterTime($now, $s->check_in_start, $s),
            'can_check_out' => $hasCheckIn && ! $hasCheckOut && $this->afterTime($now, $s->check_out_start, $s),
            'attendance' => $attendance ? new AttendanceResource($attendance) : null,
        ]);
    }

    public function checkIn(AttendanceCheckRequest $request): JsonResponse
    {
        $s = Setting::current();
        $now = $this->now($s);
        $date = $now->toDateString();
        $userId = $request->user()->id;

        $existing = Attendance::where('user_id', $userId)->where('date', $date)->first();
        if ($existing && $existing->check_in_at !== null) {
            return response()->json(['message' => 'Anda sudah melakukan check-in hari ini.'], 409);
        }

        if ($geofenceError = $this->geofenceError($request->validated(), $s)) {
            return $geofenceError;
        }

        if (! $this->afterTime($now, $s->check_in_start, $s)) {
            return response()->json([
                'message' => 'Belum waktunya check-in (mulai '.$this->hhmm($s->check_in_start).').',
            ], 422);
        }

        $attendance = Attendance::updateOrCreate(
            ['user_id' => $userId, 'date' => $date],
            [
                'check_in_at' => $now,
                'check_in_lat' => $request->validated()['lat'],
                'check_in_lng' => $request->validated()['lng'],
                'check_in_address' => $request->input('address'),
                'check_in_status' => $this->status->checkInStatus($now, $s),
            ],
        );

        return response()->json(['attendance' => new AttendanceResource($attendance)], 201);
    }

    public function checkOut(AttendanceCheckRequest $request): JsonResponse
    {
        $s = Setting::current();
        $now = $this->now($s);
        $date = $now->toDateString();
        $userId = $request->user()->id;

        $attendance = Attendance::where('user_id', $userId)->where('date', $date)->first();

        if (! $attendance || $attendance->check_in_at === null) {
            return response()->json(['message' => 'Anda belum melakukan check-in hari ini.'], 409);
        }

        if ($attendance->check_out_at !== null) {
            return response()->json(['message' => 'Anda sudah melakukan check-out hari ini.'], 409);
        }

        if ($geofenceError = $this->geofenceError($request->validated(), $s)) {
            return $geofenceError;
        }

        if (! $this->afterTime($now, $s->check_out_start, $s)) {
            return response()->json([
                'message' => 'Belum waktunya check-out (mulai '.$this->hhmm($s->check_out_start).').',
            ], 422);
        }

        $attendance->update([
            'check_out_at' => $now,
            'check_out_lat' => $request->validated()['lat'],
            'check_out_lng' => $request->validated()['lng'],
            'check_out_address' => $request->input('address'),
        ]);

        return response()->json(['attendance' => new AttendanceResource($attendance->fresh())]);
    }

    public function history(HistoryRequest $request): JsonResponse
    {
        $s = Setting::current();
        $month = $request->validated()['month'] ?? $this->now($s)->format('Y-m');

        [$year, $monthNum] = explode('-', $month);

        $items = Attendance::where('user_id', $request->user()->id)
            ->whereYear('date', (int) $year)
            ->whereMonth('date', (int) $monthNum)
            ->orderByDesc('date')
            ->get();

        return response()->json([
            'data' => AttendanceResource::collection($items),
        ]);
    }

    private function now(Setting $s): Carbon
    {
        return Carbon::now($s->timezone ?: config('app.timezone'));
    }

    private function afterTime(Carbon $now, string $time, Setting $s): bool
    {
        $tz = $s->timezone ?: config('app.timezone');
        $threshold = Carbon::parse($time, $tz)->setDate($now->year, $now->month, $now->day);

        return $now->greaterThanOrEqualTo($threshold);
    }

    private function hhmm(string $time): string
    {
        return substr($time, 0, 5);
    }

    /**
     * Return a 422 JSON response when outside the campus radius, else null.
     */
    private function geofenceError(array $validated, Setting $s): ?JsonResponse
    {
        if ($this->geofence->isWithinRadius((float) $validated['lat'], (float) $validated['lng'], $s)) {
            return null;
        }

        $distance = (int) round($this->geofence->distanceMeters(
            (float) $validated['lat'],
            (float) $validated['lng'],
            (float) $s->campus_lat,
            (float) $s->campus_lng,
        ));

        return response()->json([
            'message' => "Anda di luar area kampus ({$distance} m)",
        ], 422);
    }
}
