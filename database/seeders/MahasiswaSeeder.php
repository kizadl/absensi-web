<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class MahasiswaSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['username' => 'adit'],
            [
                'role' => 'mahasiswa',
                'name' => 'Aditya Pratama',
                'nim' => '2024010001',
                'email' => 'adit@student.kampus.ac.id',
                'phone' => '081234567890',
                'password' => Hash::make('password'),
                'photo' => null,
            ],
        );

        // A few extra random students so admin tables/charts have data.
        User::factory()->count(9)->create();
    }
}
