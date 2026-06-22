<?php

use App\Exports\PresensiExport;
use App\Models\Attendance;
use App\Models\User;
use Carbon\Carbon;
use Database\Seeders\SettingSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

use function Pest\Laravel\actingAs;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed(SettingSeeder::class);
    $this->admin = User::factory()->create(['role' => 'admin']);
});

afterEach(function () {
    Carbon::setTestNow();
});

it('downloads excel file', function () {
    Carbon::setTestNow(Carbon::parse('2026-06-21 08:00:00'));
    Excel::fake();
    actingAs($this->admin)->get(route('admin.presensi.export.excel'))->assertOk();
    Excel::assertDownloaded('presensi-20260621-080000.xlsx');
});

it('downloads a pdf', function () {
    $m = User::factory()->create(['role' => 'mahasiswa']);
    Attendance::factory()->for($m)->create(['date' => '2026-06-01']);

    $response = actingAs($this->admin)->get(route('admin.presensi.export.pdf'));
    $response->assertOk();
    expect($response->headers->get('content-type'))->toContain('application/pdf');
});

it('builds the export collection from filtered query', function () {
    $m = User::factory()->create(['role' => 'mahasiswa']);
    Attendance::factory()->for($m)->create(['date' => '2026-06-01', 'check_in_status' => 'terlambat']);
    Attendance::factory()->for($m)->create(['date' => '2026-06-02', 'check_in_status' => 'tepat_waktu']);

    $request = Request::create('/admin/presensi/export/excel', 'GET', ['status' => 'terlambat']);
    $export = new PresensiExport($request);

    expect($export->collection())->toHaveCount(1);
});
