<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateSettingRequest;
use App\Models\Setting;

class SettingController extends Controller
{
    public function edit()
    {
        $setting = Setting::firstOrCreate([], [
            'campus_name' => 'Kampus Utama',
            'campus_lat' => -8.1721000,
            'campus_lng' => 113.7000000,
            'radius_meters' => 100,
            'check_in_start' => '07:00:00',
            'late_after' => '07:30:00',
            'check_out_start' => '15:00:00',
            'timezone' => 'Asia/Jakarta',
        ]);

        return view('admin.settings.edit', compact('setting'));
    }

    public function update(UpdateSettingRequest $request)
    {
        $setting = Setting::firstOrCreate([], [
            'campus_name' => 'Kampus Utama',
            'campus_lat' => -8.1721000,
            'campus_lng' => 113.7000000,
            'radius_meters' => 100,
            'check_in_start' => '07:00:00',
            'late_after' => '07:30:00',
            'check_out_start' => '15:00:00',
            'timezone' => 'Asia/Jakarta',
        ]);
        $setting->update($request->validated());

        return redirect()->route('admin.settings.edit')
            ->with('status', 'Pengaturan berhasil disimpan.');
    }
}
