<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Frederly Lorenzo',
            'username' => 'Frederly 14',
            'email' => 'frederlysv@gmail.com',
            'password' => 'frederly123', // se encripta automáticamente por el mutator
            'telefono' => '923621728',
            'dni' => '76856988',
            'rol' => 'admin',
            'email_verified_at' => now(),
        ]);
    }
}
