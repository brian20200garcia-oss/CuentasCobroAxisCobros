@extends('layouts.app')

@section('content')
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h5 class="m-0 font-weight-bold text-primary"><i class="fas fa-folder-open"></i> Mis Documentos de Soporte</h5>
    </div>
    <div class="card-body">
        <p>Mantén tus documentos de soporte actualizados. Estos archivos son requeridos por Contabilidad y Tesorería para la aprobación de tus cuentas de cobro.</p>
        <p>Documentos requeridos: <strong>RUT, Cédula, ARL, EPS, Pensión (si aplica) y Certificación Bancaria.</strong></p>

        <hr>

        {{-- Los mensajes de éxito/error se muestran via Toast --}}

        <div class="row">
            @forelse($checklist as $slug => $item)
            <div class="col-lg-6 mb-4">
                <div class="card h-100">
                    <div class="card-body">
                        <h5 class="card-title">{{ $item['descripcion'] }}</h5>
                        
                        {{-- Estado del Documento --}}
                        @if($item['subido'])
                            <div class="alert alert-success d-flex justify-content-between align-items-center">
                                <span>
                                    <i class="fas fa-check-circle"></i> <strong>Estado:</strong> Subido
                                </span>
                                <a href="{{ Storage::url($item['path']) }}" target="_blank" class="btn btn-sm btn-outline-success">
                                    <i class="fas fa-eye"></i> Ver Actual
                                </a>
                            </div>
                        @else
                            <div class="alert alert-warning">
                                <i class="fas fa-exclamation-triangle"></i> <strong>Estado:</strong> Pendiente
                            </div>
                        @endif

                        {{-- Formulario de Carga --}}
                        <form action="{{ route('documentos.upload') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" name="tipo_documento" value="{{ $slug }}">

                            <div class="mb-3">
                                <label for="archivo_{{ $slug }}" class="form-label small">{{ $item['subido'] ? 'Reemplazar archivo (PDF, JPG, PNG - Máx 2MB)' : 'Subir archivo (PDF, JPG, PNG - Máx 2MB)' }}</label>
                                <input type="file" class="form-control form-control-sm @error('archivo') is-invalid @enderror" id="archivo_{{ $slug }}" name="archivo" accept=".pdf,.jpg,.jpeg,.png" required>
                            </div>

                            {{-- Campo especial para planillas de seguridad social (ARL, EPS, PENSION) --}}
                            @if(in_array($slug, ['arl', 'eps', 'pension']))
                            <div class="mb-3">
                                <label for="fecha_vencimiento_{{ $slug }}" class="form-label small">Fecha de Vencimiento / Periodo Pagado</label>
                                <input type="date" class="form-control form-control-sm" id="fecha_vencimiento_{{ $slug }}" name="fecha_vencimiento">
                                <small class="form-text text-muted">Indica el último día del periodo que cubre esta planilla.</small>
                            </div>
                            @endif
                            
                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-upload"></i> {{ $item['subido'] ? 'Reemplazar Documento' : 'Subir Documento' }}
                                </button>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
            @empty
            <div class="col-12">
                <div class="alert alert-danger">Error: No se pudieron cargar los tipos de documentos requeridos. Contacte al administrador.</div>
            </div>
            @endforelse
        </div>

    </div>
</div>
@endsection