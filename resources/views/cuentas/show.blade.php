@extends('layouts.app')

@section('content')
{{-- AHORA USAMOS UNA SOLA COLUMNA CENTRADA (lg-9) --}}
<div class="row justify-content-center">
    <div class="col-lg-9"> {{-- <-- Una columna ancha y centrada --}}
        
        {{-- =============================================== --}}
        {{-- TARJETA 1: DETALLES Y ACCIONES --}}
        {{-- =============================================== --}}
        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <h5 class="m-0 font-weight-bold text-primary">
                    Detalle de Cuenta: {{ $cuenta->contrato->numero_contrato ?? 'N/A' }}
                </h5>
                {{-- Badge de Estado (Actualizado para 6 pasos) --}}
                <span class="badge fs-6
                    @if($cuenta->estado == 'creada') bg-primary
                    @elseif($cuenta->estado == 'aprobada_contabilidad') bg-info
                    @elseif($cuenta->estado == 'aprobada_supervisor') bg-info
                    @elseif($cuenta->estado == 'verificada_tesoreria') bg-warning text-dark
                    @elseif($cuenta->estado == 'autorizada_ordenador') bg-success
                    @elseif($cuenta->estado == 'pagada') bg-success
                    @elseif($cuenta->estado == 'rechazada') bg-danger
                    @else bg-secondary
                    @endif">
                    Estado: {{ str_replace('_', ' ', ucfirst($cuenta->estado)) }}
                </span>
            </div>

            <div class="card-body">
                
                {{-- SECCIÓN DE RECHAZO (Si existe) --}}
                @if($cuenta->estado == 'rechazada' && $cuenta->observacion_rechazo)
                    <div class="alert alert-danger">
                        <h5 class="alert-heading"><i class="fas fa-times-circle"></i> Cuenta Rechazada</h5>
                        <p><strong>Motivo del Rechazo:</strong></p>
                        <p class="mb-0 fst-italic">"{{ $cuenta->observacion_rechazo }}"</p>
                        <hr>
                        <p class="mb-0 small">Por favor, vaya al listado de cuentas, haga clic en "Corregir", actualice los soportes y vuelva a presentarla.</p>
                    </div>
                @endif

                {{-- SECCIÓN DE DETALLES --}}
                <div class="row mb-3">
                    <div class="col-md-6">
                        <p><strong>Contratista:</strong> {{ $cuenta->user->name ?? 'N/A' }}</p>
                        <p><strong>Contrato No:</strong> {{ $cuenta->contrato->numero_contrato ?? 'N/A' }}</p>
                        <p><strong>Concepto:</strong> {{ $cuenta->concepto_informe }}</p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Periodo:</strong> {{ \Carbon\Carbon::create()->month($cuenta->mes_cobro)->translatedFormat('F') }} {{ $cuenta->ano_cobro }}</p>
                        <p><strong>Valor:</strong> ${{ number_format($cuenta->valor_cobro, 0, ',', '.') }}</p>
                        <p><strong>Presentada:</strong> {{ \Carbon\Carbon::parse($cuenta->fecha_presentacion)->format('d/m/Y') }}</p>
                    </div>
                </div>

                <hr>

                {{-- =============================================== --}}
                {{-- SECCIÓN DE ACCIONES DEL FLUJO DE TRABAJO (6 PASOS) --}}
                {{-- =============================================== --}}

                @if (Auth::check() && !Auth::user()->hasRole('contratista') && $cuenta->estado != 'pagada' && $cuenta->estado != 'rechazada')
                    
                    {{-- 1. ACCIÓN DE CONTABILIDAD --}}
                    @if (Auth::user()->hasRole('contabilidad') && $cuenta->estado == 'creada')
                        <div class="card border-danger shadow-sm mb-4">
                            <div class="card-header bg-danger text-white">
                                <strong>PASO 1: Acción Requerida (Contabilidad)</strong>
                            </div>
                            <div class="card-body">
                                <p>Revisar los documentos soporte (RUT, ARL, EPS) y la información de la cuenta.</p>
                                <form action="{{ route('cuentas.aprobarContabilidad', $cuenta->id) }}" method="POST" class="d-inline me-2">
                                    @csrf
                                    <button type="submit" class="btn btn-success" onclick="return confirm('¿Confirma la aprobación documental?');"><i class="fas fa-check"></i> Aprobar (Contabilidad)</button>
                                </form>
                                <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#rechazoModal">
                                    <i class="fas fa-times"></i> Rechazar
                                </button>
                            </div>
                        </div>
                    @endif

                    {{-- 2. ACCIÓN DE SUPERVISOR --}}
                    @if (Auth::user()->hasRole('supervisor') && $cuenta->estado == 'aprobada_contabilidad')
                         <div class="card border-danger shadow-sm mb-4">
                            <div class="card-header bg-danger text-white">
                                <strong>PASO 2: Acción Requerida (Supervisor)</strong>
                            </div>
                            <div class="card-body">
                                <p>Revisar el informe técnico y certificar el cumplimiento de actividades.</p>
                                <form action="{{ route('cuentas.aprobarSupervisor', $cuenta->id) }}" method="POST" class="d-inline me-2">
                                    @csrf
                                    <button type="submit" class="btn btn-success" onclick="return confirm('¿Confirma la aprobación técnica?');"><i class="fas fa-check"></i> Aprobar (Supervisor)</button>
                                </form>
                                <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#rechazoModal">
                                    <i class="fas fa-times"></i> Rechazar
                                </button>
                            </div>
                        </div>
                    @endif

                    {{-- 3. ACCIÓN DE TESORERÍA (PREVIO) --}}
                    @if (Auth::user()->hasRole('tesoreria') && $cuenta->estado == 'aprobada_supervisor')
                        <div class="card border-danger shadow-sm mb-4">
                            <div class="card-header bg-danger text-white">
                                <strong>PASO 3: Acción Requerida (Tesorería - Previo)</strong>
                            </div>
                            <div class="card-body">
                                <p>Verificar datos de pago, retenciones y preparar la transacción.</p>
                                <form action="{{ route('cuentas.verificarTesoreria', $cuenta->id) }}" method="POST" class="d-inline me-2">
                                    @csrf
                                    <button type="submit" class="btn btn-success" onclick="return confirm('¿Confirma la verificación previa?');"><i class="fas fa-search-dollar"></i> Verificar (Tesorería)</button>
                                </form>
                                <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#rechazoModal">
                                    <i class="fas fa-times"></i> Rechazar
                                </button>
                            </div>
                        </div>
                    @endif

                    {{-- 4. ACCIÓN DE ORDENADOR DE GASTO --}}
                    @if (Auth::user()->hasRole('ordenador_gasto') && $cuenta->estado == 'verificada_tesoreria')
                        <div class="card border-danger shadow-sm mb-4">
                            <div class="card-header bg-danger text-white">
                                <strong>PASO 4: Acción Requerida (Ordenador de Gasto)</strong>
                            </div>
                            <div class="card-body">
                                <p>Revisión final y autorización del presupuesto para el gasto.</p>
                                <form action="{{ route('cuentas.autorizarOrdenador', $cuenta->id) }}" method="POST" class="d-inline me-2">
                                    @csrf
                                    <button type="submit" class="btn btn-success" onclick="return confirm('¿Confirma la autorización final del gasto?');"><i class="fas fa-gavel"></i> Autorizar Gasto (Ordenador)</button>
                                </form>
                                <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#rechazoModal">
                                    <i class="fas fa-times"></i> Rechazar
                                </button>
                            </div>
                        </div>
                    @endif
                    
                    {{-- 5. ACCIÓN DE TESORERÍA (PAGO FINAL) --}}
                    @if (Auth::user()->hasRole('tesoreria') && $cuenta->estado == 'autorizada_ordenador')
                        <div class="card border-danger shadow-sm mb-4">
                            <div class="card-header bg-danger text-white">
                                <strong>PASO 5: Acción Requerida (Tesorería - Pago Final)</strong>
                            </div>
                            <div class="card-body">
                                <p>Ejecutar el pago y subir el comprobante (egreso, transferencia).</p>
                                <form action="{{ route('cuentas.pagarTesoreria', $cuenta->id) }}" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    <div class="mb-3">
                                        <label for="archivo_comprobante" class="form-label">Subir Comprobante de Pago (PDF) <span class="text-danger">*</span></label>
                                        <input type="file" class="form-control" id="archivo_comprobante" name="archivo_comprobante" accept=".pdf" required>
                                    </div>
                                    <button type="submit" class="btn btn-success" onclick="return confirm('¿Confirma que el pago ha sido realizado?');"><i class="fas fa-dollar-sign"></i> Registrar Pago y Subir Comchazaro-bante</button>
                                </form>
                            </div>
                        </div>
                    @endif

                @endif {{-- Fin del if !contratista --}}

                {{-- Botón de Volver --}}
                <div class="mt-4 border-top pt-3">
                    <a href="{{ route('cuentas.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Volver al Listado
                    </a>
                </div>
            </div>
        </div> {{-- FIN DE LA TARJETA 1 --}}


        {{-- =============================================== --}}
        {{-- ¡ESTA ES LA TARJETA QUE DEBERÍA APARECER! --}}
        {{-- =============================================== --}}
        @if (Auth::check() && !Auth::user()->hasRole('contratista') && isset($documentosSoporte))
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h5 class="m-0 font-weight-bold text-warning"><i class="fas fa-folder-open"></i> Soportes del Contratista (Para Validación)</h5>
            </div>
            <div class="card-body">
                <p>Documentos base del contratista (RUT, ARL, EPS) para validar el Paso 1.</p>
                <div class="list-group">
                    @php
                        $tiposRequeridos = [
                            'rut' => 'RUT', 'cedula' => 'Cédula', 'arl' => 'ARL',
                            'eps' => 'EPS', 'pension' => 'Pensión', 'cert_bancaria' => 'Cert. Bancaria'
                        ];
                    @endphp

                    @foreach($tiposRequeridos as $slug => $descripcion)
                        @if(isset($documentosSoporte[$slug]))
                            @php $doc = $documentosSoporte[$slug]; @endphp
                            <a href="{{ Storage::url($doc->archivo_path) }}" target="_blank" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                                <div>
                                    <i class="fas fa-check-circle text-success me-2"></i>
                                    <strong>{{ $descripcion }}:</strong>
                                    <span class="text-muted small">{{ basename($doc->archivo_path) }}</span>
                                </div>
                                <span class="badge bg-success rounded-pill">Subido</span>
                            </a>
                        @else
                            <div class="list-group-item d-flex justify-content-between align-items-center">
                                <div>
                                    <i class="fas fa-times-circle text-danger me-2"></i>
                                    <strong>{{ $descripcion }}:</strong>
                                </div>
                                <span class="badge bg-danger rounded-pill">Faltante</span>
                            </div>
                        @endif
                    @endforeach
                </div>
            </div>
        </div>
        @endif
        {{-- === FIN DE LA NUEVA TARJETA === --}}


        {{-- =============================================== --}}
        {{-- TARJETA 3: SOPORTES DE LA CUENTA --}}
        {{-- =============================================== --}}
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h5 class="m-0 font-weight-bold text-primary"><i class="fas fa-paperclip"></i> Soportes de esta Cuenta</h5>
            </div>
            <div class="card-body">
                
                {{-- 1. Informe de Actividades --}}
                @include('cuentas.partials.file_preview', [
                    'titulo' => 'Informe de Actividades (PDF)',
                    'path' => $cuenta->archivo_informe_path,
                    'icono' => 'fa-file-alt'
                ])

                {{-- 2. Factura / Cuenta de Cobro --}}
                @if($cuenta->archivo_factura_path)
                    @include('cuentas.partials.file_preview', [
                        'titulo' => 'Factura / Cuenta de Cobro (PDF)',
                        'path' => $cuenta->archivo_factura_path,
                        'icono' => 'fa-file-invoice'
                    ])
                @endif

                {{-- 3. Firma Digital --}}
                @if($cuenta->archivo_firma_path)
                    @include('cuentas.partials.file_preview', [
                        'titulo' => 'Firma Digital del Contratista',
                        'path' => $cuenta->archivo_firma_path,
                        'icono' => 'fa-file-signature'
                    ])
                @endif

                {{-- 4. Comprobante de Pago (Solo si está pagada) --}}
                @if($cuenta->archivo_comprobante_pago_path)
                    @include('cuentas.partials.file_preview', [
                        'titulo' => 'Comprobante de Pago (Tesorería)',
                        'path' => $cuenta->archivo_comprobante_pago_path,
                        'icono' => 'fa-receipt'
                    ])
                @endif

            </div>
        </div> {{-- FIN DE LA TARJETA 3 --}}

    </div>
</div>

{{-- =============================================== --}}
{{-- MODAL GENÉRICO DE RECHAZO --}}
{{-- =============================================== --}}
@if (Auth::check() && !Auth::user()->hasRole('contratista'))
<div class="modal fade" id="rechazoModal" tabindex="-1" aria-labelledby="rechazoModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title" id="rechazoModalLabel"><i class="fas fa-times-circle"></i> Rechazar Cuenta de Cobro</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('cuentas.rechazar', $cuenta->id) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <p>Está a punto de rechazar esta cuenta y devolverla al contratista.</p>
                    <div class="mb-3">
                        <label for="observacion_rechazo" class="form-label">Motivo del Rechazo (Obligatorio)</label>
                        <textarea class="form-control" id="observacion_rechazo" name="observacion_rechazo" rows="4" required placeholder="Escriba aquí la justificación clara para el contratista..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-danger">Confirmar Rechazo</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif
@endsection