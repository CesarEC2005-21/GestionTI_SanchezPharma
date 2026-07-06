<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserNelsonSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'uortiznelsonfab@uss.edu.pe'],
            [
                'name' => 'Nelson Ortiz',
                'username' => 'uortiznelsonfab',
                'password' => 'Nelson123*', // Contraseña por defecto
                'telefono' => '900000000',
                'dni' => '00000000',
                'rol' => 'admin',
                'email_verified_at' => now(),
            ]
        );
    }
}
