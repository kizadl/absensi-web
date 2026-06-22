<?php

namespace Database\Factories;

use App\Models\Attendance;
use App\Models\Course;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Attendance>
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
        // Static counter ensures each factory-built row gets a distinct date,
        // preventing UNIQUE(user_id, course_id, date) violations when bulk-creating
        // multiple attendances for the same user+course (e.g. pagination tests).
        static $seq = 0;
        $date = now()->subDays($seq++)->toDateString();
        $checkIn = \DateTime::createFromFormat('Y-m-d H:i', $date.' 07:'.str_pad((string) fake()->numberBetween(0, 59), 2, '0', STR_PAD_LEFT));

        return [
            'user_id' => User::factory(),
            'course_id' => Course::factory(),
            'date' => $date,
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
