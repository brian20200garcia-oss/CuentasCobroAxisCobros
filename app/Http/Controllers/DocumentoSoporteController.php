<?php

namespace App\Http\Controllers;

use App\Models\DocumentoSoporte;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class DocumentoSoporteController extends Controller
{
    // Define los documentos requeridos en Colombia
    private $tiposDocumento = [
        'rut' => 'RUT (Actualizado)',
        'cedula' => 'Cédula de Ciudadanía (PDF)',
        'arl' => 'Planilla ARL (Mes Vigente)',
        'eps' => 'Planilla EPS (Mes Vigente)',
        'pension' => 'Planilla Pensión (Mes Vigente)',
        'cert_bancaria' => 'Certificación Bancaria'
    ];

    /**
     * Muestra el "checklist" de documentos del contratista.
     */
    public function index()
    {
        $user_id = Auth::id();
        $documentosActuales = DocumentoSoporte::where('user_id', $user_id)
                                ->pluck('archivo_path', 'tipo_documento'); // Obtiene [ 'rut' => 'ruta/archivo.pdf', ... ]

        // Prepara el checklist para la vista
        $checklist = [];
        foreach ($this->tiposDocumento as $slug => $descripcion) {
            $checklist[$slug] = [
                'descripcion' => $descripcion,
                'path' => $documentosActuales->get($slug), // null si no existe
                'subido' => $documentosActuales->has($slug)
            ];
        }

        return view('documentos.index', compact('checklist'));
    }

    /**
     * Sube o reemplaza un documento de soporte.
     */
    public function upload(Request $request)
    {
        $request->validate([
            'tipo_documento' => 'required|string|in:' . implode(',', array_keys($this->tiposDocumento)),
            'archivo' => 'required|file|mimes:pdf,jpg,png|max:2048', // 2MB max
            'fecha_vencimiento' => 'nullable|date' // Para ARL/EPS
        ]);

        $user_id = Auth::id();
        $tipo = $request->tipo_documento;

        // 1. Buscar si ya existe un documento de este tipo para borrar el viejo
        $documentoExistente = DocumentoSoporte::where('user_id', $user_id)
                                              ->where('tipo_documento', $tipo)
                                              ->first();

        if ($documentoExistente && $documentoExistente->archivo_path) {
            Storage::disk('public')->delete($documentoExistente->archivo_path);
        }

        // 2. Subir el nuevo archivo
        $path = $request->file('archivo')->store('documentos_soporte', 'public');

        // 3. Actualizar o Crear el registro
        DocumentoSoporte::updateOrCreate(
            ['user_id' => $user_id, 'tipo_documento' => $tipo], // Llaves para buscar
            [
                'archivo_path' => $path,
                'fecha_vencimiento' => $request->fecha_vencimiento
            ] // Valores para actualizar/crear
        );

        return redirect()->route('documentos.index')->with('success', '¡Documento "' . $this->tiposDocumento[$tipo] . '" actualizado!');
    }
}
