<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        User::create([
            'name' => 'Administrateur',
            'email' => 'admin@orodara.bf',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'is_active' => true,
        ]);

        // Secrétaire
        User::create([
            'name' => 'Secrétaire',
            'email' => 'secretaire@orodara.bf',
            'password' => Hash::make('password'),
            'role' => 'secretaire',
            'is_active' => true,
        ]);

        // Lecteur
        User::create([
            'name' => 'Lecteur',
            'email' => 'lecteur@orodara.bf',
            'password' => Hash::make('password'),
            'role' => 'lecteur',
            'is_active' => true,
        ]);
    }
}

