<?php

use App\Models\Setting;
use App\Models\User;
use Database\Seeders\SettingSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

use function Pest\Laravel\actingAs;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed(SettingSeeder::class);
    $this->admin = User::factory()->create(['role' => 'admin']);
});

it('shows the settings form', function () {
    actingAs($this->admin)->get(route('admin.settings.edit'))
        ->assertOk()
        ->assertSee('id="map"', false);
});

it('saves settings', function () {
    actingAs($this->admin)->put(route('admin.settings.update'), [
        'campus_name' => 'Kampus Baru',
        'campus_lat' => '-6.1234567',
        'campus_lng' => '106.7654321',
        'radius_meters' => 150,
        'check_in_start' => '07:00',
        'late_after' => '08:00',
        'check_out_start' => '16:00',
        'timezone' => 'Asia/Jakarta',
    ])->assertRedirect(route('admin.settings.edit'));

    $s = Setting::current();
    expect($s->campus_name)->toBe('Kampus Baru');
    expect($s->radius_meters)->toBe(150);
    expect((float) $s->campus_lat)->toBe(-6.1234567);
});

it('rejects invalid settings', function () {
    actingAs($this->admin)->put(route('admin.settings.update'), [
        'campus_name' => '',
        'campus_lat' => 'abc',
        'campus_lng' => '106.7',
        'radius_meters' => -5,
        'check_in_start' => '25:00',
        'late_after' => '08:00',
        'check_out_start' => '16:00',
        'timezone' => 'Mars/Phobos',
    ])->assertSessionHasErrors(['campus_name', 'campus_lat', 'radius_meters', 'check_in_start', 'timezone']);
});

it('loads settings form even when no settings row exists', function () {
    // Explicitly delete all settings
    Setting::query()->delete();
    expect(Setting::count())->toBe(0);

    // GET the edit page - should load and create a default settings row
    actingAs($this->admin)->get(route('admin.settings.edit'))
        ->assertOk()
        ->assertSee('id="map"', false);

    // Verify a settings row now exists with defaults
    expect(Setting::count())->toBe(1);
    $s = Setting::current();
    expect($s->campus_name)->toBe('Kampus Utama');
    expect($s->radius_meters)->toBe(100);
});
