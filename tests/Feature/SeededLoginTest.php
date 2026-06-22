<?php

use App\Models\User;
use Database\Seeders\AdminSeeder;
use Database\Seeders\MahasiswaSeeder;
use Illuminate\Support\Facades\Hash;

it('seeded admin password can be verified with Hash::check', function () {
    $this->seed(AdminSeeder::class);

    $admin = User::where('email', 'admin@kampus.ac.id')->firstOrFail();

    expect(Hash::check('password', $admin->password))->toBeTrue();
});

it('seeded mahasiswa adit can log in via mobile API', function () {
    $this->seed(MahasiswaSeeder::class);

    $res = $this->postJson('/api/login', [
        'username' => 'adit',
        'password' => 'password',
    ]);

    $res->assertOk()
        ->assertJsonStructure(['token', 'user']);
});
