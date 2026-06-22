<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateSettingRequest;
use App\Models\Setting;

class SettingController extends Controller
{
    public function edit()
    {
        $setting = $this->setting();

        return view('admin.settings.edit', compact('setting'));
    }

    public function update(UpdateSettingRequest $request)
    {
        $setting = $this->setting();
        $setting->update($request->validated());

        return redirect()->route('admin.settings.edit')
            ->with('status', 'Pengaturan berhasil disimpan.');
    }

    private function setting(): Setting
    {
        return Setting::firstOrCreate([], [
            'campus_name' => 'Kampus Utama',
            'campus_lat' => -8.1721000,
            'campus_lng' => 113.7000000,
            'radius_meters' => 100,
            'timezone' => 'Asia/Jakarta',
        ]);
    }
}
