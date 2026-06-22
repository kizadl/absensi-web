<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Course;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class PresensiController extends Controller
{
    public static function filteredQuery(Request $request): Builder
    {
        return Attendance::query()
            ->with(['user', 'course'])
            ->when($request->filled('tanggal_dari'), fn ($q) => $q->whereDate('date', '>=', $request->date('tanggal_dari')))
            ->when($request->filled('tanggal_sampai'), fn ($q) => $q->whereDate('date', '<=', $request->date('tanggal_sampai')))
            ->when($request->filled('mahasiswa_id'), fn ($q) => $q->where('user_id', $request->integer('mahasiswa_id')))
            ->when($request->filled('course_id'), fn ($q) => $q->where('course_id', $request->integer('course_id')))
            ->when($request->filled('status'), fn ($q) => $q->where('check_in_status', $request->string('status')->toString()))
            ->orderByDesc('date');
    }

    public function index(Request $request)
    {
        $presensi = self::filteredQuery($request)->paginate(10)->withQueryString();
        $selectedMahasiswa = $request->filled('mahasiswa_id')
            ? User::where('role', 'mahasiswa')->find($request->integer('mahasiswa_id'))
            : null;
        $courses = Course::orderBy('code')->get(['id', 'name', 'code']);

        return view('admin.presensi.index', compact('presensi', 'selectedMahasiswa', 'courses'));
    }

    public function searchMahasiswa(Request $request)
    {
        $q = trim((string) $request->string('q'));
        if (strlen($q) < 2) {
            return response()->json([]);
        }

        $results = User::where('role', 'mahasiswa')
            ->where(fn ($w) => $w->where('name', 'like', "%{$q}%")->orWhere('nim', 'like', "%{$q}%"))
            ->limit(10)
            ->get(['id', 'name', 'nim']);

        return response()->json($results);
    }

    public function show(Attendance $attendance)
    {
        $attendance->load('user', 'course');
        $setting = Setting::current();

        return view('admin.presensi.show', compact('attendance', 'setting'));
    }
}
