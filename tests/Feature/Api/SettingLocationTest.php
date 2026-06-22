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
        'timezone' => 'Asia/Jakarta',
    ]);
    Sanctum::actingAs(User::factory()->create());

    $this->getJson('/api/settings/location')
        ->assertOk()
        ->assertJsonStructure([
            'campus_name', 'campus_lat', 'campus_lng', 'radius_meters', 'timezone',
        ])
        ->assertJsonMissing(['check_in_start', 'late_after', 'check_out_start'])
        ->assertJsonPath('campus_name', 'Kampus A')
        ->assertJsonPath('radius_meters', 100)
        ->assertJsonPath('timezone', 'Asia/Jakarta');
});

it('blocks settings access without a token', function () {
    $this->getJson('/api/settings/location')->assertUnauthorized();
});
