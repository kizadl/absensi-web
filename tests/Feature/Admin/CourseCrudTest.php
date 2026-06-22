<?php

use App\Models\Course;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\get;

uses(RefreshDatabase::class);

function adminUser(): User
{
    return User::factory()->create(['role' => 'admin']);
}

function validCoursePayload(array $overrides = []): array
{
    return array_merge([
        'name' => 'Pemrograman Web',
        'code' => 'IF301',
        'lecturer' => 'Budi Santoso',
        'check_in_start' => '07:00',
        'late_after' => '07:30',
        'check_out_start' => '15:00',
    ], $overrides);
}

it('blocks guests from the courses index', function () {
    get(route('admin.courses.index'))->assertRedirect(route('login'));
});

it('blocks mahasiswa from the courses index', function () {
    actingAs(User::factory()->create(['role' => 'mahasiswa']))
        ->get(route('admin.courses.index'))
        ->assertForbidden();
});

it('lists courses for admin and paginates by 10', function () {
    Course::factory()->count(12)->create();

    actingAs(adminUser())
        ->get(route('admin.courses.index'))
        ->assertOk()
        ->assertViewHas('courses', fn ($p) => $p->perPage() === 10 && $p->total() === 12);
});

it('stores a new course', function () {
    actingAs(adminUser())
        ->post(route('admin.courses.store'), validCoursePayload())
        ->assertRedirect(route('admin.courses.index'));

    $this->assertDatabaseHas('courses', ['code' => 'IF301', 'name' => 'Pemrograman Web']);
});

it('rejects a duplicate course code', function () {
    Course::factory()->create(['code' => 'IF301']);

    actingAs(adminUser())
        ->post(route('admin.courses.store'), validCoursePayload(['code' => 'IF301']))
        ->assertSessionHasErrors('code');
});

it('rejects late_after before check_in_start', function () {
    actingAs(adminUser())
        ->post(route('admin.courses.store'), validCoursePayload([
            'check_in_start' => '07:30',
            'late_after' => '07:00',
        ]))
        ->assertSessionHasErrors('late_after');
});

it('rejects check_out_start before late_after', function () {
    actingAs(adminUser())
        ->post(route('admin.courses.store'), validCoursePayload([
            'late_after' => '07:30',
            'check_out_start' => '07:15',
        ]))
        ->assertSessionHasErrors('check_out_start');
});

it('updates a course and allows keeping its own code', function () {
    $course = Course::factory()->create(['code' => 'IF301']);

    actingAs(adminUser())
        ->put(route('admin.courses.update', $course), validCoursePayload([
            'name' => 'Pemrograman Web Lanjut',
            'code' => 'IF301',
        ]))
        ->assertRedirect(route('admin.courses.index'));

    expect($course->fresh()->name)->toBe('Pemrograman Web Lanjut');
});

it('deletes a course', function () {
    $course = Course::factory()->create();

    actingAs(adminUser())
        ->delete(route('admin.courses.destroy', $course))
        ->assertRedirect(route('admin.courses.index'));

    $this->assertDatabaseMissing('courses', ['id' => $course->id]);
});

it('renders jam column as HH:MM on the courses index (not as datetime)', function () {
    Course::factory()->create([
        'check_in_start' => '07:00:00',
        'late_after' => '07:15:00',
        'check_out_start' => '15:00:00',
    ]);

    actingAs(adminUser())
        ->get(route('admin.courses.index'))
        ->assertOk()
        ->assertSee('07:00')
        ->assertSee('07:15')
        ->assertSee('15:00')
        ->assertDontSee('2026-');
});

it('edit form pre-fills time inputs as HH:MM not as datetime', function () {
    $course = Course::factory()->create([
        'check_in_start' => '07:00:00',
        'late_after' => '07:15:00',
        'check_out_start' => '15:00:00',
    ]);

    actingAs(adminUser())
        ->get(route('admin.courses.edit', $course))
        ->assertOk()
        ->assertSee('value="07:00"', false)
        ->assertSee('value="07:15"', false)
        ->assertSee('value="15:00"', false)
        ->assertDontSee('2026-');
});
