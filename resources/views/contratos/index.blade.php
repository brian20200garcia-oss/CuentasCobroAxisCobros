@extends('layouts.app')

@section('content')
<div class="card shadow mb-4">
    <div class="card-header py-3 d-flex justify-content-between align-items-center">
        <h5 class="m-0 font-weight-bold text-primary">
            <i class="fas fa-file-signature"></i> 
            {{-- Título dinámico --}}
            @if(Auth::user()->hasRole('contratista'))
                Mis Contratos
            @else
                Gestión de Contratos
            @endif
        </h5>
        
        {{-- Ocultar botón si es contratista --}}
        @if(!Auth::user()->hasRole('contratista'))
            <a href="{{ route('contratos.create') }}" class="btn btn-success">
                <i class="fas fa-plus"></i> Crear Nuevo Contrato
            </a>
        @endif
    </div>
    <div class="card-body">
        
        <div class="table-responsive">
            <table class="table table-bordered table-striped table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>No. Contrato</th>
                        
                        {{-- Ocultar columna si es contratista --}}
                        @if(!Auth::user()->hasRole('contratista'))
                            <th>Contratista Asignado</th>
                        @endif

                        <th>Objeto (Resumen)</th>
                        <th>Valor Total</th>
                        <th>Estado</th>
                        <th>Archivos</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($contratos as $contrato)
                    <tr>
                        <td>{{ $contrato->id }}</td>
                        <td>{{ $contrato->numero_contrato }}</td>
                        
                        @if(!Auth::user()->hasRole('contratista'))
                            <td>{{ $contrato->user->name ?? 'N/A' }}</td>
                        @endif

                        <td>{{ Str::limit($contrato->objeto, 60) }}</td>
                        <td>${{ number_format($contrato->valor_total, 0, ',', '.') }}</td>
                        <td>
                            <span class="badge {{ $contrato->estado == 'activo' ? 'bg-success' : 'bg-secondary' }}">
                                {{ ucfirst($contrato->estado) }}
                            </span>
                        </td>
                        <td>
                            @if($contrato->archivo_contrato_path)
                                <a href="{{ Storage::url($contrato->archivo_contrato_path) }}" target="_blank" class="btn btn-sm btn-outline-primary" title="Ver Contrato PDF">
                                    <i class="fas fa-file-pdf"></i> Contrato
                                </a>
                            @endif
                            @if($contrato->archivo_polizas_path)
                                <a href="{{ Storage::url($contrato->archivo_polizas_path) }}" target="_blank" class="btn btn-sm btn-outline-warning" title="Ver Pólizas PDF">
                                    <i class="fas fa-shield-alt"></i> Pólizas
                                </a>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        {{-- Colspan dinámico según el rol --}}
                        <td colspan="{{ !Auth::user()->hasRole('contratista') ? '7' : '6' }}" class="text-center">
                            @if(Auth::user()->hasRole('contratista'))
                                No tienes contratos asignados.
                            @else
                                Aún no se han creado contratos.
                            @endif
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection