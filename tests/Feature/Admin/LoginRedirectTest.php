<?php

use App\Models\User;

use function Pest\Laravel\post;

uses(\Illuminate\Foundation\Testing\RefreshDatabase::class);

it('redirects admin to dashboard after login', function () {
    $admin = User::factory()->create([
        'role' => 'admin',
        'email' => 'admin@example.com',
        'password' => bcrypt('password'),
    ]);

    post('/login', ['email' => 'admin@example.com', 'password' => 'password'])
        ->assertRedirect(route('admin.dashboard'));
});
