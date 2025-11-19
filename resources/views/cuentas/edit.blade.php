@extends('layouts.app')

@push('scripts')
{{-- (No incluimos la firma aquí, asumimos que no se puede cambiar) --}}
@endpush

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card shadow">
                <div class="card-header bg-warning text-dark">
                    <h5 class="mb-0"><i class="fas fa-edit"></i> Corregir Cuenta de Cobro Rechazada</h5>
                </div>

                <div class="card-body">

                    <div class="alert alert-danger">
                        <strong>Motivo del Rechazo:</strong> {{ $cuenta->observacion_rechazo ?? 'No especificado.' }}
                    </div>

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

                    {{-- Nota: La ruta 'cuentas.update' y el método 'PUT' están en desarrollo en el controlador --}}
                    {{-- Por ahora, esta vista es un marcador de posición --}}
                    <form method="POST" action="{{ route('cuentas.update', $cuenta->id) }}" enctype="multipart/form-data" id="cuenta-form-edit">
                        @csrf
                        @method('PUT')

                        <p class="text-muted">El controlador 'CuentaCobroController' aún no tiene la lógica de 'update'. Esta vista es un marcador de posición para cuando se implemente.</p>

                        {{-- SECCIÓN 1: DATOS (Bloqueados o editables) --}}
                        <h5 class="mb-3">1. Datos de la Cuenta (Corregir)</h5>
                        <div class="mb-3">
                            <label for="contrato_id" class="form-label">Contrato Asociado</label>
                            <select class="form-select" id="contrato_id" name="contrato_id" disabled>
                                <option value="{{ $cuenta->contrato_id }}">{{ $cuenta->contrato->numero_contrato }}</option>
                            </select>
                            <small>El contrato no se puede cambiar.</small>
                        </div>
                        
                        {{-- (Campos de Mes, Año, Valor, Concepto... irían aquí) --}}
                        <div class="mb-3">
                            <label for="concepto_informe" class="form-label">Concepto / Resumen de Actividades</label>
                            <textarea class="form-control" name="concepto_informe" rows="3">{{ old('concepto_informe', $cuenta->concepto_informe) }}</textarea>
                        </div>


                        <hr class="my-4">

                        {{-- SECCIÓN 2: DOCUMENTOS (Para reemplazar) --}}
                        <h5 class="mb-3">2. Reemplazar Documentos Adjuntos (Opcional)</h5>
                        <div class="mb-3">
                            <label for="archivo_informe" class="form-label">Reemplazar Informe de Actividades (PDF)</label>
                            <input type="file" class="form-control" name="archivo_informe" accept=".pdf">
                            <a href="{{ Storage::url($cuenta->archivo_informe_path) }}" target="_blank">Ver actual</a>
                        </div>
                        <div class="mb-3">
                            <label for="archivo_factura" class="form-label">Reemplazar Factura (PDF)</label>
                            <input type="file" class="form-control" name="archivo_factura" accept=".pdf">
                            @if($cuenta->archivo_factura_path)
                                <a href="{{ Storage::url($cuenta->archivo_factura_path) }}" target="_blank">Ver actual</a>
                            @endif
                        </div>
                        
                        <hr class="my-4">

                        <button type="submit" class="btn btn-warning btn-lg" disabled>
                            <i class="fas fa-paper-plane"></i> Volver a Presentar Cuenta (Lógica 'Update' pendiente)
                        </button>
                        <a href="{{ route('cuentas.index') }}" class="btn btn-secondary">Cancelar</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection