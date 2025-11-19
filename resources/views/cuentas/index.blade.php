@extends('layouts.app')

@section('content')
<div class="card shadow mb-4"> {{-- <-- Empezamos directo con la tarjeta --}}
    <div class="card-header py-3 d-flex justify-content-between align-items-center">
        <h5 class="m-0 font-weight-bold text-primary">
            <i class="fas fa-file-alt"></i> 
            {{-- Título dinámico según el rol --}}
            @if(Auth::user()->hasRole('contratista'))
                Mis Cuentas de Cobro
            @else
                Bandeja de Cuentas de Cobro
            @endif
        </h5>
        
        {{-- Solo el contratista puede ver el botón de crear --}}
        @if(Auth::user()->hasRole('contratista'))
            <a href="{{ route('cuentas.create') }}" class="btn btn-success">
                <i class="fas fa-plus"></i> Crear Nueva Cuenta
            </a>
        @endif
    </div>
    <div class="card-body">
        
        <div class="table-responsive">
            <table class="table table-bordered table-striped table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        
                        {{-- Columnas que el contratista no necesita ver --}}
                        @if(!Auth::user()->hasRole('contratista'))
                            <th>Contratista</th>
                        @endif
                        
                        <th>Contrato</th>
                        <th>Periodo</th>
                        <th>Valor</th>
                        <th>Estado</th>
                        <th>Presentada</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($cuentas as $cuenta)
                    <tr>
                        <td>{{ $cuenta->id }}</td>
                        
                        @if(!Auth::user()->hasRole('contratista'))
                            <td>{{ $cuenta->user->name ?? 'N/A' }}</td>
                        @endif

                        <td>{{ $cuenta->contrato->numero_contrato ?? 'N/A' }}</td>
                        <td>{{ \Carbon\Carbon::create()->month($cuenta->mes_cobro)->translatedFormat('F') }} {{ $cuenta->ano_cobro }}</td>
                        <td>${{ number_format($cuenta->valor_cobro, 0, ',', '.') }}</td>
                        
                        <td>
                            {{-- Lógica de Badges para el NUEVO flujo de 6 pasos --}}
                            <span class="badge 
                                @if($cuenta->estado == 'creada') bg-primary
                                @elseif($cuenta->estado == 'aprobada_contabilidad') bg-info
                                @elseif($cuenta->estado == 'aprobada_supervisor') bg-info
                                @elseif($cuenta->estado == 'verificada_tesoreria') bg-warning text-dark
                                @elseif($cuenta->estado == 'autorizada_ordenador') bg-success
                                @elseif($cuenta->estado == 'pagada') bg-success
                                @elseif($cuenta->estado == 'rechazada') bg-danger
                                @else bg-secondary
                                @endif">
                                {{ str_replace('_', ' ', ucfirst($cuenta->estado)) }}
                            </span>
                        </td>
                        <td>{{ $cuenta->fecha_presentacion ? \Carbon\Carbon::parse($cuenta->fecha_presentacion)->format('d/m/Y') : 'N/A' }}</td>
                        
                        {{-- Botones de Acciones (Nueva Lógica) --}}
                        <td>
                            <a href="{{ route('cuentas.show', $cuenta->id) }}" class="btn btn-sm btn-info" title="Ver Detalle">
                                <i class="fas fa-eye"></i> Ver
                            </a>
                            
                            {{-- LÓGICA DE EDICIÓN (Solo el dueño si está rechazada) --}}
                            @if(Auth::id() == $cuenta->user_id && $cuenta->estado == 'rechazada')
                                <a href="{{ route('cuentas.edit', $cuenta->id) }}" class="btn btn-sm btn-warning" title="Editar">
                                    <i class="fas fa-edit"></i> Corregir
                                </a>
                            @endif
                                
                            {{-- LÓGICA DE ELIMINACIÓN (Solo Alcalde) --}}
                            @if(Auth::check() && Auth::user()->hasRole('alcalde'))
                                <form action="{{ route('cuentas.destroy', $cuenta->id) }}" method="POST" class="d-inline" onsubmit="return confirm('¿Estás seguro de que deseas eliminar esta cuenta? Esta acción es permanente.');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" title="Eliminar">
                                        <i class="fas fa-trash-alt"></i> Eliminar
                                    </button>
                                </form>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="{{ !Auth::user()->hasRole('contratista') ? '8' : '7' }}" class="text-center">
                            No se encontraron cuentas de cobro.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection