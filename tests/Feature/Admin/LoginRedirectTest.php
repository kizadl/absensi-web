<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

use function Pest\Laravel\post;

uses(RefreshDatabase::class);

it('redirects admin to dashboard after login', function () {
    $admin = User::factory()->create([
        'role' => 'admin',
        'email' => 'admin@example.com',
        'password' => bcrypt('password'),
    ]);

    post('/login', ['email' => 'admin@example.com', 'password' => 'password'])
        ->assertRedirect(route('admin.dashboard'));
});
