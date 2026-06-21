<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@kampus.ac.id'],
            [
                'role' => 'admin',
                'name' => 'Administrator',
                'nim' => null,
                'username' => 'admin',
                'phone' => null,
                'password' => Hash::make('password'),
                'photo' => null,
            ],
        );
    }
}
