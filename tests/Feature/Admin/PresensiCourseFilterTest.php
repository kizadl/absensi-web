<?php

use App\Models\Attendance;
use App\Models\Course;
use App\Models\User;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\get;

uses(\Illuminate\Foundation\Testing\RefreshDatabase::class);

beforeEach(function () {
    $this->admin = User::factory()->create(['role' => 'admin']);
});

it('filters presensi by course_id', function () {
    $mhs = User::factory()->create(['role' => 'mahasiswa']);

    $web = Course::factory()->create(['code' => 'IF301']);
    $db  = Course::factory()->create(['code' => 'IF302']);

    $a = Attendance::factory()->create(['user_id' => $mhs->id, 'course_id' => $web->id, 'date' => '2026-06-20']);
    $b = Attendance::factory()->create(['user_id' => $mhs->id, 'course_id' => $db->id,  'date' => '2026-06-21']);

    actingAs($this->admin)
        ->get(route('admin.presensi.index', ['course_id' => $web->id]))
        ->assertOk()
        ->assertViewHas('presensi', function ($p) use ($a, $b) {
            return $p->pluck('id')->contains($a->id)
                && ! $p->pluck('id')->contains($b->id);
        });
});

it('paginates presensi by 10', function () {
    $mhs    = User::factory()->create(['role' => 'mahasiswa']);
    $course = Course::factory()->create();

    Attendance::factory()->count(12)->create([
        'user_id'   => $mhs->id,
        'course_id' => $course->id,
    ]);

    actingAs($this->admin)
        ->get(route('admin.presensi.index'))
        ->assertOk()
        ->assertViewHas('presensi', fn ($p) => $p->perPage() === 10 && $p->total() === 12);
});

it('exposes all courses to the presensi filter', function () {
    Course::factory()->count(3)->create();

    actingAs($this->admin)
        ->get(route('admin.presensi.index'))
        ->assertViewHas('courses', fn ($c) => $c->count() === 3);
});

it('renders the matkul code in the presensi table', function () {
    $mhs    = User::factory()->create(['role' => 'mahasiswa']);
    $course = Course::factory()->create(['code' => 'IF401', 'name' => 'Algoritma']);
    Attendance::factory()->create(['user_id' => $mhs->id, 'course_id' => $course->id, 'date' => '2026-06-20']);

    actingAs($this->admin)
        ->get(route('admin.presensi.index'))
        ->assertOk()
        ->assertSee('IF401');
});
