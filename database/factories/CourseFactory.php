<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Course>
 */
class CourseFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->randomElement([
                'Pemrograman Web', 'Basis Data', 'Jaringan Komputer',
                'Kecerdasan Buatan', 'Sistem Operasi',
            ]),
            'code' => 'IF'.fake()->unique()->numberBetween(100, 999),
            'lecturer' => fake()->name(),
            'check_in_start' => '07:00:00',
            'late_after' => '07:30:00',
            'check_out_start' => '15:00:00',
        ];
    }
}
