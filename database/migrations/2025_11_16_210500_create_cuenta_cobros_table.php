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
        // Borramos la tabla vieja si existe, para aplicar los cambios
        Schema::dropIfExists('cuenta_cobros');
        
        Schema::create('cuenta_cobros', function (Blueprint $table) {
            $table->id();
            
            // Vinculada al Contrato (que a su vez está vinculado al User)
            $table->foreignId('contrato_id')->constrained('contratos')->onDelete('cascade');
            
            // El usuario que la crea (para referencia rápida, aunque ya está en el contrato)
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');

            $table->date('fecha_presentacion');
            $table->decimal('valor_cobro', 15, 2);
            $table->text('concepto_informe');
            $table->integer('mes_cobro');
            $table->integer('ano_cobro');

            // --- ARCHIVOS DE ESTA CUENTA ---
            
            // 1. El informe de actividades
            $table->string('archivo_informe_path');
            
            // 2. La Factura / Cuenta de Cobro formal
            $table->string('archivo_factura_path')->nullable();
            
            // 3. La firma digital (guardada como imagen)
            $table->string('archivo_firma_path')->nullable();
            
            // 4. El comprobante de pago (subido por Tesorería)
            $table->string('archivo_comprobante_pago_path')->nullable();

            // --- NUEVO FLUJO DE ESTADO ---
            $table->string('estado')->default('creada');
            // 'creada' (Contratista)
            // 'aprobada_contabilidad' (Adm./Contabilidad) -> NUEVO
            // 'aprobada_supervisor' (Supervisor)
            // 'verificada_tesoreria' (Tesorería Previo) -> NUEVO
            // 'autorizada_ordenador' (Ordenador Gasto) -> NUEVO (reemplaza 'aprobada_ordenador')
            // 'pagada' (Tesorería Final)
            // 'rechazada' (Cualquiera puede rechazar)

            $table->text('observacion_rechazo')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cuenta_cobros');
    }
};