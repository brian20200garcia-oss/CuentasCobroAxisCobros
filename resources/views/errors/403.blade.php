@extends('layouts.app')

@section('content')
<div class="row justify-content-center mt-5">
    <div class="col-md-8 text-center">
        <div class="card shadow p-5">
            <h1 class="display-1 text-danger">403</h1>
            <h2 class="mb-4">Acceso Denegado</h2>
            <p class="lead">No tienes permiso para acceder a esta página.</p>
            
            @if(isset($role))
                <p class="text-muted small mt-3">
                    Roles requeridos: <strong>{{ $role }}</strong>.
                </p>
            @endif

            <a href="{{ url('/dashboard') }}" class="btn btn-primary mt-4">
                <i class="fas fa-arrow-left"></i> Volver al Dashboard
            </a>
        </div>
    </div>
</div>
@endsection