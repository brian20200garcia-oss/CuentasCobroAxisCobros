@extends('layouts.app')

@section('content')
<div class="card shadow mb-4">
    <div class="card-header py-3 d-flex justify-content-between align-items-center">
        <h5 class="m-0 font-weight-bold text-primary"><i class="fas fa-user-shield"></i> Gestión de Roles del Sistema</h5>
        <a href="{{ route('roles.create') }}" class="btn btn-success">
            <i class="fas fa-plus"></i> Crear Nuevo Rol
        </a>
    </div>
    <div class="card-body">
        
        <div class="table-responsive">
            <table class="table table-bordered table-striped table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Nombre (Slug)</th>
                        <th>Descripción</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($roles as $role)
                    <tr>
                        <td>{{ $role->id }}</td>
                        <td><span class="badge bg-secondary">{{ $role->name }}</span></td>
                        <td>{{ $role->description }}</td>
                        <td>
                            <a href="{{ route('roles.edit', $role->id) }}" class="btn btn-sm btn-warning" title="Editar Rol">
                                <i class="fas fa-edit"></i> Editar
                            </a>
                            {{-- Solo permitir borrar si no es un rol core --}}
                            @if(!in_array($role->name, ['alcalde', 'contratista', 'contabilidad', 'supervisor', 'tesoreria', 'ordenador_gasto']))
                                <form action="{{ route('roles.destroy', $role->id) }}" method="POST" class="d-inline" onsubmit="return confirm('¿Estás seguro de que deseas eliminar este rol?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" title="Eliminar Rol">
                                        <i class="fas fa-trash-alt"></i> Eliminar
                                    </button>
                                </form>
                            @else
                                <button class="btn btn-sm btn-danger" disabled title="Rol protegido por el sistema">
                                    <i class="fas fa-trash-alt"></i> Eliminar
                                </button>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-center">
                            No se encontraron roles.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection