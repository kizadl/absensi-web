<?php

use App\Models\Attendance;
use App\Models\User;

use function Pest\Laravel\actingAs;

uses(\Illuminate\Foundation\Testing\RefreshDatabase::class);

beforeEach(function () {
    $this->seed(\Database\Seeders\SettingSeeder::class);
    $this->admin = User::factory()->create(['role' => 'admin']);
});

it('filters presensi by status', function () {
    $m = User::factory()->create(['role' => 'mahasiswa']);
    Attendance::factory()->for($m)->create([
        'date' => '2026-06-01', 'check_in_at' => '2026-06-01 08:30:00', 'check_in_status' => 'terlambat',
    ]);
    Attendance::factory()->for($m)->create([
        'date' => '2026-06-02', 'check_in_at' => '2026-06-02 07:00:00', 'check_in_status' => 'tepat_waktu',
    ]);

    actingAs($this->admin)->get(route('admin.presensi.index', ['status' => 'terlambat']))
        ->assertOk()
        ->assertSee('Terlambat')
        ->assertViewHas('presensi', fn ($p) => $p->total() === 1);
});

it('filters presensi by mahasiswa', function () {
    $a = User::factory()->create(['role' => 'mahasiswa']);
    $b = User::factory()->create(['role' => 'mahasiswa']);
    Attendance::factory()->for($a)->create(['date' => '2026-06-01']);
    Attendance::factory()->for($b)->create(['date' => '2026-06-01']);

    actingAs($this->admin)->get(route('admin.presensi.index', ['mahasiswa_id' => $a->id]))
        ->assertOk()
        ->assertViewHas('presensi', fn ($p) => $p->total() === 1);
});

it('shows the presensi detail map page', function () {
    $m = User::factory()->create(['role' => 'mahasiswa']);
    $att = Attendance::factory()->for($m)->create([
        'date' => '2026-06-01',
        'check_in_lat' => -6.2000000, 'check_in_lng' => 106.8000000,
    ]);

    actingAs($this->admin)->get(route('admin.presensi.show', $att))
        ->assertOk()
        ->assertSee('id="map"', false);
});
