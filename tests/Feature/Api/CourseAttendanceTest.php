<?php

use App\Models\Attendance;
use App\Models\Course;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Laravel\Sanctum\Sanctum;

uses(RefreshDatabase::class);

/** Global campus near Monas; geofence only (no jam columns on settings now). */
function campus(array $overrides = []): Setting
{
    return Setting::factory()->create(array_merge([
        'campus_name' => 'Kampus A',
        'campus_lat' => -6.2000000,
        'campus_lng' => 106.8166660,
        'radius_meters' => 100,
        'timezone' => 'Asia/Jakarta',
    ], $overrides));
}

/** Course with explicit jam windows (06:00 start, 08:00 late, 15:00 check-out). */
function course(array $overrides = []): Course
{
    return Course::factory()->create(array_merge([
        'name' => 'Pemrograman Web',
        'code' => 'IF301',
        'lecturer' => 'Dr. Andi',
        'check_in_start' => '06:00:00',
        'late_after' => '08:00:00',
        'check_out_start' => '15:00:00',
    ], $overrides));
}

const INSIDE = ['lat' => -6.2000000, 'lng' => 106.8166660];
const OUTSIDE = ['lat' => -6.1500000, 'lng' => 106.8166660]; // ~5.5 km away

afterEach(fn () => Carbon::setTestNow());

it('lists all courses with today status for the student', function () {
    campus();
    $c1 = course(['code' => 'IF301']);
    $c2 = course(['code' => 'IF302', 'name' => 'Basis Data']);
    Carbon::setTestNow(Carbon::parse('2026-06-22 07:00:00', 'Asia/Jakarta'));
    Sanctum::actingAs(User::factory()->create());

    $res = $this->getJson('/api/courses')
        ->assertOk()
        ->assertJsonStructure(['data' => [[
            'id', 'name', 'code', 'lecturer',
            'check_in_start', 'late_after', 'check_out_start',
            'today' => ['has_check_in', 'has_check_out', 'can_check_in', 'can_check_out', 'attendance'],
        ]]]);

    expect($res->json('data'))->toHaveCount(2);
    // 07:00 is after course check_in_start 06:00 and no row yet -> can_check_in true
    expect(collect($res->json('data'))->firstWhere('code', 'IF301')['today']['can_check_in'])->toBeTrue();
});

it('returns today detail for a single course', function () {
    campus();
    $c = course();
    Carbon::setTestNow(Carbon::parse('2026-06-22 07:00:00', 'Asia/Jakarta'));
    Sanctum::actingAs(User::factory()->create());

    $this->getJson("/api/courses/{$c->id}/today")
        ->assertOk()
        ->assertJsonPath('id', $c->id)
        ->assertJsonPath('code', 'IF301')
        ->assertJsonPath('check_in_start', '06:00')
        ->assertJsonPath('today.has_check_in', false)
        ->assertJsonPath('today.can_check_in', true)
        ->assertJsonPath('today.can_check_out', false)
        ->assertJsonPath('today.attendance', null);
});

it('checks in inside the radius and on time -> 201 tepat_waktu', function () {
    campus();
    $c = course();
    Carbon::setTestNow(Carbon::parse('2026-06-22 07:30:00', 'Asia/Jakarta'));
    $user = User::factory()->create();
    Sanctum::actingAs($user);

    $this->postJson("/api/courses/{$c->id}/check-in", INSIDE)
        ->assertCreated()
        ->assertJsonStructure(['attendance' => [
            'id', 'course_id', 'course' => ['id', 'name', 'code'], 'date',
            'check_in_at', 'check_in_lat', 'check_in_lng', 'check_in_address',
            'check_in_status', 'check_out_at', 'check_out_lat', 'check_out_lng', 'check_out_address',
        ]])
        ->assertJsonPath('attendance.course_id', $c->id)
        ->assertJsonPath('attendance.check_in_status', 'tepat_waktu')
        ->assertJsonPath('attendance.date', '2026-06-22');

    $this->assertDatabaseHas('attendances', [
        'user_id' => $user->id,
        'course_id' => $c->id,
        'date' => '2026-06-22',
        'check_in_status' => 'tepat_waktu',
    ]);
});

it('check-in status uses the per-course late_after', function () {
    campus();
    $strict = course(['code' => 'IF301', 'late_after' => '07:30:00']);
    $lenient = course(['code' => 'IF302', 'late_after' => '09:00:00']);
    Carbon::setTestNow(Carbon::parse('2026-06-22 08:00:00', 'Asia/Jakarta'));
    Sanctum::actingAs(User::factory()->create());

    $this->postJson("/api/courses/{$strict->id}/check-in", INSIDE)
        ->assertCreated()
        ->assertJsonPath('attendance.check_in_status', 'terlambat');

    $this->postJson("/api/courses/{$lenient->id}/check-in", INSIDE)
        ->assertCreated()
        ->assertJsonPath('attendance.check_in_status', 'tepat_waktu');
});

it('rejects check-in outside the global radius -> 422', function () {
    campus();
    $c = course();
    Carbon::setTestNow(Carbon::parse('2026-06-22 07:30:00', 'Asia/Jakarta'));
    Sanctum::actingAs(User::factory()->create());

    $res = $this->postJson("/api/courses/{$c->id}/check-in", OUTSIDE)
        ->assertStatus(422);

    expect($res->json('message'))->toContain('luar area kampus');
});

it('rejects check-in before the course check_in_start -> 422', function () {
    campus();
    $c = course(['check_in_start' => '06:00:00']);
    Carbon::setTestNow(Carbon::parse('2026-06-22 05:30:00', 'Asia/Jakarta'));
    Sanctum::actingAs(User::factory()->create());

    $this->postJson("/api/courses/{$c->id}/check-in", INSIDE)
        ->assertStatus(422)
        ->assertJsonPath('message', 'Belum waktunya check-in (mulai 06:00).');
});

it('rejects a second check-in for the same course/day -> 409', function () {
    campus();
    $c = course();
    Carbon::setTestNow(Carbon::parse('2026-06-22 07:30:00', 'Asia/Jakarta'));
    Sanctum::actingAs(User::factory()->create());

    $this->postJson("/api/courses/{$c->id}/check-in", INSIDE)->assertCreated();
    $this->postJson("/api/courses/{$c->id}/check-in", INSIDE)
        ->assertStatus(409)
        ->assertJsonPath('message', 'Anda sudah melakukan check-in untuk mata kuliah ini hari ini.');
});

it('allows check-in for a different course on the same day', function () {
    campus();
    $a = course(['code' => 'IF301']);
    $b = course(['code' => 'IF302', 'name' => 'Basis Data']);
    Carbon::setTestNow(Carbon::parse('2026-06-22 07:30:00', 'Asia/Jakarta'));
    Sanctum::actingAs(User::factory()->create());

    $this->postJson("/api/courses/{$a->id}/check-in", INSIDE)->assertCreated();
    $this->postJson("/api/courses/{$b->id}/check-in", INSIDE)->assertCreated();

    expect(Attendance::count())->toBe(2);
});

it('validates that lat and lng are required on check-in', function () {
    campus();
    $c = course();
    Sanctum::actingAs(User::factory()->create());

    $this->postJson("/api/courses/{$c->id}/check-in", [])
        ->assertStatus(422)
        ->assertJsonValidationErrors(['lat', 'lng']);
});

it('checks out after check-in inside radius and within the course window -> 200', function () {
    campus();
    $c = course(['check_out_start' => '15:00:00']);
    $user = User::factory()->create();
    Sanctum::actingAs($user);

    Carbon::setTestNow(Carbon::parse('2026-06-22 07:30:00', 'Asia/Jakarta'));
    $this->postJson("/api/courses/{$c->id}/check-in", INSIDE)->assertCreated();

    Carbon::setTestNow(Carbon::parse('2026-06-22 16:00:00', 'Asia/Jakarta'));
    $this->postJson("/api/courses/{$c->id}/check-out", INSIDE)
        ->assertOk()
        ->assertJsonPath('attendance.check_out_at', fn ($v) => $v !== null);

    expect(Attendance::first()->check_out_at)->not->toBeNull();
});

it('rejects check-out before the course check_out_start -> 422', function () {
    campus();
    $c = course(['check_out_start' => '15:00:00']);
    $user = User::factory()->create();
    Sanctum::actingAs($user);

    Carbon::setTestNow(Carbon::parse('2026-06-22 07:30:00', 'Asia/Jakarta'));
    $this->postJson("/api/courses/{$c->id}/check-in", INSIDE)->assertCreated();

    Carbon::setTestNow(Carbon::parse('2026-06-22 10:00:00', 'Asia/Jakarta'));
    $this->postJson("/api/courses/{$c->id}/check-out", INSIDE)
        ->assertStatus(422)
        ->assertJsonPath('message', 'Belum waktunya check-out (mulai 15:00).');
});

it('rejects check-out without a prior check-in -> 409', function () {
    campus();
    $c = course();
    Carbon::setTestNow(Carbon::parse('2026-06-22 16:00:00', 'Asia/Jakarta'));
    Sanctum::actingAs(User::factory()->create());

    $this->postJson("/api/courses/{$c->id}/check-out", INSIDE)
        ->assertStatus(409)
        ->assertJsonPath('message', 'Anda belum melakukan check-in untuk mata kuliah ini hari ini.');
});

it('rejects a second check-out for the same course/day -> 409', function () {
    campus();
    $c = course();
    $user = User::factory()->create();
    Sanctum::actingAs($user);

    Carbon::setTestNow(Carbon::parse('2026-06-22 07:30:00', 'Asia/Jakarta'));
    $this->postJson("/api/courses/{$c->id}/check-in", INSIDE)->assertCreated();

    Carbon::setTestNow(Carbon::parse('2026-06-22 16:00:00', 'Asia/Jakarta'));
    $this->postJson("/api/courses/{$c->id}/check-out", INSIDE)->assertOk();
    $this->postJson("/api/courses/{$c->id}/check-out", INSIDE)
        ->assertStatus(409)
        ->assertJsonPath('message', 'Anda sudah melakukan check-out untuk mata kuliah ini hari ini.');
});

it('returns history filtered by month with course nested', function () {
    campus();
    $c = course();
    $user = User::factory()->create();
    Sanctum::actingAs($user);

    Attendance::factory()->for($user)->for($c)->create(['date' => '2026-06-01']);
    Attendance::factory()->for($user)->for($c)->create(['date' => '2026-06-15']);
    Attendance::factory()->for($user)->for($c)->create(['date' => '2026-05-20']); // other month
    Attendance::factory()->for(User::factory())->for($c)->create(['date' => '2026-06-10']); // other user

    $res = $this->getJson('/api/attendance/history?month=2026-06')
        ->assertOk()
        ->assertJsonStructure(['data' => [[
            'id', 'course_id', 'course' => ['id', 'name', 'code'], 'date', 'check_in_status',
        ]]]);

    expect($res->json('data'))->toHaveCount(2);
    expect($res->json('data.0.course.code'))->toBe('IF301');
});

it('filters history by course_id', function () {
    campus();
    $a = course(['code' => 'IF301']);
    $b = course(['code' => 'IF302', 'name' => 'Basis Data']);
    $user = User::factory()->create();
    Sanctum::actingAs($user);

    Attendance::factory()->for($user)->for($a)->create(['date' => '2026-06-01']);
    Attendance::factory()->for($user)->for($b)->create(['date' => '2026-06-02']);

    $res = $this->getJson("/api/attendance/history?month=2026-06&course_id={$a->id}")
        ->assertOk();

    expect($res->json('data'))->toHaveCount(1);
    expect($res->json('data.0.course_id'))->toBe($a->id);
});

it('blocks all course endpoints without a token', function () {
    campus();
    $c = course();
    $this->getJson('/api/courses')->assertUnauthorized();
    $this->getJson("/api/courses/{$c->id}/today")->assertUnauthorized();
    $this->postJson("/api/courses/{$c->id}/check-in", INSIDE)->assertUnauthorized();
    $this->postJson("/api/courses/{$c->id}/check-out", INSIDE)->assertUnauthorized();
    $this->getJson('/api/attendance/history')->assertUnauthorized();
});
