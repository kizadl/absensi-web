<?php

namespace Database\Factories;

use App\Models\Setting;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Setting>
 */
class SettingFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'campus_name' => 'Kampus Utama',
            'campus_lat' => -8.1721000,
            'campus_lng' => 113.7000000,
            'radius_meters' => 100,
            'timezone' => 'Asia/Jakarta',
        ];
    }
}
