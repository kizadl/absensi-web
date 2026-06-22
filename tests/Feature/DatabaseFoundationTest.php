<?php

use App\Models\Attendance;
use App\Models\Course;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;

uses(RefreshDatabase::class);

it('runs all seeders and exposes the expected default rows', function () {
    $this->seed();

    // Admin seeded with the contract credentials.
    $admin = User::where('username', 'admin')->first();
    expect($admin)->not->toBeNull()
        ->and($admin->role)->toBe('admin')
        ->and($admin->email)->toBe('admin@kampus.ac.id');

    // Sample student seeded.
    $adit = User::where('username', 'adit')->first();
    expect($adit)->not->toBeNull()
        ->and($adit->role)->toBe('mahasiswa');

    // Single settings row with contract defaults, reachable via current().
    $setting = Setting::current();
    expect((float) $setting->campus_lat)->toBe(-8.1721)
        ->and((float) $setting->campus_lng)->toBe(113.7)
        ->and($setting->radius_meters)->toBe(100)
        ->and($setting->timezone)->toBe('Asia/Jakarta');

    // Three courses seeded with timing and lecturer info.
    $courses = Course::all();
    expect($courses)->toHaveCount(3)
        ->and(Course::where('code', 'IF301')->first())->not->toBeNull()
        ->and(Course::where('code', 'IF302')->first())->not->toBeNull()
        ->and(Course::where('code', 'IF303')->first())->not->toBeNull();
});

it('reads and writes all three models with relations and casts', function () {
    $user = User::factory()->create();
    $course = Course::factory()->create();

    $attendance = Attendance::factory()
        ->checkedOut()
        ->for($user)
        ->for($course)
        ->create(['date' => '2026-06-21']);

    // Relations resolve both ways.
    expect($attendance->user->is($user))->toBeTrue()
        ->and($user->attendances()->count())->toBe(1);

    // Casts: date -> Carbon, datetimes -> Carbon, status enum string.
    $fresh = Attendance::find($attendance->id);
    expect($fresh->date->format('Y-m-d'))->toBe('2026-06-21')
        ->and($fresh->check_in_at)->toBeInstanceOf(Carbon::class)
        ->and($fresh->check_out_at)->toBeInstanceOf(Carbon::class)
        ->and(in_array($fresh->check_in_status, ['tepat_waktu', 'terlambat'], true))->toBeTrue();

    // Unique(user_id, course_id, date) is enforced.
    expect(fn () => Attendance::factory()->for($user)->for($course)->create(['date' => '2026-06-21']))
        ->toThrow(QueryException::class);
});
