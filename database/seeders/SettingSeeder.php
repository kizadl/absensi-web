<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        Setting::updateOrCreate(
            ['id' => 1],
            [
                'campus_name' => 'Kampus Utama',
                'campus_lat' => -8.1721000,
                'campus_lng' => 113.7000000,
                'radius_meters' => 100,
                'check_in_start' => '07:00:00',
                'late_after' => '07:30:00',
                'check_out_start' => '15:00:00',
                'timezone' => 'Asia/Jakarta',
            ],
        );
    }
}
