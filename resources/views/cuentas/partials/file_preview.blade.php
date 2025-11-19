@if(isset($path) && $path)
    @php
        $url = Storage::url($path);
        $extension = strtolower(pathinfo($path, PATHINFO_EXTENSION));
    @endphp

    <div class="card mb-3">
        <div class="card-header small">
            <i class="fas {{ $icono ?? 'fa-file' }} me-1"></i> {{ $titulo }}
        </div>
        <div class="card-body p-0" style="max-height: 400px; overflow: hidden;">
            @if(in_array($extension, ['jpg', 'jpeg', 'png', 'gif', 'bmp', 'svg', 'webp']))
                {{-- Es una IMAGEN (ej: la Firma) --}}
                <img src="{{ $url }}" alt="Previsualización de {{ $titulo }}" style="width: 100%; height: auto;">
            
            @elseif($extension == 'pdf')
                {{-- Es un PDF --}}
                <iframe src="{{ $url }}" style="width: 100%; height: 400px; border: none;">
                    Tu navegador no soporta la previsualización de PDFs. 
                </iframe>
            @endif
        </div>
        <div class="card-footer text-center small">
            <a href="{{ $url }}" target="_blank" class="btn btn-sm btn-outline-primary">
                <i class="fas fa-download"></i> Descargar/Abrir ({{ basename($path) }})
            </a>
        </div>
    </div>
@endif