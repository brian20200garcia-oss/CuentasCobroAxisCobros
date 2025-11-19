<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Role; // Asegúrate de que importe el modelo Role
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule; // Importante para la validación

class RoleController extends Controller
{
    // ===============================================
    // MÉTODOS DE GESTIÓN DE USUARIOS (Actualizados)
    // ===============================================

    /**
     * Muestra la lista de usuarios.
     */
    public function userIndex()
    {
        // Obtiene todos los usuarios EXCEPTO el alcalde actual (para que no se edite a sí mismo)
        $users = User::where('id', '!=', Auth::id())->with('role')->get();
        return view('users.index', compact('users'));
    }

    /**
     * Muestra el formulario para crear un nuevo usuario.
     * ¡ESTE ES EL MÉTODO CORREGIDO!
     */
    public function showRegistrationForm()
    {
        // 1. Obtiene TODOS los roles de la base de datos
        // (incluyendo 'contabilidad', 'supervisor', etc.)
        $roles = Role::all(); 
        
        // 2. Envía la variable $roles a la vista
        return view('users.create', compact('roles'));
    }

    /**
     * Registra un nuevo usuario (Contratista, Supervisor, etc.)
     */
    public function registerUser(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'role_id' => 'required|exists:roles,id', // Valida que el rol exista
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role_id' => $request->role_id, // Asigna el rol desde el dropdown
        ]);

        return redirect()->route('users.index')->with('success', '¡Usuario creado exitosamente!');
    }

    /**
     * Muestra el formulario para editar un usuario.
     */
    public function editUser(User $user)
    {
        if ($user->id == Auth::id()) {
            return redirect()->route('users.index')->with('error', 'No puedes editar tu propio perfil desde aquí.');
        }
        $roles = Role::all();
        return view('users.edit', compact('user', 'roles'));
    }

    /**
     * Actualiza un usuario en la base de datos.
     */
    public function updateUser(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'role_id' => 'required|exists:roles,id',
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        $user->name = $request->name;
        $user->email = $request->email;
        $user->role_id = $request->role_id;

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }
        $user->save();

        return redirect()->route('users.index')->with('success', '¡Usuario actualizado exitosamente!');
    }

    /**
     * Elimina un usuario.
     */
    public function destroyUser(User $user)
    {
        if ($user->id == Auth::id()) {
            return redirect()->route('users.index')->with('error', 'No puedes eliminar tu propia cuenta de administrador.');
        }
        $userName = $user->name;
        $user->delete();
        return redirect()->route('users.index')->with('success', '¡Usuario "' . $userName . '" eliminado exitosamente!');
    }


    // ===============================================
    // MÉTODOS DE GESTIÓN DE ROLES (CRUD)
    // (Estos los arreglamos antes)
    // ===============================================
    
    public function index() 
    { 
        $roles = Role::all(); 
        return view('roles.index', compact('roles')); 
    }
    
    public function create() 
    { 
        return view('roles.create'); 
    }
    
    public function store(Request $request) 
    { 
        $request->validate([
            'name' => 'required|string|max:255|unique:roles|alpha_dash',
            'description' => 'nullable|string',
        ]);
        Role::create($request->only('name', 'description'));
        return redirect()->route('roles.index')->with('success', '¡Rol creado exitosamente!');
    }
    
    public function show(Role $role) 
    { 
        return view('roles.show', compact('role')); 
    }
    
    public function edit(Role $role) 
    { 
        return view('roles.edit', compact('role')); 
    }
    
    public function update(Request $request, Role $role) 
    { 
        $request->validate([
            'name' => 'required|string|max:255|alpha_dash|unique:roles,name,' . $role->id,
            'description' => 'nullable|string',
        ]);
        $role->update($request->only('name', 'description'));
        return redirect()->route('roles.index')->with('success', '¡Rol actualizado exitosamente!');
    }
    
    public function destroy(Role $role) 
    { 
        // TODO: Añadir lógica para no borrar roles con usuarios
        $role->delete();
        return redirect()->route('roles.index')->with('success', 'Rol eliminado.');
    }
}