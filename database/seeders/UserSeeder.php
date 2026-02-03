<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Adrianus',
            'email' => 'adrianus@example.com', // Sesuaikan dengan field login kamu
            'password' => Hash::make('ronaldo7'), // WAJIB DI-HASH
        ]);
    }
}
