<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class PresensiController extends Controller
{
    public static function filteredQuery(Request $request): Builder
    {
        return Attendance::query()
            ->with('user')
            ->when($request->filled('tanggal_dari'), fn ($q) =>
                $q->whereDate('date', '>=', $request->date('tanggal_dari')))
            ->when($request->filled('tanggal_sampai'), fn ($q) =>
                $q->whereDate('date', '<=', $request->date('tanggal_sampai')))
            ->when($request->filled('mahasiswa_id'), fn ($q) =>
                $q->where('user_id', $request->integer('mahasiswa_id')))
            ->when($request->filled('status'), fn ($q) =>
                $q->where('check_in_status', $request->string('status')->toString()))
            ->orderByDesc('date');
    }

    public function index(Request $request)
    {
        $presensi = self::filteredQuery($request)->paginate(20)->withQueryString();
        $mahasiswaList = User::where('role', 'mahasiswa')->orderBy('name')->get(['id', 'name']);

        return view('admin.presensi.index', compact('presensi', 'mahasiswaList'));
    }

    public function show(Attendance $attendance)
    {
        $attendance->load('user');
        $setting = Setting::current();

        return view('admin.presensi.show', compact('attendance', 'setting'));
    }
}
