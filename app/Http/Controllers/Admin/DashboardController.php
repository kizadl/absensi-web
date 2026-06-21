<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Setting;
use App\Models\User;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $setting = Setting::query()->first();
        $tz = $setting?->timezone ?? 'Asia/Jakarta';
        $today = Carbon::now($tz)->toDateString();

        $totalMahasiswa = User::where('role', 'mahasiswa')->count();
        $hadirHariIni = Attendance::whereDate('date', $today)
            ->whereNotNull('check_in_at')->count();
        $terlambatHariIni = Attendance::whereDate('date', $today)
            ->where('check_in_status', 'terlambat')->count();
        $belumAbsen = max($totalMahasiswa - $hadirHariIni, 0);

        $chartLabels = [];
        $chartData = [];
        for ($i = 6; $i >= 0; $i--) {
            $day = Carbon::now($tz)->subDays($i);
            $chartLabels[] = $day->isoFormat('DD MMM');
            $chartData[] = Attendance::whereDate('date', $day->toDateString())
                ->whereNotNull('check_in_at')->count();
        }

        return view('admin.dashboard', compact(
            'hadirHariIni', 'terlambatHariIni', 'totalMahasiswa', 'belumAbsen',
            'chartLabels', 'chartData'
        ));
    }
}
