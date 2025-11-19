<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Esta migración AÑADE la columna 'role_id' a la tabla 'users' existente.
 */
return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Añadir la columna 'role_id' a la tabla 'users'
        Schema::table('users', function (Blueprint $table) {
            // Columna que apunta al 'id' en la tabla 'roles'
            // Se permite nulo, y si el rol se borra, se pone en nulo (onDelete('set null'))
            $table->foreignId('role_id')->nullable()->constrained('roles')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Elimina la clave foránea y la columna si hacemos rollback
            $table->dropForeign(['role_id']);
            $table->dropColumn('role_id');
        });
    }
};