<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;

uses(RefreshDatabase::class);

it('logs in with valid credentials and returns a token + user', function () {
    $user = User::factory()->create([
        'role' => 'mahasiswa',
        'username' => 'adit',
        'password' => Hash::make('password'),
    ]);

    $res = $this->postJson('/api/login', [
        'username' => 'adit',
        'password' => 'password',
    ]);

    $res->assertOk()
        ->assertJsonStructure([
            'token',
            'user' => ['id', 'role', 'name', 'nim', 'username', 'email', 'phone', 'photo'],
        ])
        ->assertJsonPath('user.id', $user->id)
        ->assertJsonPath('user.username', 'adit');

    expect($res->json('token'))->toBeString()->not->toBeEmpty();
    expect($user->tokens()->count())->toBe(1);
});

it('rejects invalid credentials with 422', function () {
    User::factory()->create([
        'username' => 'adit',
        'password' => Hash::make('password'),
    ]);

    $this->postJson('/api/login', [
        'username' => 'adit',
        'password' => 'wrong-password',
    ])->assertStatus(422)
      ->assertJsonValidationErrors(['username']);
});

it('rejects login for an unknown username with 422', function () {
    $this->postJson('/api/login', [
        'username' => 'ghost',
        'password' => 'password',
    ])->assertStatus(422)
      ->assertJsonValidationErrors(['username']);
});

it('requires username and password', function () {
    $this->postJson('/api/login', [])
        ->assertStatus(422)
        ->assertJsonValidationErrors(['username', 'password']);
});

it('logs out an authenticated user and deletes the current token', function () {
    $user = User::factory()->create();
    $token = $user->createToken('mobile')->plainTextToken;

    $this->withHeader('Authorization', "Bearer {$token}")
        ->postJson('/api/logout')
        ->assertOk()
        ->assertJsonStructure(['message']);

    expect($user->fresh()->tokens()->count())->toBe(0);
});

it('blocks logout without a token', function () {
    $this->postJson('/api/logout')->assertUnauthorized();
});

// Adaptasi: brief menargetkan GET /api/profile (belum ada), diubah ke POST /api/logout
// agar bisa dijalankan sekarang tanpa menunggu Task 5 (ProfileController).
it('rejects a request bearing an invalid token with 401', function () {
    $this->withHeader('Authorization', 'Bearer invalid-token')
        ->postJson('/api/logout')
        ->assertStatus(401);
});

it('blocks login after 6 failed attempts with 429', function () {
    User::factory()->create(['username' => 'throttletest', 'password' => Hash::make('password')]);

    // Buat 6 percobaan gagal — setiap percobaan dari IP yang sama (unik untuk test ini)
    for ($i = 0; $i < 6; $i++) {
        $this->withServerVariables(['REMOTE_ADDR' => '203.0.113.77'])
            ->postJson('/api/login', [
                'username' => 'throttletest',
                'password' => 'wrong-password',
            ])->assertStatus(422);
    }

    // Percobaan ke-7 harus kena throttle (429)
    $this->withServerVariables(['REMOTE_ADDR' => '203.0.113.77'])
        ->postJson('/api/login', [
            'username' => 'throttletest',
            'password' => 'wrong-password',
        ])->assertStatus(429);
});
