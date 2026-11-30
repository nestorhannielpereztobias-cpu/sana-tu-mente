<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UsuarioInicialSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => env('ADMIN_EMAIL', 'admin@sanatumente.com')],
            [
                'name' => 'Administrador',
                'password' => env('ADMIN_PASSWORD', 'CambiaEstaClave123'),
                'rol' => 'administrador',
                'activo' => true,
            ]
        );

        // Cuentas de prueba para probar los roles. Bórralas antes de publicar.
        User::updateOrCreate(
            ['email' => 'paciente@ejemplo.com'],
            ['name' => 'Paciente de Prueba', 'password' => 'Prueba12345', 'rol' => 'paciente', 'activo' => true]
        );
        User::updateOrCreate(
            ['email' => 'agendador@ejemplo.com'],
            ['name' => 'Agendador de Prueba', 'password' => 'Prueba12345', 'rol' => 'agendador', 'activo' => true]
        );
    }
}