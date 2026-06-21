<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Attendance>
 */
class AttendanceFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $date = fake()->dateTimeBetween('-30 days', 'now');
        $checkIn = (clone $date)->setTime(7, fake()->numberBetween(0, 59));

        return [
            'user_id' => User::factory(),
            'date' => $checkIn->format('Y-m-d'),
            'check_in_at' => $checkIn,
            'check_in_lat' => -8.1721000,
            'check_in_lng' => 113.7000000,
            'check_in_address' => fake()->address(),
            'check_in_status' => $checkIn->format('H:i') <= '07:30' ? 'tepat_waktu' : 'terlambat',
            'check_out_at' => null,
            'check_out_lat' => null,
            'check_out_lng' => null,
            'check_out_address' => null,
        ];
    }

    /**
     * Indicate that the attendance also has a check-out.
     */
    public function checkedOut(): static
    {
        return $this->state(function (array $attributes) {
            $checkOut = (clone $attributes['check_in_at'])->setTime(15, fake()->numberBetween(0, 59));

            return [
                'check_out_at' => $checkOut,
                'check_out_lat' => -8.1721000,
                'check_out_lng' => 113.7000000,
                'check_out_address' => fake()->address(),
            ];
        });
    }
}
