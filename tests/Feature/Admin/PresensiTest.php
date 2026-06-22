<?php

use App\Models\Attendance;
use App\Models\User;
use Database\Seeders\SettingSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

use function Pest\Laravel\actingAs;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed(SettingSeeder::class);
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

it('searches mahasiswa by name or nim and returns up to 10', function () {
    // Create 12 mahasiswa whose names all contain "Andi" (each with a unique nim via sequence)
    foreach (range(1, 12) as $i) {
        User::factory()->create(['role' => 'mahasiswa', 'name' => "Andi Test {$i}", 'nim' => "111000{$i}"]);
    }
    // One that should NOT match
    User::factory()->create(['role' => 'mahasiswa', 'name' => 'Budi Santoso', 'nim' => '99999999']);

    $res = actingAs($this->admin)
        ->getJson(route('admin.presensi.mahasiswa-search', ['q' => 'Andi']))
        ->assertOk()
        ->assertJsonCount(10); // limited to 10

    // None of the returned items should be Budi
    foreach ($res->json() as $item) {
        expect($item['name'])->toContain('Andi');
    }
});

it('searches mahasiswa by nim', function () {
    $m = User::factory()->create(['role' => 'mahasiswa', 'name' => 'Citra Dewi', 'nim' => '20231001']);
    User::factory()->create(['role' => 'mahasiswa', 'name' => 'Dani Harun', 'nim' => '20231002']);

    actingAs($this->admin)
        ->getJson(route('admin.presensi.mahasiswa-search', ['q' => '20231001']))
        ->assertOk()
        ->assertJsonCount(1)
        ->assertJsonFragment(['id' => $m->id]);
});

it('returns empty array when q is too short', function () {
    User::factory()->create(['role' => 'mahasiswa']);

    actingAs($this->admin)
        ->getJson(route('admin.presensi.mahasiswa-search', ['q' => 'a']))
        ->assertOk()
        ->assertExactJson([]);
});

it('returns empty array when q is missing', function () {
    actingAs($this->admin)
        ->getJson(route('admin.presensi.mahasiswa-search'))
        ->assertOk()
        ->assertExactJson([]);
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
