<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Créer l'utilisateur administrateur
        User::create([
            'name' => 'Administrateur',
            'email' => 'admin@presence.com',
            'password' => Hash::make('admin123'),
            'team' => 'Administration',
            'role' => 'admin',
            'is_active' => true,
            'password_changed' => false,
        ]);

        // Créer quelques collaborateurs de test
        User::create([
            'name' => 'Jean Dupont',
            'email' => 'jean.dupont@presence.com',
            'password' => Hash::make('password123'),
            'team' => 'Développement',
            'role' => 'collaborateur',
            'is_active' => true,
            'password_changed' => false,
        ]);

        User::create([
            'name' => 'Marie Martin',
            'email' => 'marie.martin@presence.com',
            'password' => Hash::make('password123'),
            'team' => 'Marketing',
            'role' => 'collaborateur',
            'is_active' => true,
            'password_changed' => false,
        ]);

        User::create([
            'name' => 'Pierre Durand',
            'email' => 'pierre.durand@presence.com',
            'password' => Hash::make('password123'),
            'team' => 'Ressources Humaines',
            'role' => 'collaborateur',
            'is_active' => true,
            'password_changed' => false,
        ]);
    }
}
