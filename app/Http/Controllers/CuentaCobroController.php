<?php

namespace App\Http\Controllers;

use App\Models\CuentaCobro;
use App\Models\Contrato;
use App\Models\DocumentoSoporte; // <-- ¡AÑADIR IMPORTACIÓN!
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str; // Para la firma digital

class CuentaCobroController extends Controller
{
    /**
     * Muestra la lista de Cuentas de Cobro basado en el rol.
     */
    public function index()
    {
        $user = Auth::user();
        $query = CuentaCobro::with('user', 'contrato')->latest();

        switch ($user->role->name) {
            case 'contratista':
                // Contratista solo ve sus propias cuentas
                $query->where('user_id', $user->id);
                break;
            case 'contabilidad':
                // Contabilidad ve las recién creadas
                $query->where('estado', 'creada');
                break;
            case 'supervisor':
                // Supervisor ve las aprobadas por contabilidad
                $query->where('estado', 'aprobada_contabilidad');
                break;
            case 'tesoreria':
                // Tesorería ve en dos pasos: verificación y pago
                $query->whereIn('estado', ['aprobada_supervisor', 'autorizada_ordenador']);
                break;
            case 'ordenador_gasto':
                // Ordenador ve las verificadas por tesorería
                $query->where('estado', 'verificada_tesoreria');
                break;
            case 'alcalde':
                // Alcalde ve todo (no se aplica filtro)
                break;
            default:
                // Por si acaso, no mostrar nada si no tiene rol de flujo
                $query->where('id', -1); // Devuelve vacío
                break;
        }

        $cuentas = $query->get();
        return view('cuentas.index', compact('cuentas'));
    }

    /**
     * Muestra el formulario para crear una nueva Cuenta de Cobro.
     */
    public function create()
    {
        $user_id = Auth::id();
        
        // 1. Verificar que el contratista tenga contratos activos
        $contratosActivos = Contrato::where('user_id', $user_id)
                                    ->where('estado', 'activo')
                                    ->get();

        if ($contratosActivos->isEmpty()) {
            return redirect()->route('dashboard')->with('error', 'No tienes contratos activos. Habla con Contabilidad para que te asignen uno.');
        }

        // 2. Verificar que el contratista haya subido sus documentos de soporte
        $documentosRequeridos = ['rut', 'cedula', 'arl', 'eps', 'cert_bancaria']; // Pension es opcional
        $documentosFaltantes = [];
        $documentosSubidos = DocumentoSoporte::where('user_id', $user_id)->pluck('tipo_documento')->toArray();

        foreach ($documentosRequeridos as $doc) {
            if (!in_array($doc, $documentosSubidos)) {
                $documentosFaltantes[] = strtoupper($doc);
            }
        }

        if (!empty($documentosFaltantes)) {
            $mensaje = 'Debes subir todos tus documentos de soporte antes de crear una cuenta. Faltan: ' . implode(', ', $documentosFaltantes);
            return redirect()->route('documentos.index')->with('error', $mensaje);
        }

        return view('cuentas.create', compact('contratosActivos'));
    }

    /**
     * Almacena la nueva Cuenta de Cobro (con firma).
     */
    public function store(Request $request)
    {
        $request->validate([
            'contrato_id' => 'required|exists:contratos,id',
            'mes_cobro' => 'required|integer|min:1|max:12',
            'ano_cobro' => 'required|integer|min:2020',
            'valor_cobro' => 'required|numeric|min:1',
            'concepto_informe' => 'required|string',
            'archivo_informe' => 'required|file|mimes:pdf|max:10240', // 10MB PDF
            'archivo_factura' => 'nullable|file|mimes:pdf|max:5120',  // 5MB PDF
            'signature_data' => 'required|string' // Base64 de la firma
        ]);

        $user_id = Auth::id();

        // 1. Subir Informe
        $pathInforme = $request->file('archivo_informe')->store('informes', 'public');
        
        // 2. Subir Factura (si existe)
        $pathFactura = $request->hasFile('archivo_factura')
            ? $request->file('archivo_factura')->store('facturas', 'public')
            : null;

        // 3. Procesar y guardar la Firma Digital
        $pathFirma = $this->guardarFirmaDigital($request->input('signature_data'), $user_id);

        // 4. Crear el registro
        CuentaCobro::create([
            'contrato_id' => $request->contrato_id,
            'user_id' => $user_id,
            'fecha_presentacion' => now(),
            'mes_cobro' => $request->mes_cobro,
            'ano_cobro' => $request->ano_cobro,
            'valor_cobro' => $request->valor_cobro,
            'concepto_informe' => $request->concepto_informe,
            'archivo_informe_path' => $pathInforme,
            'archivo_factura_path' => $pathFactura,
            'archivo_firma_path' => $pathFirma,
            'estado' => 'creada',
        ]);

        return redirect()->route('cuentas.index')->with('success', '¡Cuenta de Cobro creada y firmada exitosamente! Ha pasado a Contabilidad para revisión.');
    }

    /**
     * Helper para guardar la firma (Base64) como un archivo PNG.
     */
    private function guardarFirmaDigital($dataBase64, $userId)
    {
        if (preg_match('/^data:image\/(\w+);base64,/', $dataBase64, $type)) {
            $data = substr($dataBase64, strpos($dataBase64, ',') + 1);
            $type = strtolower($type[1]); // 'png', 'jpeg', etc.

            if (!in_array($type, ['jpg', 'jpeg', 'gif', 'png'])) {
                throw new \Exception('Tipo de imagen de firma no válido');
            }
            $data = base64_decode($data);
            if ($data === false) {
                throw new \Exception('Falla al decodificar la firma (base64)');
            }
        } else {
            throw new \Exception('URI de firma (data) no tiene el formato correcto');
        }

        $fileName = 'firmas/firma_' . $userId . '_' . time() . '.' . $type;
        Storage::disk('public')->put($fileName, $data);
        return $fileName;
    }


    /**
     * Muestra la Cuenta de Cobro (¡MODIFICADO!)
     */
    public function show(CuentaCobro $cuenta)
    {
        $user = Auth::user();
        $documentosSoporte = null;

        // --- ¡ESTA ES LA LÓGICA CLAVE QUE FALTA! ---
        // Si el usuario es un aprobador (no contratista), cargar los documentos de soporte
        // del contratista que CREÓ la cuenta.
        if (!$user->hasRole('contratista')) {
            $documentosSoporte = DocumentoSoporte::where('user_id', $cuenta->user_id)
                                ->get()
                                ->keyBy('tipo_documento'); // Organiza por ej: 'rut', 'arl'
        }
        
        // Se envían 'cuenta' y 'documentosSoporte' a la vista
        return view('cuentas.show', compact('cuenta', 'documentosSoporte'));
    }

    /**
     * Muestra el formulario de edición (si está rechazada).
     */
    public function edit(CuentaCobro $cuenta)
    {
        // Solo el dueño y si está rechazada
        if ($cuenta->user_id !== Auth::id() || $cuenta->estado != 'rechazada') {
            abort(403, 'No puedes editar esta cuenta.');
        }

        $contratosActivos = Contrato::where('user_id', Auth::id())
                                    ->where('estado', 'activo')
                                    ->get();

        return view('cuentas.edit', compact('cuenta', 'contratosActivos'));
    }

    /**
     * Actualiza una cuenta (si fue rechazada).
     */
    public function update(Request $request, CuentaCobro $cuenta)
    {
        // Solo el dueño y si está rechazada
        if ($cuenta->user_id !== Auth::id() || $cuenta->estado != 'rechazada') {
            abort(403, 'No puedes editar esta cuenta.');
        }

        $request->validate([
            'concepto_informe' => 'required|string',
            'archivo_informe' => 'nullable|file|mimes:pdf|max:10240', // 10MB PDF
            'archivo_factura' => 'nullable|file|mimes:pdf|max:5120',  // 5MB PDF
        ]);

        // Actualizar campos de texto
        $cuenta->concepto_informe = $request->concepto_informe;
        
        // Actualizar Informe (si se subió uno nuevo)
        if ($request->hasFile('archivo_informe')) {
            Storage::disk('public')->delete($cuenta->archivo_informe_path);
            $cuenta->archivo_informe_path = $request->file('archivo_informe')->store('informes', 'public');
        }
        
        // Actualizar Factura (si se subió una nueva)
        if ($request->hasFile('archivo_factura')) {
            Storage::disk('public')->delete($cuenta->archivo_factura_path);
            $cuenta->archivo_factura_path = $request->file('archivo_factura')->store('facturas', 'public');
        }

        // Cambiar estado de 'rechazada' a 'creada' para re-iniciar el flujo
        $cuenta->estado = 'creada';
        $cuenta->observacion_rechazo = null; // Limpiar la observación
        
        $cuenta->save();

        return redirect()->route('cuentas.index')->with('success', '¡Cuenta de Cobro corregida y presentada nuevamente!');
    }

    /**
     * Elimina la Cuenta de Cobro.
     */
    public function destroy(CuentaCobro $cuenta)
    {
        // Solo el Alcalde puede eliminar
        if (!Auth::user()->hasRole('alcalde')) {
            abort(403, 'No tienes permisos para eliminar cuentas.');
        }

        // (Borrar todos los archivos asociados)
        Storage::disk('public')->delete([
            $cuenta->archivo_informe_path,
            $cuenta->archivo_factura_path,
            $cuenta->archivo_firma_path,
            $cuenta->archivo_comprobante_pago_path
        ]);
        
        $cuenta->delete();
        
        return redirect()->route('cuentas.index')->with('success', '¡Cuenta de Cobro eliminada permanentemente!');
    }


    // ===============================================
    // MÉTODOS DEL NUEVO FLUJO DE TRABAJO (6 PASOS)
    // ===============================================

    // Paso 1: Contabilidad
    public function aprobarContabilidad(CuentaCobro $cuenta)
    {
        $cuenta->update(['estado' => 'aprobada_contabilidad']);
        return back()->with('success', 'Paso 1: Revisión documental aprobada.');
    }

    // Paso 2: Supervisor
    public function aprobarSupervisor(CuentaCobro $cuenta)
    {
        $cuenta->update(['estado' => 'aprobada_supervisor']);
        return back()->with('success', 'Paso 2: Revisión técnica (Supervisor) aprobada.');
    }

    // Paso 3: Tesorería (Previo)
    public function verificarTesoreria(CuentaCobro $cuenta)
    {
        $cuenta->update(['estado' => 'verificada_tesoreria']);
        return back()->with('success', 'Paso 3: Verificación previa (Tesorería) aprobada.');
    }

    // Paso 4: Ordenador de Gasto
    public function autorizarOrdenador(CuentaCobro $cuenta)
    {
        $cuenta->update(['estado' => 'autorizada_ordenador']);
        return back()->with('success', 'Paso 4: Gasto autorizado (Ordenador) exitosamente.');
    }

    // Paso 5: Tesorería (Pago Final)
    public function pagarTesoreria(Request $request, CuentaCobro $cuenta)
    {
        $request->validate([
            'archivo_comprobante' => 'required|file|mimes:pdf|max:2048' // 2MB
        ]);

        $pathComprobante = $request->file('archivo_comprobante')->store('comprobantes_pago', 'public');

        $cuenta->update([
            'estado' => 'pagada',
            'archivo_comprobante_pago_path' => $pathComprobante
        ]);
        
        return back()->with('success', 'Paso 5: ¡Pago registrado y comprobante subido!');
    }

    // Paso X: Rechazo
    public function rechazar(Request $request, CuentaCobro $cuenta)
    {
        $request->validate([
            'observacion_rechazo' => 'required|string|min:10'
        ]);

        $cuenta->update([
            'estado' => 'rechazada',
            'observacion_rechazo' => $request->input('observacion_rechazo')
        ]);
        
        return back()->with('success', 'La cuenta ha sido rechazada y devuelta al contratista.');
    }
}