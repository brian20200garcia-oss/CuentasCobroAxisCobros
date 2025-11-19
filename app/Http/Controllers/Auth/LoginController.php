<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers; 

class LoginController extends Controller
{
    // Usamos el trait (ahora instalado) para el login/logout
    use AuthenticatesUsers; 
    
    protected $redirectTo = '/dashboard'; 

    public function __construct()
    {
        // ERROR RESUELTO: Eliminamos la llamada al middleware() que fallaba la herencia.
    }

    /**
     * Muestra el formulario de inicio de sesión.
     * Implementado manualmente para resolver el error 'undefined method' ShowLoginForm().
     */
    public function showLoginForm()
    {
        // Esto le dice al controlador que use la vista resources/views/auth/login.blade.php
        return view('auth.login'); 
    }
}