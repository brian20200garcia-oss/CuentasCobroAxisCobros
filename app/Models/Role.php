<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    use HasFactory;
    
    // Indica qué campos se pueden asignar masivamente
    protected $fillable = ['name', 'description', 'permissions'];
    
    /**
     * Define los tipos de datos para las columnas.
     * CRÍTICO: 'permissions' debe ser tratado como un array (JSON) para evitar el error.
     */
    protected $casts = [
        'permissions' => 'array', 
    ];
    
    // Opcional: Relación con el modelo User
    public function users()
    {
        return $this->hasMany(User::class);
    }
}