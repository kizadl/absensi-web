<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\Sanctum;

uses(RefreshDatabase::class);

it('returns the authenticated user profile', function () {
    $user = User::factory()->create(['name' => 'Adit', 'email' => 'adit@example.com']);
    Sanctum::actingAs($user);

    $this->getJson('/api/profile')
        ->assertOk()
        ->assertJsonStructure(['user' => ['id', 'role', 'name', 'nim', 'username', 'email', 'phone', 'photo']])
        ->assertJsonPath('user.id', $user->id)
        ->assertJsonPath('user.email', 'adit@example.com');
});

it('blocks profile access without a token', function () {
    $this->getJson('/api/profile')->assertUnauthorized();
});

it('updates name, email and phone via POST + _method=PUT', function () {
    $user = User::factory()->create(['name' => 'Old', 'email' => 'old@example.com', 'phone' => null]);
    Sanctum::actingAs($user);

    $this->postJson('/api/profile', [
        '_method' => 'PUT',
        'name' => 'New Name',
        'email' => 'new@example.com',
        'phone' => '08123456789',
    ])->assertOk()
        ->assertJsonPath('user.name', 'New Name')
        ->assertJsonPath('user.email', 'new@example.com')
        ->assertJsonPath('user.phone', '08123456789');

    expect($user->fresh()->name)->toBe('New Name');
    expect($user->fresh()->email)->toBe('new@example.com');
});

it('uploads a profile photo and stores it on the public disk', function () {
    Storage::fake('public');
    $user = User::factory()->create(['photo' => null]);
    Sanctum::actingAs($user);

    $res = $this->postJson('/api/profile', [
        '_method' => 'PUT',
        'name' => $user->name,
        'email' => $user->email,
        'photo' => UploadedFile::fake()->image('avatar.jpg', 200, 200),
    ])->assertOk();

    $stored = $user->fresh()->photo;
    expect($stored)->not->toBeNull();
    Storage::disk('public')->assertExists($stored);
    expect($res->json('user.photo'))->toContain($stored);
});

it('replaces the old photo when a new one is uploaded', function () {
    Storage::fake('public');
    $user = User::factory()->create();
    Sanctum::actingAs($user);

    $first = UploadedFile::fake()->image('a.jpg');
    $this->postJson('/api/profile', ['_method' => 'PUT', 'name' => $user->name, 'email' => $user->email, 'photo' => $first])->assertOk();
    $oldPath = $user->fresh()->photo;

    $second = UploadedFile::fake()->image('b.jpg');
    $this->postJson('/api/profile', ['_method' => 'PUT', 'name' => $user->name, 'email' => $user->email, 'photo' => $second])->assertOk();

    Storage::disk('public')->assertMissing($oldPath);
    Storage::disk('public')->assertExists($user->fresh()->photo);
});

it('rejects an invalid email and a non-unique email', function () {
    $other = User::factory()->create(['email' => 'taken@example.com']);
    $user = User::factory()->create();
    Sanctum::actingAs($user);

    $this->postJson('/api/profile', ['_method' => 'PUT', 'name' => 'X', 'email' => 'not-an-email'])
        ->assertStatus(422)
        ->assertJsonValidationErrors(['email']);

    $this->postJson('/api/profile', ['_method' => 'PUT', 'name' => 'X', 'email' => 'taken@example.com'])
        ->assertStatus(422)
        ->assertJsonValidationErrors(['email']);
});

it('rejects a non-image photo upload', function () {
    Storage::fake('public');
    $user = User::factory()->create();
    Sanctum::actingAs($user);

    $this->postJson('/api/profile', [
        '_method' => 'PUT',
        'name' => $user->name,
        'email' => $user->email,
        'photo' => UploadedFile::fake()->create('doc.pdf', 100, 'application/pdf'),
    ])->assertStatus(422)->assertJsonValidationErrors(['photo']);
});
