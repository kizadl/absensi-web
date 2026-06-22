<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\HistoryRequest;
use App\Http\Resources\AttendanceResource;
use App\Models\Attendance;
use App\Models\Setting;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;

class AttendanceController extends Controller
{
    public function history(HistoryRequest $request): JsonResponse
    {
        $s = Setting::current();
        $month = $request->validated()['month'] ?? Carbon::now($s->timezone ?: config('app.timezone'))->format('Y-m');

        [$year, $monthNum] = explode('-', $month);

        $items = Attendance::with('course')
            ->where('user_id', $request->user()->id)
            ->whereYear('date', (int) $year)
            ->whereMonth('date', (int) $monthNum)
            ->when($request->validated()['course_id'] ?? null, fn ($q, $courseId) => $q->where('course_id', $courseId))
            ->orderByDesc('date')
            ->get();

        return response()->json([
            'data' => AttendanceResource::collection($items),
        ]);
    }
}
