<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema; // Importar Schema
use Illuminate\Support\Facades\DB;     // Importar DB

class DatabaseSeeder extends Seeder
{
    /**
     * Llama a todos los seeders de la aplicación.
     */
    public function run(): void
    {
        // 1. Desactivar temporalmente las llaves foráneas para poder truncar
        if (DB::getDriverName() == 'mysql') {
            Schema::disableForeignKeyConstraints();
        }

        // 2. Limpiar las tablas ANTES de llamar a los seeders
        // (Esto es más seguro que un truncate dentro del seeder)
        DB::table('roles')->truncate();
        DB::table('users')->truncate();
        DB::table('contratos')->truncate();
        DB::table('documentos_soporte')->truncate();
        DB::table('cuenta_cobros')->truncate();

        // 3. Llamar al ÚNICO seeder que necesitamos
        // (Este seeder ya crea todos los roles Y el usuario alcalde)
        $this->call([
            AdminUserSeeder::class
        ]);

        // 4. Reactivar las llaves foráneas
        if (DB::getDriverName() == 'mysql') {
            Schema::enableForeignKeyConstraints();
        }
    }
}