<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CuentaCobroController;
use App\Http\Controllers\RoleController;
// --- NUEVOS CONTROLADORES ---
use App\Http\Controllers\ContratoController;
use App\Http\Controllers\DocumentoSoporteController;
use App\Http\Controllers\DashboardController; // Crearemos este

// Rutas de Autenticación (Login, Logout, etc.)
Auth::routes(); 

// RUTA RAIZ: Redirige al login o al dashboard.
Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }
    return redirect()->route('login');
});

// ===============================================
// GRUPO DE RUTAS PROTEGIDAS (Requieren Autenticación)
// ===============================================
Route::middleware(['auth'])->group(function () {
    
    // DASHBOARD (Ahora usa un controlador)
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // -----------------------------------------------
    // MÓDULO DE GESTIÓN DE CONTRATOS (Nuevo)
    // (Para Contabilidad y Alcalde)
    // --- ¡LA CORRECCIÓN ESTÁ AQUÍ! ---
    // -----------------------------------------------
    Route::middleware(['checkrole:alcalde,contabilidad'])->group(function () {
        Route::resource('contratos', ContratoController::class);
    });

    // -----------------------------------------------
    // MÓDULO DE DOCUMENTOS DE SOPORTE (Nuevo)
    // (Para el Contratista)
    // -----------------------------------------------
    Route::middleware(['checkrole:contratista'])->group(function () {
        Route::get('mis-documentos', [DocumentoSoporteController::class, 'index'])->name('documentos.index');
        Route::post('mis-documentos/upload', [DocumentoSoporteController::class, 'upload'])->name('documentos.upload');
        
        // --- ¡NUEVA RUTA AÑADIDA AQUÍ! ---
        Route::get('mis-contratos', [ContratoController::class, 'contractorIndex'])->name('contratos.micontrato');
    });

    // -----------------------------------------------
    // MÓDULO DE CUENTAS DE COBRO (Actualizado)
    // -----------------------------------------------
    Route::resource('cuentas', CuentaCobroController::class);

    // -----------------------------------------------
    // RUTAS DEL NUEVO FLUJO DE TRABAJO (6 PASOS)
    // -----------------------------------------------

    // Paso 1: Contabilidad (Revisión Documental)
    Route::middleware(['checkrole:contabilidad'])->group(function () {
        Route::post('cuentas/{cuenta}/aprobar-contabilidad', [CuentaCobroController::class, 'aprobarContabilidad'])->name('cuentas.aprobarContabilidad');
    });
    
    // Paso 2: Supervisor (Revisión Técnica)
    Route::middleware(['checkrole:supervisor'])->group(function () {
        Route::post('cuentas/{cuenta}/aprobar-supervisor', [CuentaCobroController::class, 'aprobarSupervisor'])->name('cuentas.aprobarSupervisor');
    });

    // Paso 3: Tesorería (Previo)
    Route::middleware(['checkrole:tesoreria'])->group(function () {
        Route::post('cuentas/{cuenta}/verificar-tesoreria', [CuentaCobroController::class, 'verificarTesoreria'])->name('cuentas.verificarTesoreria');
    });

    // Paso 4: Ordenador de Gasto (Autorización Final)
    Route::middleware(['checkrole:ordenador_gasto'])->group(function () {
        Route::post('cuentas/{cuenta}/autorizar-ordenador', [CuentaCobroController::class, 'autorizarOrdenador'])->name('cuentas.autorizarOrdenador');
    });

    // Paso 5: Tesorería (Pago Final y Carga de Comprobante)
    Route::middleware(['checkrole:tesoreria'])->group(function () {
        Route::post('cuentas/{cuenta}/pagar-tesoreria', [CuentaCobroController::class, 'pagarTesoreria'])->name('cuentas.pagarTesoreria');
    });
    
    // Ruta Genérica de Rechazo (Para todos los roles de aprobación)
    Route::post('cuentas/{cuenta}/rechazar', [CuentaCobroController::class, 'rechazar'])->name('cuentas.rechazar')
          ->middleware('checkrole:contabilidad,supervisor,tesoreria,ordenador_gasto');

    // -----------------------------------------------
    // RUTAS DE ADMINISTRACIÓN (SOLO ALCALDE)
    // -----------------------------------------------
    Route::middleware(['checkrole:alcalde'])->group(function () {
        Route::resource('roles', RoleController::class); 
        Route::get('users', [RoleController::class, 'userIndex'])->name('users.index');
        Route::get('users/create', [RoleController::class, 'showRegistrationForm'])->name('users.create');
        Route::post('users/register', [RoleController::class, 'registerUser'])->name('users.register');
        Route::get('users/{user}/edit', [RoleController::class, 'editUser'])->name('users.edit');
        Route::put('users/{user}', [RoleController::class, 'updateUser'])->name('users.update');
        Route::delete('users/{user}', [RoleController::class, 'destroyUser'])->name('users.destroy');
        Route::post('users/{user}/assign-role', [RoleController::class, 'assignRole'])->name('users.assignRole');
    });
});