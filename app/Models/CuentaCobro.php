<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CuentaCobro extends Model
{
    use HasFactory;

    // Nombre de la tabla (porque el modelo es singular y la tabla plural)
    protected $table = 'cuenta_cobros';

    protected $fillable = [
        'contrato_id',
        'user_id',
        'fecha_presentacion',
        'valor_cobro',
        'concepto_informe',
        'mes_cobro',
        'ano_cobro',
        'archivo_informe_path',
        'archivo_factura_path',
        'archivo_firma_path',
        'archivo_comprobante_pago_path',
        'estado',
        'observacion_rechazo',
    ];

    /**
     * Una Cuenta de Cobro pertenece a un Contrato.
     */
    public function contrato()
    {
        return $this->belongsTo(Contrato::class);
    }

    /**
     * Una Cuenta de Cobro pertenece a un User (Contratista).
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}