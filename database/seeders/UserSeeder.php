<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'John Doe',
            'email' => 'test@fontys.nl', // Matchend met je placeholder
            'password' => Hash::make('Wachtwoord123!'),
            'terms' => true,
        ]);
    }
}