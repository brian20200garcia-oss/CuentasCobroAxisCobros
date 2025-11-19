<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Ejecuta los seeds de la base de datos.
     * Este seeder crea TODOS los roles necesarios para el workflow
     * y el usuario 'alcalde' administrador.
     */
    public function run(): void
    {
        // 1. Crear el rol 'alcalde' (Administrador)
        $alcaldeRole = Role::firstOrCreate(['name' => 'alcalde'], [
            'description' => 'Administrador principal del sistema (Alcalde)',
        ]);
        
        // 2. Crear los roles del flujo de trabajo
        Role::firstOrCreate(['name' => 'contratista'], [
            'description' => 'Usuario que presenta Cuentas de Cobro'
        ]);
        
        // --- ¡AQUÍ ESTÁ EL ROL QUE FALTABA! ---
        Role::firstOrCreate(['name' => 'contabilidad'], [
            'description' => 'Revisión documental y causación contable'
        ]);
        
        Role::firstOrCreate(['name' => 'supervisor'], [
            'description' => 'Aprueba el informe técnico (Paso 2)'
        ]);

        Role::firstOrCreate(['name' => 'tesoreria'], [
            'description' => 'Verifica (Previo) y Ejecuta (Final) el pago'
        ]);

        Role::firstOrCreate(['name' => 'ordenador_gasto'], [
            'description' => 'Autoriza el gasto (Firma final)'
        ]);


        // 3. Crear o actualizar el usuario administrador 'alcalde'
        User::updateOrCreate(
            ['email' => 'alcalde@ejemplo.com'], // Busca por email
            [ // Y crea o actualiza con esta información
                'name' => 'Alcalde Admin',
                'password' => Hash::make('password123'), // Contraseña
                'role_id' => $alcaldeRole->id, // Asigna el ID del rol 'alcalde'
            ]
        );
        
        // 4. Mensaje de confirmación en la consola
        $this->command->info('¡Roles y usuario Alcalde (alcalde@ejemplo.com, password123) creados exitosamente!');
    }
}