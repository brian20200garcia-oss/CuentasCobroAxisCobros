<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\CuentaCobro;
use App\Models\Contrato;
use App\Models\User;

class DashboardController extends Controller
{
    /**
     * Muestra el dashboard basado en el rol del usuario.
     */
    public function index()
    {
        $user = Auth::user();
        $data = [];

        if ($user->hasRole('contratista')) {
            $data['contratos'] = Contrato::where('user_id', $user->id)->count();
            $data['cuentas_creadas'] = CuentaCobro::where('user_id', $user->id)->where('estado', 'creada')->count();
            $data['cuentas_pagadas'] = CuentaCobro::where('user_id', $user->id)->where('estado', 'pagada')->count();
        
        } elseif ($user->hasRole('contabilidad')) {
            $data['cuentas_pendientes'] = CuentaCobro::where('estado', 'creada')->count();
        
        } elseif ($user->hasRole('supervisor')) {
            $data['cuentas_pendientes'] = CuentaCobro::where('estado', 'aprobada_contabilidad')->count();
        
        } elseif ($user->hasRole('tesoreria')) {
            $data['pendientes_verificar'] = CuentaCobro::where('estado', 'aprobada_supervisor')->count();
            $data['pendientes_pagar'] = CuentaCobro::where('estado', 'autorizada_ordenador')->count();
        
        } elseif ($user->hasRole('ordenador_gasto')) {
            $data['cuentas_pendientes'] = CuentaCobro::where('estado', 'verificada_tesoreria')->count();
        
        } elseif ($user->hasRole('alcalde')) {
            $data['total_contratistas'] = User::whereHas('role', fn($q) => $q->where('name', 'contratista'))->count();
            $data['total_contratos'] = Contrato::count();
            $data['cuentas_en_proceso'] = CuentaCobro::whereNotIn('estado', ['pagada', 'rechazada'])->count();
        }

        return view('dashboard', $data);
    }
}