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
        Schema::create('documentos_soporte', function (Blueprint $table) {
            $table->id();
            // Vincula los documentos a un usuario (el contratista)
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');

            // El tipo de documento (RUT, Cedula, ARL, EPS, Pension, Cert. Bancaria)
            $table->string('tipo_documento'); 
            
            // Ruta del archivo PDF/JPG subido
            $table->string('archivo_path');
            
            // Fecha de vencimiento (importante para Seguridad Social y ARL)
            $table->date('fecha_vencimiento')->nullable();
            
            $table->timestamps();

            // Evita duplicados (un usuario solo puede tener un tipo de documento)
            $table->unique(['user_id', 'tipo_documento']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('documentos_soporte');
    }
};