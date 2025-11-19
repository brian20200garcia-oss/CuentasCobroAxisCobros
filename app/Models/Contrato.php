<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Contrato extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'numero_contrato',
        'objeto',
        'valor_total',
        'fecha_inicio',
        'fecha_fin',
        'archivo_contrato_path',
        'archivo_polizas_path',
        'estado',
    ];

    /**
     * Un contrato pertenece a un Contratista (User).
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Un contrato tiene muchas Cuentas de Cobro.
     */
    public function cuentasCobro()
    {
        return $this->hasMany(CuentaCobro::class);
    }
}