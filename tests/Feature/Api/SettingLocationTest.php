<?php

use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;

uses(RefreshDatabase::class);

it('returns the campus location config for an authenticated user', function () {
    Setting::factory()->create([
        'campus_name' => 'Kampus A',
        'campus_lat' => -6.2000000,
        'campus_lng' => 106.8166660,
        'radius_meters' => 100,
        'check_in_start' => '06:00:00',
        'late_after' => '08:00:00',
        'check_out_start' => '15:00:00',
        'timezone' => 'Asia/Jakarta',
    ]);
    Sanctum::actingAs(User::factory()->create());

    $this->getJson('/api/settings/location')
        ->assertOk()
        ->assertJsonStructure([
            'campus_name', 'campus_lat', 'campus_lng', 'radius_meters',
            'check_in_start', 'late_after', 'check_out_start', 'timezone',
        ])
        ->assertJsonPath('campus_name', 'Kampus A')
        ->assertJsonPath('radius_meters', 100)
        ->assertJsonPath('timezone', 'Asia/Jakarta')
        ->assertJsonPath('check_in_start', '06:00')
        ->assertJsonPath('late_after', '08:00')
        ->assertJsonPath('check_out_start', '15:00');
});

it('blocks settings access without a token', function () {
    $this->getJson('/api/settings/location')->assertUnauthorized();
});
