<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('contratos', function (Blueprint $table) {
            $table->id();
            
            // Vincula el contrato a un usuario (el contratista)
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            
            $table->string('numero_contrato')->unique();
            $table->text('objeto');
            $table->decimal('valor_total', 15, 2);
            $table->date('fecha_inicio');
            $table->date('fecha_fin');
            
            // El PDF del contrato firmado
            $table->string('archivo_contrato_path')->nullable();
            
            // Documentos de soporte del contrato (Pólizas, etc.)
            $table->string('archivo_polizas_path')->nullable();
            
            // Estado del contrato (ej: 'activo', 'finalizado', 'pendiente')
            $table->string('estado')->default('activo');
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contratos');
    }
};