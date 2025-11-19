<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;
use Illuminate\Support\Facades\DB; // Opcional, pero recomendable

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Limpiar la tabla antes de insertar para evitar duplicados en el desarrollo
        DB::table('roles')->truncate();

        $rolesData = [
            'contratista' => [
                'description' => 'Usuario que presenta las cuentas de cobro.',
                'permissions' => ['create_cuentas', 'view_cuentas_propias']
            ],
            'supervisor' => [
                'description' => 'Usuario que revisa y aprueba/rechaza las cuentas.',
                'permissions' => ['view_cuentas', 'approve_cuentas_supervisor']
            ],
            'alcalde' => [
                'description' => 'Administrador principal del sistema y firmante.',
                'permissions' => ['view_cuentas', 'approve_cuentas_alcalde', 'manage_users', 'manage_roles']
            ],
            'ordenador_gasto' => [
                'description' => 'Usuario que autoriza el pago.',
                'permissions' => ['view_cuentas', 'approve_cuentas_ordenador']
            ],
            'tesoreria' => [
                'description' => 'Usuario que registra el pago final.',
                'permissions' => ['view_cuentas', 'register_pago']
            ],
            'contratacion' => [
                'description' => 'Usuario que administra los contratos.',
                'permissions' => ['view_cuentas', 'manage_contratos']
            ],
        ];

        foreach ($rolesData as $name => $data) {
            Role::create([
                'name' => $name,
                'description' => $data['description'],
                'permissions' => $data['permissions'],
            ]);
        }

        $this->command->info('Roles creados exitosamente.');
    }
}