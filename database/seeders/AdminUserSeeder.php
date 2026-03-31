<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\User;
use App\Models\Employee;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // On utilise une transaction pour créer l'User ET son profil Employee
        DB::transaction(function () {
            $admin = User::create([
                'name' => 'Administrateur Général',
                'email' => 'admin@entreprise.com', // L'email de votre client
                'password' => 'admin123', // Mot de passe provisoire
                'role' => 'admin',
            ]);

            Employee::create([
                'user_id' => $admin->id,
                'matricule' => 'DIR-001',
                'departement' => 'Direction',
                'poste' => 'Administrateur Système',
            ]);
        });
    }
}
