<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

use function Pest\Laravel\actingAs;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->admin = User::factory()->create(['role' => 'admin']);
});

it('lists only mahasiswa', function () {
    $m = User::factory()->create(['role' => 'mahasiswa', 'name' => 'Adit']);
    actingAs($this->admin)->get(route('admin.mahasiswa.index'))
        ->assertOk()
        ->assertSee('Adit');
});

it('creates a mahasiswa', function () {
    actingAs($this->admin)->post(route('admin.mahasiswa.store'), [
        'name' => 'Budi',
        'nim' => '2024001',
        'username' => 'budi',
        'email' => 'budi@example.com',
        'phone' => '08123',
        'password' => 'password123',
        'password_confirmation' => 'password123',
    ])->assertRedirect(route('admin.mahasiswa.index'));

    $this->assertDatabaseHas('users', [
        'username' => 'budi', 'role' => 'mahasiswa', 'nim' => '2024001',
    ]);
});

it('updates a mahasiswa', function () {
    $m = User::factory()->create(['role' => 'mahasiswa']);
    actingAs($this->admin)->put(route('admin.mahasiswa.update', $m), [
        'name' => 'Budi Ganti',
        'nim' => $m->nim,
        'username' => $m->username,
        'email' => $m->email,
        'phone' => '0899',
    ])->assertRedirect(route('admin.mahasiswa.index'));

    expect($m->fresh()->name)->toBe('Budi Ganti');
});

it('deletes a mahasiswa', function () {
    $m = User::factory()->create(['role' => 'mahasiswa']);
    actingAs($this->admin)->delete(route('admin.mahasiswa.destroy', $m))
        ->assertRedirect(route('admin.mahasiswa.index'));

    $this->assertDatabaseMissing('users', ['id' => $m->id]);
});

it('resets a mahasiswa password', function () {
    $m = User::factory()->create(['role' => 'mahasiswa']);
    $old = $m->password;
    actingAs($this->admin)->post(route('admin.mahasiswa.reset-password', $m), [
        'password' => 'newpassword123',
        'password_confirmation' => 'newpassword123',
    ])->assertRedirect(route('admin.mahasiswa.index'));

    expect($m->fresh()->password)->not->toBe($old);
});

it('does not allow editing an admin via mahasiswa routes', function () {
    $otherAdmin = User::factory()->create(['role' => 'admin']);
    actingAs($this->admin)->get(route('admin.mahasiswa.edit', $otherAdmin))
        ->assertNotFound();
});

it('paginates mahasiswa 10 per page', function () {
    User::factory()->count(12)->create(['role' => 'mahasiswa']);

    $response = actingAs($this->admin)->get(route('admin.mahasiswa.index'));

    $response->assertOk();

    $mahasiswa = $response->viewData('mahasiswa');

    expect($mahasiswa->perPage())->toBe(10)
        ->and($mahasiswa->total())->toBeGreaterThanOrEqual(12)
        ->and($mahasiswa->hasPages())->toBeTrue();

    $page2 = actingAs($this->admin)->get(route('admin.mahasiswa.index', ['page' => 2]));
    $page2->assertOk();
    expect($page2->viewData('mahasiswa')->currentPage())->toBe(2);
});
