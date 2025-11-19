<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role_id', // Importante para la asignación de rol
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Un Usuario (Contratista) tiene un Rol.
     */
    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    /**
     * Un Usuario (Contratista) tiene muchos Contratos.
     */
    public function contratos()
    {
        return $this->hasMany(Contrato::class);
    }

    /**
     * Un Usuario (Contratista) tiene muchos Documentos de Soporte.
     */
    public function documentosSoporte()
    {
        return $this->hasMany(DocumentoSoporte::class);
    }

    /**
     * Un Usuario (Contratista) tiene muchas Cuentas de Cobro (a través de sus contratos).
     */
    public function cuentasCobro()
    {
        return $this->hasMany(CuentaCobro::class);
    }

    /**
     * Método helper para chequear el rol (el que usamos en el middleware).
     */
    public function hasRole($roleName)
    {
        // Verifica si el rol existe y si el nombre coincide
        return $this->role && $this->role->name === $roleName;
    }
}