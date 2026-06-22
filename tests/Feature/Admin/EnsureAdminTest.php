<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\get;

uses(RefreshDatabase::class);

it('redirects guests to login', function () {
    get('/admin')->assertRedirect('/login');
});

it('forbids mahasiswa from the admin panel', function () {
    $mahasiswa = User::factory()->create(['role' => 'mahasiswa']);
    actingAs($mahasiswa)->get('/admin')->assertForbidden();
});

it('allows admin into the dashboard', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    actingAs($admin)->get('/admin')->assertOk();
});
