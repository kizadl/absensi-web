<?php

use App\Exports\PresensiExport;
use App\Models\Attendance;
use App\Models\User;
use Maatwebsite\Excel\Facades\Excel;

use function Pest\Laravel\actingAs;

uses(\Illuminate\Foundation\Testing\RefreshDatabase::class);

beforeEach(function () {
    $this->seed(\Database\Seeders\SettingSeeder::class);
    $this->admin = User::factory()->create(['role' => 'admin']);
});

it('downloads excel file', function () {
    Excel::fake();
    actingAs($this->admin)->get(route('admin.presensi.export.excel'))->assertOk();
    // Use reflection to access the fake's downloads and assert filename pattern
    $fakeExcel = Excel::getFacadeRoot();
    $downloads = (fn () => $this->downloads)->call($fakeExcel);
    $fileNames = array_keys($downloads);
    expect($fileNames)->toHaveCount(1);
    expect($fileNames[0])->toMatch('/^presensi-\d{8}-\d{6}\.xlsx$/');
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

    $request = \Illuminate\Http\Request::create('/admin/presensi/export/excel', 'GET', ['status' => 'terlambat']);
    $export = new PresensiExport($request);

    expect($export->collection())->toHaveCount(1);
});
