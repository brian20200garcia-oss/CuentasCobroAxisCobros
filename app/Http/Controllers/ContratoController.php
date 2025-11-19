<?php

namespace App\Http\Controllers;

use App\Models\Contrato;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth; // <-- IMPORTANTE: Añadir Auth

class ContratoController extends Controller
{
    // Muestra la lista de todos los contratos (PARA ADMIN/CONTABILIDAD)
    public function index()
    {
        $contratos = Contrato::with('user')->latest()->get();
        return view('contratos.index', compact('contratos'));
    }

    // --- ¡NUEVO MÉTODO AÑADIDO AQUÍ! ---
    /**
     * Muestra la lista de contratos del propio contratista.
     */
    public function contractorIndex()
    {
        $contratista_id = Auth::id();
        $contratos = Contrato::where('user_id', $contratista_id)->latest()->get();
        // Reutilizamos la misma vista 'index' que usa el admin
        return view('contratos.index', compact('contratos'));
    }
    // --- FIN DEL NUEVO MÉTODO ---

    // Muestra el formulario para crear un nuevo contrato
    public function create()
    {
        // Solo necesitamos los usuarios que son 'contratistas'
        $contratistas = User::whereHas('role', fn($q) => $q->where('name', 'contratista'))->get();
        return view('contratos.create', compact('contratistas'));
    }

    // Almacena el nuevo contrato
    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'numero_contrato' => 'required|string|unique:contratos',
            'objeto' => 'required|string',
            'valor_total' => 'required|numeric',
            'fecha_inicio' => 'required|date',
            'fecha_fin' => 'required|date|after_or_equal:fecha_inicio',
            'archivo_contrato' => 'nullable|file|mimes:pdf|max:10240', // 10MB
            'archivo_polizas' => 'nullable|file|mimes:pdf|max:10240',
        ]);

        $pathContrato = $request->hasFile('archivo_contrato') 
            ? $request->file('archivo_contrato')->store('contratos', 'public') 
            : null;

        $pathPolizas = $request->hasFile('archivo_polizas')
            ? $request->file('archivo_polizas')->store('polizas', 'public')
            : null;

        Contrato::create([
            'user_id' => $request->user_id,
            'numero_contrato' => $request->numero_contrato,
            'objeto' => $request->objeto,
            'valor_total' => $request->valor_total,
            'fecha_inicio' => $request->fecha_inicio,
            'fecha_fin' => $request->fecha_fin,
            'archivo_contrato_path' => $pathContrato,
            'archivo_polizas_path' => $pathPolizas,
            'estado' => 'activo',
        ]);

        return redirect()->route('contratos.index')->with('success', 'Contrato creado y asignado exitosamente.');
    }

    // (Dejaremos edit, show y destroy vacíos por ahora para simplificar)
    public function show(Contrato $contrato) { 
        // Lógica para mostrar un contrato individual (opcional)
        return view('contratos.show', compact('contrato'));
    }

    public function edit(Contrato $contrato) { 
        // Lógica para editar
        $contratistas = User::whereHas('role', fn($q) => $q->where('name', 'contratista'))->get();
        return view('contratos.edit', compact('contrato', 'contratistas'));
    }

    public function update(Request $request, Contrato $contrato) { 
        // Lógica para actualizar
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'numero_contrato' => 'required|string|unique:contratos,numero_contrato,' . $contrato->id,
            'objeto' => 'required|string',
            'valor_total' => 'required|numeric',
            'fecha_inicio' => 'required|date',
            'fecha_fin' => 'required|date|after_or_equal:fecha_inicio',
            'archivo_contrato' => 'nullable|file|mimes:pdf|max:10240',
            'archivo_polizas' => 'nullable|file|mimes:pdf|max:10240',
        ]);

        $contrato->update($request->except(['archivo_contrato', 'archivo_polizas']));

        if ($request->hasFile('archivo_contrato')) {
            Storage::disk('public')->delete($contrato->archivo_contrato_path);
            $contrato->archivo_contrato_path = $request->file('archivo_contrato')->store('contratos', 'public');
        }

        if ($request->hasFile('archivo_polizas')) {
            Storage::disk('public')->delete($contrato->archivo_polizas_path);
            $contrato->archivo_polizas_path = $request->file('archivo_polizas')->store('polizas', 'public');
        }
        
        $contrato->save();

        return redirect()->route('contratos.index')->with('success', 'Contrato actualizado exitosamente.');
    }

    public function destroy(Contrato $contrato) { 
        // Lógica para eliminar
        Storage::disk('public')->delete($contrato->archivo_contrato_path);
        Storage::disk('public')->delete($contrato->archivo_polizas_path);
        $contrato->delete();
        return redirect()->route('contratos.index')->with('success', 'Contrato eliminado exitosamente.');
    }
}