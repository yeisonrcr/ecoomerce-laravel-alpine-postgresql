<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::transaction(function () {
            
            // --- Usuarios Clientes ---
            // No necesitan 'role', la BD les pondrá 'cliente' por defecto.
            User::create([
                'usuario' => 'test1@test.com',
                'password' => 'password',
            ]);

            User::create([
                'usuario' => 'test2@test.com',
                'password' => 'password',
            ]);

            User::create([
                'usuario' => 'test3@test.com',
                'password' => 'password',
            ]);


            // --- Usuarios Administradores ---
            
            // Usuario Super Admin
            User::create([
                'usuario' => 'admin@admin.com',
                'password' => 'password',
                'role' => 'admin', // <-- ¡ASIGNA EL ROL!
            ]);

            // Usuario Dueño de Negocio
            User::create([
                'usuario' => 'negocio@test.com',
                'password' => 'password',
                'role' => 'admin', // <-- ¡ASIGNA EL ROL!
            ]);

            // Administrador de Tienda
            User::create([
                'usuario' => 'admin_tienda@test.com',
                'password' => 'password',
                'role' => 'admin', // <-- ¡ASIGNA EL ROL!
            ]);
            
        });
        
        $this->command->info('Tabla de Users inicializada con 6 usuarios de prueba y roles asignados.');
    }
}