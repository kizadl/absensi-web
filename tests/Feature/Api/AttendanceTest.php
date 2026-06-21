<?php

use App\Models\Attendance;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Laravel\Sanctum\Sanctum;

uses(RefreshDatabase::class);

/** Campus near Monas; default time window 06:00 start, 08:00 late, 15:00 check-out. */
function campus(array $overrides = []): Setting
{
    return Setting::factory()->create(array_merge([
        'campus_name' => 'Kampus A',
        'campus_lat' => -6.2000000,
        'campus_lng' => 106.8166660,
        'radius_meters' => 100,
        'check_in_start' => '06:00:00',
        'late_after' => '08:00:00',
        'check_out_start' => '15:00:00',
        'timezone' => 'Asia/Jakarta',
    ], $overrides));
}

/** Coordinates inside the radius (same point) and far outside. */
const INSIDE = ['lat' => -6.2000000, 'lng' => 106.8166660];
const OUTSIDE = ['lat' => -6.1500000, 'lng' => 106.8166660]; // ~5.5 km away

afterEach(fn () => Carbon::setTestNow());

it('reports today state with no attendance row', function () {
    campus();
    Carbon::setTestNow(Carbon::parse('2026-06-21 07:00:00', 'Asia/Jakarta'));
    Sanctum::actingAs(User::factory()->create());

    $this->getJson('/api/attendance/today')
        ->assertOk()
        ->assertJsonPath('date', '2026-06-21')
        ->assertJsonPath('has_check_in', false)
        ->assertJsonPath('has_check_out', false)
        ->assertJsonPath('can_check_in', true)
        ->assertJsonPath('can_check_out', false)
        ->assertJsonPath('attendance', null);
});

it('today reports can_check_out=false after check-in but before check_out_start', function () {
    campus(); // check_out_start = 15:00
    $user = User::factory()->create();
    Sanctum::actingAs($user);

    // Check in on time first.
    Carbon::setTestNow(Carbon::parse('2026-06-21 07:30:00', 'Asia/Jakarta'));
    $this->postJson('/api/attendance/check-in', INSIDE)->assertCreated();

    // Now it is after check-in but before the 15:00 check-out window opens.
    Carbon::setTestNow(Carbon::parse('2026-06-21 10:00:00', 'Asia/Jakarta'));
    $this->getJson('/api/attendance/today')
        ->assertOk()
        ->assertJsonPath('has_check_in', true)
        ->assertJsonPath('has_check_out', false)
        ->assertJsonPath('can_check_out', false);
});

it('today reports can_check_out=true after check_out_start when checked in but not out', function () {
    campus(); // check_out_start = 15:00
    $user = User::factory()->create();
    Sanctum::actingAs($user);

    Carbon::setTestNow(Carbon::parse('2026-06-21 07:30:00', 'Asia/Jakarta'));
    $this->postJson('/api/attendance/check-in', INSIDE)->assertCreated();

    // Now the check-out window is open.
    Carbon::setTestNow(Carbon::parse('2026-06-21 15:30:00', 'Asia/Jakarta'));
    $this->getJson('/api/attendance/today')
        ->assertOk()
        ->assertJsonPath('has_check_in', true)
        ->assertJsonPath('has_check_out', false)
        ->assertJsonPath('can_check_out', true);
});

it('checks in inside the radius and on time -> 201 tepat_waktu', function () {
    campus();
    Carbon::setTestNow(Carbon::parse('2026-06-21 07:30:00', 'Asia/Jakarta'));
    $user = User::factory()->create();
    Sanctum::actingAs($user);

    $this->postJson('/api/attendance/check-in', INSIDE)
        ->assertCreated()
        ->assertJsonStructure(['attendance' => [
            'id', 'date', 'check_in_at', 'check_in_lat', 'check_in_lng',
            'check_in_address', 'check_in_status', 'check_out_at',
            'check_out_lat', 'check_out_lng', 'check_out_address',
        ]])
        ->assertJsonPath('attendance.check_in_status', 'tepat_waktu')
        ->assertJsonPath('attendance.date', '2026-06-21');

    $this->assertDatabaseHas('attendances', [
        'user_id' => $user->id,
        'date' => '2026-06-21',
        'check_in_status' => 'tepat_waktu',
    ]);
});

it('checks in after late_after -> 201 terlambat', function () {
    campus();
    Carbon::setTestNow(Carbon::parse('2026-06-21 08:30:00', 'Asia/Jakarta'));
    Sanctum::actingAs(User::factory()->create());

    $this->postJson('/api/attendance/check-in', INSIDE)
        ->assertCreated()
        ->assertJsonPath('attendance.check_in_status', 'terlambat');
});

it('rejects check-in outside the radius -> 422 with distance message', function () {
    campus();
    Carbon::setTestNow(Carbon::parse('2026-06-21 07:30:00', 'Asia/Jakarta'));
    Sanctum::actingAs(User::factory()->create());

    $res = $this->postJson('/api/attendance/check-in', OUTSIDE)
        ->assertStatus(422);

    expect($res->json('message'))->toContain('luar area kampus');
});

it('rejects check-in before check_in_start -> 422', function () {
    campus();
    Carbon::setTestNow(Carbon::parse('2026-06-21 05:30:00', 'Asia/Jakarta'));
    Sanctum::actingAs(User::factory()->create());

    $this->postJson('/api/attendance/check-in', INSIDE)
        ->assertStatus(422)
        ->assertJsonPath('message', 'Belum waktunya check-in (mulai 06:00).');
});

it('rejects a second check-in on the same day -> 409', function () {
    campus();
    Carbon::setTestNow(Carbon::parse('2026-06-21 07:30:00', 'Asia/Jakarta'));
    $user = User::factory()->create();
    Sanctum::actingAs($user);

    $this->postJson('/api/attendance/check-in', INSIDE)->assertCreated();
    $this->postJson('/api/attendance/check-in', INSIDE)
        ->assertStatus(409)
        ->assertJsonPath('message', 'Anda sudah melakukan check-in hari ini.');
});

it('validates that lat and lng are required', function () {
    campus();
    Sanctum::actingAs(User::factory()->create());

    $this->postJson('/api/attendance/check-in', [])
        ->assertStatus(422)
        ->assertJsonValidationErrors(['lat', 'lng']);
});

it('checks out after check-in inside radius and within window -> 200', function () {
    campus();
    $user = User::factory()->create();
    Sanctum::actingAs($user);

    Carbon::setTestNow(Carbon::parse('2026-06-21 07:30:00', 'Asia/Jakarta'));
    $this->postJson('/api/attendance/check-in', INSIDE)->assertCreated();

    Carbon::setTestNow(Carbon::parse('2026-06-21 16:00:00', 'Asia/Jakarta'));
    $this->postJson('/api/attendance/check-out', INSIDE)
        ->assertOk()
        ->assertJsonPath('attendance.check_out_at', fn ($v) => $v !== null);

    $this->assertDatabaseHas('attendances', [
        'user_id' => $user->id,
        'date' => '2026-06-21',
    ]);
    expect(Attendance::first()->check_out_at)->not->toBeNull();
});

it('rejects check-out before check_out_start -> 422', function () {
    campus();
    $user = User::factory()->create();
    Sanctum::actingAs($user);

    Carbon::setTestNow(Carbon::parse('2026-06-21 07:30:00', 'Asia/Jakarta'));
    $this->postJson('/api/attendance/check-in', INSIDE)->assertCreated();

    Carbon::setTestNow(Carbon::parse('2026-06-21 10:00:00', 'Asia/Jakarta'));
    $this->postJson('/api/attendance/check-out', INSIDE)
        ->assertStatus(422)
        ->assertJsonPath('message', 'Belum waktunya check-out (mulai 15:00).');
});

it('rejects check-out without a prior check-in -> 409', function () {
    campus();
    Carbon::setTestNow(Carbon::parse('2026-06-21 16:00:00', 'Asia/Jakarta'));
    Sanctum::actingAs(User::factory()->create());

    $this->postJson('/api/attendance/check-out', INSIDE)
        ->assertStatus(409)
        ->assertJsonPath('message', 'Anda belum melakukan check-in hari ini.');
});

it('rejects a second check-out on the same day -> 409', function () {
    campus();
    $user = User::factory()->create();
    Sanctum::actingAs($user);

    Carbon::setTestNow(Carbon::parse('2026-06-21 07:30:00', 'Asia/Jakarta'));
    $this->postJson('/api/attendance/check-in', INSIDE)->assertCreated();

    Carbon::setTestNow(Carbon::parse('2026-06-21 16:00:00', 'Asia/Jakarta'));
    $this->postJson('/api/attendance/check-out', INSIDE)->assertOk();
    $this->postJson('/api/attendance/check-out', INSIDE)
        ->assertStatus(409)
        ->assertJsonPath('message', 'Anda sudah melakukan check-out hari ini.');
});

it('returns history filtered by month', function () {
    campus();
    $user = User::factory()->create();
    Sanctum::actingAs($user);

    Attendance::factory()->for($user)->create(['date' => '2026-06-01']);
    Attendance::factory()->for($user)->create(['date' => '2026-06-15']);
    Attendance::factory()->for($user)->create(['date' => '2026-05-20']); // different month
    // another user's row in the same month must not leak
    Attendance::factory()->for(User::factory())->create(['date' => '2026-06-10']);

    $res = $this->getJson('/api/attendance/history?month=2026-06')
        ->assertOk()
        ->assertJsonStructure(['data' => [['id', 'date', 'check_in_at', 'check_in_status', 'check_out_at']]]);

    expect($res->json('data'))->toHaveCount(2);
    $dates = collect($res->json('data'))->pluck('date')->all();
    expect($dates)->toContain('2026-06-15')->toContain('2026-06-01')->not->toContain('2026-05-20');
});

it('defaults history to the current month when no param given', function () {
    campus();
    $user = User::factory()->create();
    Sanctum::actingAs($user);
    Carbon::setTestNow(Carbon::parse('2026-06-21 09:00:00', 'Asia/Jakarta'));

    Attendance::factory()->for($user)->create(['date' => '2026-06-05']);
    Attendance::factory()->for($user)->create(['date' => '2026-04-05']);

    $res = $this->getJson('/api/attendance/history')->assertOk();
    expect($res->json('data'))->toHaveCount(1);
    expect($res->json('data.0.date'))->toBe('2026-06-05');
});

it('blocks all attendance endpoints without a token', function () {
    campus();
    $this->getJson('/api/attendance/today')->assertUnauthorized();
    $this->postJson('/api/attendance/check-in', INSIDE)->assertUnauthorized();
    $this->postJson('/api/attendance/check-out', INSIDE)->assertUnauthorized();
    $this->getJson('/api/attendance/history')->assertUnauthorized();
});
