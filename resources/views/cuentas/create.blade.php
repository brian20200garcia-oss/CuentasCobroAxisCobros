@extends('layouts.app')

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        var canvas = document.getElementById('signature-pad');
        var signaturePad = new SignaturePad(canvas, {
            backgroundColor: 'rgb(255, 255, 255)' // Fondo blanco
        });

        // Limpiar la firma
        document.getElementById('clear-signature').addEventListener('click', function (event) {
            event.preventDefault();
            signaturePad.clear();
        });

        // Capturar la firma antes de enviar el formulario
        var form = document.getElementById('cuenta-form');
        form.addEventListener('submit', function(event) {
            if (signaturePad.isEmpty()) {
                alert("La firma digital es obligatoria.");
                event.preventDefault(); // Detiene el envío
            } else {
                // Si no está vacía, guarda la firma en el input oculto
                document.getElementById('signature-data').value = signaturePad.toDataURL('image/png');
            }
        });

        // Ajustar el tamaño del canvas al cambiar el tamaño de la ventana
        function resizeCanvas() {
            var ratio =  Math.max(window.devicePixelRatio || 1, 1);
            canvas.width = canvas.offsetWidth * ratio;
            canvas.height = canvas.offsetHeight * ratio;
            canvas.getContext("2d").scale(ratio, ratio);
            signaturePad.clear(); // Limpia la firma al redimensionar
        }
        window.addEventListener("resize", resizeCanvas);
        resizeCanvas();
    });
</script>
@endpush

@section('content')
<style>
    /* Estilos para el pad de firma */
    #signature-pad-container {
        border: 1px solid #ced4da;
        border-radius: 0.375rem;
        position: relative;
    }
    canvas {
        width: 100%;
        height: 250px;
        display: block;
    }
    #clear-signature {
        position: absolute;
        top: 10px;
        right: 10px;
        z-index: 10;
    }
</style>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="fas fa-plus-circle"></i> Crear Nueva Cuenta de Cobro</h5>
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

                    <form method="POST" action="{{ route('cuentas.store') }}" enctype="multipart/form-data" id="cuenta-form">
                        @csrf

                        {{-- SECCIÓN 1: DATOS DEL CONTRATO --}}
                        <h5 class="mb-3">1. Datos de la Cuenta</h5>
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label for="contrato_id" class="form-label">Contrato Asociado <span class="text-danger">*</span></label>
                                <select class="form-select @error('contrato_id') is-invalid @enderror" id="contrato_id" name="contrato_id" required>
                                    <option value="">Seleccione el contrato...</option>
                                    @foreach($contratosActivos as $contrato)
                                        <option value="{{ $contrato->id }}" {{ old('contrato_id') == $contrato->id ? 'selected' : '' }}>
                                            No. {{ $contrato->numero_contrato }} ({{ Str::limit($contrato->objeto, 80) }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label for="mes_cobro" class="form-label">Mes de Cobro <span class="text-danger">*</span></label>
                                <select class="form-select @error('mes_cobro') is-invalid @enderror" id="mes_cobro" name="mes_cobro" required>
                                    <option value="">Seleccione mes...</option>
                                    @for ($i = 1; $i <= 12; $i++)
                                        <option value="{{ $i }}" {{ old('mes_cobro') == $i ? 'selected' : '' }}>{{ \Carbon\Carbon::create()->month($i)->translatedFormat('F') }}</option>
                                    @endfor
                                </select>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="ano_cobro" class="form-label">Año de Cobro <span class="text-danger">*</span></label>
                                <input type="number" class="form-control @error('ano_cobro') is-invalid @enderror" id="ano_cobro" name="ano_cobro" value="{{ old('ano_cobro', date('Y')) }}" required>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="valor_cobro" class="form-label">Valor a Cobrar ($) <span class="text-danger">*</span></label>
                                <input type="number" step="0.01" class="form-control @error('valor_cobro') is-invalid @enderror" id="valor_cobro" name="valor_cobro" value="{{ old('valor_cobro') }}" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="concepto_informe" class="form-label">Concepto / Resumen de Actividades <span class="text-danger">*</span></label>
                            <textarea class="form-control @error('concepto_informe') is-invalid @enderror" id="concepto_informe" name="concepto_informe" rows="3" required>{{ old('concepto_informe') }}</textarea>
                        </div>

                        <hr class="my-4">

                        {{-- SECCIÓN 2: DOCUMENTOS REQUERIDOS --}}
                        <h5 class="mb-3">2. Documentos Adjuntos</h5>
                        <div class="mb-3">
                            <label for="archivo_informe" class="form-label">Informe de Actividades (PDF) <span class="text-danger">*</span></label>
                            <input type="file" class="form-control @error('archivo_informe') is-invalid @enderror" id="archivo_informe" name="archivo_informe" accept=".pdf" required>
                            <small class="form-text text-muted">PDF con el informe de actividades del mes.</small>
                        </div>
                        <div class="mb-3">
                            <label for="archivo_factura" class="form-label">Factura o Cuenta de Cobro (PDF, Opcional)</label>
                            <input type="file" class="form-control @error('archivo_factura') is-invalid @enderror" id="archivo_factura" name="archivo_factura" accept=".pdf">
                            <small class="form-text text-muted">El documento formal de Cuenta de Cobro o Factura Electrónica (si aplica).</small>
                        </div>

                        <hr class="my-4">

                        {{-- SECCIÓN 3: FIRMA DIGITAL --}}
                        <h5 class="mb-3">3. Firma del Contratista</h5>
                        <p>Yo, {{ Auth::user()->name }}, certifico que la información y los documentos adjuntos son veraces.</p>
                        <div id="signature-pad-container">
                            <canvas id="signature-pad"></canvas>
                            <button id="clear-signature" class="btn btn-sm btn-outline-danger"><i class="fas fa-times"></i> Borrar</button>
                        </div>
                        <small class="form-text text-muted">Por favor, firme en el recuadro de arriba con el mouse o el dedo.</small>
                        
                        {{-- Input oculto para guardar la data Base64 de la firma --}}
                        <input type="hidden" name="signature_data" id="signature-data">
                        
                        <hr class="my-4">

                        <button type="submit" class="btn btn-primary btn-lg">
                            <i class="fas fa-paper-plane"></i> Presentar Cuenta de Cobro
                        </button>
                        <a href="{{ route('cuentas.index') }}" class="btn btn-secondary">Cancelar</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection