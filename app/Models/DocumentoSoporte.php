<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DocumentoSoporte extends Model
{
    use HasFactory;

    // Nombre de la tabla (porque el modelo es singular y la tabla plural)
    protected $table = 'documentos_soporte';

    protected $fillable = [
        'user_id',
        'tipo_documento',
        'archivo_path',
        'fecha_vencimiento',
    ];

    /**
     * Un documento pertenece a un Contratista (User).
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}