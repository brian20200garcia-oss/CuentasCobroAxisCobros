@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card shadow">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0"><i class="fas fa-plus-circle"></i> Crear y Asignar Nuevo Contrato</h5>
                </div>

                <div class="card-body">
                    
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <strong>¡Error!</strong> Hay problemas con los datos ingresados:
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('contratos.store') }}" enctype="multipart/form-data">
                        @csrf

                        <div class="mb-3">
                            <label for="user_id" class="form-label">Asignar a Contratista <span class="text-danger">*</span></label>
                            <select class="form-select @error('user_id') is-invalid @enderror" id="user_id" name="user_id" required>
                                <option value="">Seleccione un contratista...</option>
                                @foreach($contratistas as $contratista)
                                    <option value="{{ $contratista->id }}" {{ old('user_id') == $contratista->id ? 'selected' : '' }}>
                                        {{ $contratista->name }} ({{ $contratista->email }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="numero_contrato" class="form-label">Número de Contrato <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('numero_contrato') is-invalid @enderror" id="numero_contrato" name="numero_contrato" value="{{ old('numero_contrato') }}" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="objeto" class="form-label">Objeto del Contrato <span class="text-danger">*</span></label>
                            <textarea class="form-control @error('objeto') is-invalid @enderror" id="objeto" name="objeto" rows="3" required>{{ old('objeto') }}</textarea>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label for="valor_total" class="form-label">Valor Total ($) <span class="text-danger">*</span></label>
                                <input type="number" step="0.01" class="form-control @error('valor_total') is-invalid @enderror" id="valor_total" name="valor_total" value="{{ old('valor_total') }}" required>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="fecha_inicio" class="form-label">Fecha de Inicio <span class="text-danger">*</span></label>
                                <input type="date" class="form-control @error('fecha_inicio') is-invalid @enderror" id="fecha_inicio" name="fecha_inicio" value="{{ old('fecha_inicio') }}" required>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="fecha_fin" class="form-label">Fecha de Fin <span class="text-danger">*</span></label>
                                <input type="date" class="form-control @error('fecha_fin') is-invalid @enderror" id="fecha_fin" name="fecha_fin" value="{{ old('fecha_fin') }}" required>
                            </div>
                        </div>

                        <hr class="my-4">

                        <div class="mb-3">
                            <label for="archivo_contrato" class="form-label">Subir Contrato Firmado (PDF, Opcional)</label>
                            <input type="file" class="form-control @error('archivo_contrato') is-invalid @enderror" id="archivo_contrato" name="archivo_contrato" accept=".pdf">
                        </div>
                        
                        <div class="mb-4">
                            <label for="archivo_polizas" class="form-label">Subir Pólizas (PDF, Opcional)</label>
                            <input type="file" class="form-control @error('archivo_polizas') is-invalid @enderror" id="archivo_polizas" name="archivo_polizas" accept=".pdf">
                        </div>


                        <button type="submit" class="btn btn-primary btn-lg">
                            <i class="fas fa-save"></i> Guardar Contrato
                        </button>
                        <a href="{{ route('contratos.index') }}" class="btn btn-secondary">Cancelar</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection