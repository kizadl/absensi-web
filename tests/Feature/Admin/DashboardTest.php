<?php

use App\Models\Attendance;
use App\Models\User;

use function Pest\Laravel\actingAs;

uses(\Illuminate\Foundation\Testing\RefreshDatabase::class);

beforeEach(function () {
    $this->seed(\Database\Seeders\SettingSeeder::class);
});

it('shows stat cards with correct counts', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $m1 = User::factory()->create(['role' => 'mahasiswa']);
    $m2 = User::factory()->create(['role' => 'mahasiswa']);

    Attendance::factory()->for($m1)->create([
        'date' => now()->toDateString(),
        'check_in_at' => now(),
        'check_in_status' => 'terlambat',
    ]);

    actingAs($admin)->get('/admin')
        ->assertOk()
        ->assertViewHas('totalMahasiswa', 2)
        ->assertViewHas('hadirHariIni', 1)
        ->assertViewHas('terlambatHariIni', 1)
        ->assertViewHas('belumAbsen', 1)
        ->assertSee('<title>Dashboard', false);
});
