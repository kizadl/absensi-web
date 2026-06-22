<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\AttendanceCheckRequest;
use App\Http\Resources\AttendanceResource;
use App\Http\Resources\CourseResource;
use App\Models\Attendance;
use App\Models\Course;
use App\Models\Setting;
use App\Services\AttendanceStatusService;
use App\Services\GeofenceService;
use Carbon\Carbon;
use Carbon\CarbonInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    public function __construct(
        private GeofenceService $geofence,
        private AttendanceStatusService $status,
    ) {}

    /**
     * GET /api/courses — all courses, each with this student's today status.
     */
    public function index(Request $request): JsonResponse
    {
        $s = Setting::current();
        $now = $this->now($s);
        $date = $now->toDateString();

        $courses = Course::query()->orderBy('name')->get();

        $attendances = Attendance::where('user_id', $request->user()->id)
            ->where('date', $date)
            ->get()
            ->keyBy('course_id');

        $data = $courses->map(function (Course $course) use ($attendances, $now, $s) {
            $attendance = $attendances->get($course->id);

            return array_merge(
                (new CourseResource($course))->toArray(request()),
                ['today' => $this->todayState($course, $attendance, $now, $s)],
            );
        });

        return response()->json(['data' => $data]);
    }

    /**
     * GET /api/courses/{course}/today — single course + today status.
     */
    public function today(Request $request, Course $course): JsonResponse
    {
        $s = Setting::current();
        $now = $this->now($s);

        $attendance = Attendance::where('user_id', $request->user()->id)
            ->where('course_id', $course->id)
            ->where('date', $now->toDateString())
            ->first();

        return response()->json(array_merge(
            (new CourseResource($course))->toArray($request),
            ['today' => $this->todayState($course, $attendance, $now, $s)],
        ));
    }

    public function checkIn(AttendanceCheckRequest $request, Course $course): JsonResponse
    {
        $s = Setting::current();
        $now = $this->now($s);
        $date = $now->toDateString();
        $userId = $request->user()->id;

        $existing = Attendance::where('user_id', $userId)
            ->where('course_id', $course->id)
            ->where('date', $date)
            ->first();

        if ($existing && $existing->check_in_at !== null) {
            return response()->json([
                'message' => 'Anda sudah melakukan check-in untuk mata kuliah ini hari ini.',
            ], 409);
        }

        if ($geofenceError = $this->geofenceError($request->validated(), $s)) {
            return $geofenceError;
        }

        if (! $this->afterTime($now, $course->check_in_start, $s)) {
            return response()->json([
                'message' => 'Belum waktunya check-in (mulai '.$this->hhmm($course->check_in_start).').',
            ], 422);
        }

        $attendance = Attendance::updateOrCreate(
            ['user_id' => $userId, 'course_id' => $course->id, 'date' => $date],
            [
                'check_in_at' => $now,
                'check_in_lat' => $request->validated()['lat'],
                'check_in_lng' => $request->validated()['lng'],
                'check_in_address' => $request->input('address'),
                'check_in_status' => $this->status->checkInStatus($now, $course),
            ],
        );

        return response()->json([
            'attendance' => new AttendanceResource($attendance->load('course')),
        ], 201);
    }

    public function checkOut(AttendanceCheckRequest $request, Course $course): JsonResponse
    {
        $s = Setting::current();
        $now = $this->now($s);
        $date = $now->toDateString();
        $userId = $request->user()->id;

        $attendance = Attendance::where('user_id', $userId)
            ->where('course_id', $course->id)
            ->where('date', $date)
            ->first();

        if (! $attendance || $attendance->check_in_at === null) {
            return response()->json([
                'message' => 'Anda belum melakukan check-in untuk mata kuliah ini hari ini.',
            ], 409);
        }

        if ($attendance->check_out_at !== null) {
            return response()->json([
                'message' => 'Anda sudah melakukan check-out untuk mata kuliah ini hari ini.',
            ], 409);
        }

        if ($geofenceError = $this->geofenceError($request->validated(), $s)) {
            return $geofenceError;
        }

        if (! $this->afterTime($now, $course->check_out_start, $s)) {
            return response()->json([
                'message' => 'Belum waktunya check-out (mulai '.$this->hhmm($course->check_out_start).').',
            ], 422);
        }

        $attendance->update([
            'check_out_at' => $now,
            'check_out_lat' => $request->validated()['lat'],
            'check_out_lng' => $request->validated()['lng'],
            'check_out_address' => $request->input('address'),
        ]);

        return response()->json([
            'attendance' => new AttendanceResource($attendance->fresh()->load('course')),
        ]);
    }

    /**
     * @return array{has_check_in: bool, has_check_out: bool, can_check_in: bool, can_check_out: bool, attendance: AttendanceResource|null}
     */
    private function todayState(Course $course, ?Attendance $attendance, Carbon $now, Setting $s): array
    {
        $hasCheckIn = $attendance && $attendance->check_in_at !== null;
        $hasCheckOut = $attendance && $attendance->check_out_at !== null;

        return [
            'has_check_in' => (bool) $hasCheckIn,
            'has_check_out' => (bool) $hasCheckOut,
            'can_check_in' => ! $hasCheckIn && $this->afterTime($now, $course->check_in_start, $s),
            'can_check_out' => $hasCheckIn && ! $hasCheckOut && $this->afterTime($now, $course->check_out_start, $s),
            'attendance' => $attendance ? new AttendanceResource($attendance->setRelation('course', $course)) : null,
        ];
    }

    private function now(Setting $s): Carbon
    {
        return Carbon::now($s->timezone ?: config('app.timezone'));
    }

    private function afterTime(Carbon $now, mixed $time, Setting $s): bool
    {
        $tz = $s->timezone ?: config('app.timezone');
        $threshold = Carbon::parse($this->hhmms($time), $tz)
            ->setDate($now->year, $now->month, $now->day);

        return $now->greaterThanOrEqualTo($threshold);
    }

    private function hhmm(mixed $time): string
    {
        return Carbon::parse($this->hhmms($time))->format('H:i');
    }

    /**
     * Normalize a time value (string or casted Carbon) to "HH:MM:SS".
     */
    private function hhmms(mixed $time): string
    {
        return $time instanceof CarbonInterface
            ? $time->format('H:i:s')
            : (string) $time;
    }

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
