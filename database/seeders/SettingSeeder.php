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
                'timezone' => 'Asia/Jakarta',
            ],
        );
    }
}
