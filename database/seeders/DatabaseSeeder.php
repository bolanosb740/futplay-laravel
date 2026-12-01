<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['correo' => 'admin@futplay.com'],
            [
                'rol_id'    => 1,
                'nombres'   => 'Administrador',
                'apellidos' => 'FutPlay',
                'telefono'  => '3000000000',
                'password'  => 'Admin2026*',
            ]
        );
    }
}