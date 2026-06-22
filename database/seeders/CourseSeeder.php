<?php

namespace Database\Seeders;

use App\Models\Course;
use Illuminate\Database\Seeder;

class CourseSeeder extends Seeder
{
    public function run(): void
    {
        $courses = [
            ['name' => 'Pemrograman Web', 'code' => 'IF301', 'lecturer' => 'Dr. Andi Wijaya',
                'check_in_start' => '07:00:00', 'late_after' => '07:30:00', 'check_out_start' => '15:00:00'],
            ['name' => 'Basis Data', 'code' => 'IF302', 'lecturer' => 'Siti Nurhaliza, M.Kom',
                'check_in_start' => '08:00:00', 'late_after' => '08:15:00', 'check_out_start' => '11:00:00'],
            ['name' => 'Jaringan Komputer', 'code' => 'IF303', 'lecturer' => 'Budi Santoso, M.T',
                'check_in_start' => '13:00:00', 'late_after' => '13:30:00', 'check_out_start' => '16:00:00'],
        ];

        foreach ($courses as $course) {
            Course::updateOrCreate(['code' => $course['code']], $course);
        }
    }
}
