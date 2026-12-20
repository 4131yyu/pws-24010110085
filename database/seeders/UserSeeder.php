<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::factory()->create([
            'name'      => 'Admin',
            'email'     => 'admin@example.com',
            'password'  => 'admin123',
            'role'      => 'admin',
        ]);

        User::factory()->create([
            'name'      => 'Mahasiswa',
            'email'     => 'user@example.com',
            'password'  => 'user123',
            'role'      => 'user',
        ]);

        User::factory()->create([
            'name'      => 'Operator',
            'email'     => 'operator@example.com',
            'password'  => 'operator123',
            'role'      => 'operator',
        ]);
    }
}
