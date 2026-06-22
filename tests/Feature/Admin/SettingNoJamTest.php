<?php

use App\Models\Setting;
use App\Models\User;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\put;

uses(\Illuminate\Foundation\Testing\RefreshDatabase::class);

it('saves settings without any jam fields', function () {
    $admin = User::factory()->create(['role' => 'admin']);

    actingAs($admin)
        ->put(route('admin.settings.update'), [
            'campus_name'   => 'Kampus Baru',
            'campus_lat'    => -8.17,
            'campus_lng'    => 113.7,
            'radius_meters' => 150,
            'timezone'      => 'Asia/Jakarta',
        ])
        ->assertRedirect(route('admin.settings.edit'))
        ->assertSessionHasNoErrors();

    $this->assertDatabaseHas('settings', [
        'campus_name'   => 'Kampus Baru',
        'radius_meters' => 150,
    ]);
});

it('does not require jam fields anymore', function () {
    $admin = User::factory()->create(['role' => 'admin']);

    // No check_in_start/late_after/check_out_start in payload — must still pass.
    actingAs($admin)
        ->put(route('admin.settings.update'), [
            'campus_name'   => 'Kampus',
            'campus_lat'    => 0,
            'campus_lng'    => 0,
            'radius_meters' => 100,
            'timezone'      => 'UTC',
        ])
        ->assertSessionHasNoErrors();
});
