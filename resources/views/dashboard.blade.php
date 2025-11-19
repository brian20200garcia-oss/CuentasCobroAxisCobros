@extends('layouts.app') {{-- Usa el layout principal --}}

@section('content')
{{-- Tarjeta de Bienvenida --}}
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h5 class="m-0 font-weight-bold text-primary"><i class="fas fa-tachometer-alt"></i> Dashboard</h5>
    </div>
    <div class="card-body">
        ¡Has iniciado sesión como **{{ Auth::user()->name }}**!
        <p>Tu rol actual es: <span class="badge bg-success fs-6">{{ Auth::user()->role->description ?? 'Sin Rol' }}</span></p>
    </div>
</div>

{{-- =============================================== --}}
{{-- TARJETAS DE DATOS DINÁMICOS (NUEVO) --}}
{{-- =============================================== --}}
<div class="row">
    
    {{-- === DASHBOARD CONTRATISTA === --}}
    @if(Auth::user()->hasRole('contratista'))
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Mis Contratos Activos</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $contratos ?? 0 }}</div>
                        </div>
                        <div class="col-auto"><i class="fas fa-file-signature fa-2x text-gray-300 card-icon"></i></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Cuentas en Proceso</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $cuentas_creadas ?? 0 }}</div>
                        </div>
                        <div class="col-auto"><i class="fas fa-hourglass-start fa-2x text-gray-300 card-icon"></i></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Cuentas Pagadas</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $cuentas_pagadas ?? 0 }}</div>
                        </div>
                        <div class="col-auto"><i class="fas fa-check-circle fa-2x text-gray-300 card-icon"></i></div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    {{-- === DASHBOARD APROBADORES (Contabilidad, Supervisor, Ordenador) === --}}
    @if(Auth::user()->hasRole('contabilidad'))
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card border-left-danger shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">Pendientes (Revisión Documental)</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $cuentas_pendientes ?? 0 }}</div>
                        </div>
                        <div class="col-auto"><i class="fas fa-folder-open fa-2x text-gray-300 card-icon"></i></div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    @if(Auth::user()->hasRole('supervisor'))
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card border-left-danger shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">Pendientes (Revisión Técnica)</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $cuentas_pendientes ?? 0 }}</div>
                        </div>
                        <div class="col-auto"><i class="fas fa-clipboard-check fa-2x text-gray-300 card-icon"></i></div>
                    </div>
                </div>
            </div>
        </div>
    @endif
    
    @if(Auth::user()->hasRole('ordenador_gasto'))
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card border-left-danger shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">Pendientes (Autorización Final)</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $cuentas_pendientes ?? 0 }}</div>
                        </div>
                        <div class="col-auto"><i class="fas fa-gavel fa-2x text-gray-300 card-icon"></i></div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    {{-- === DASHBOARD TESORERÍA (Doble tarjeta) === --}}
    @if(Auth::user()->hasRole('tesoreria'))
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Pendientes (Verificar Previo)</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $pendientes_verificar ?? 0 }}</div>
                        </div>
                        <div class="col-auto"><i class="fas fa-search-dollar fa-2x text-gray-300 card-icon"></i></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card border-left-danger shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">Pendientes (Registrar Pago Final)</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $pendientes_pagar ?? 0 }}</div>
                        </div>
                        <div class="col-auto"><i class="fas fa-dollar-sign fa-2x text-gray-300 card-icon"></i></div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    {{-- === DASHBOARD ALCALDE === --}}
    @if(Auth::user()->hasRole('alcalde'))
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Total Contratistas</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $total_contratistas ?? 0 }}</div>
                        </div>
                        <div class="col-auto"><i class="fas fa-users fa-2x text-gray-300 card-icon"></i></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total Contratos</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $total_contratos ?? 0 }}</div>
                        </div>
                        <div class="col-auto"><i class="fas fa-file-signature fa-2x text-gray-300 card-icon"></i></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Cuentas en Proceso</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $cuentas_en_proceso ?? 0 }}</div>
                        </div>
                        <div class="col-auto"><i class="fas fa-hourglass-half fa-2x text-gray-300 card-icon"></i></div>
                    </div>
                </div>
            </div>
        </div>
    @endif

</div>
@endsection