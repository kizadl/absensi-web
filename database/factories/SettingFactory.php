<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Setting>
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
            'check_in_start' => '07:00:00',
            'late_after' => '07:30:00',
            'check_out_start' => '15:00:00',
            'timezone' => 'Asia/Jakarta',
        ];
    }
}
