<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Auth;
use Spatie\Permission\Models\Permission;

class UsuariosController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $users = User::with('roles')->get();
        $userRole = Auth::user()->getRoleNames()->first();

        $roles = [];
        $departments = [];

        // Si es Superusuario, puede crear cualquier rol y en cualquier departamento
        if ($userRole === 'Superusuario') {
            $roles = Role::all();
            $departments = config('departamentos.departments');
        }
        // Si es Director, puede crear solo Jefes de Departamento en ciertos departamentos
        elseif ($userRole === 'Director') {
            $roles = Role::where('name', ['Jefe de Departamento', 'Enlace'])->get();
            $departments = [
                'CM' => 'Departamento de Capacitación a Municipios',
                'SPS' => 'Departamento de Seguimiento a Programas Sociales',
                'AC' => 'Departamento de Atención Ciudadana',
            ]; // Solo ciertos departamentos
        }
        // Si es Jefe de Departamento, puede crear solo enlaces en su propio departamento
        elseif ($userRole === 'Jefe de Departamento') {
            $roles = Role::where('name', 'Enlace')->get();
            $departments = [Auth::user()->department_code => config('departamentos.departments')[Auth::user()->department_code]];
        }

        return view('sistema/usuarios', compact('users', 'roles', 'departments', 'userRole'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validar los datos del formulario
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users|max:255',
            'password' => 'required|confirmed|min:6',
            'role' => 'required',
            'department' => 'required',
        ]);

        // Verificar si ya existe un Director habilitado
        if ($request->role == 'Director') {
            $existingDirector = User::role('Director')->where('status', 'activo')->first();
            if ($existingDirector) {
                return redirect()
                    ->back()
                    ->withErrors(['error' => 'Ya existe un Director habilitado. Solo puede haber uno.']);
            }
        }

        // Verificar si ya existe un Jefe de Departamento habilitado en el mismo departamento
        if ($request->role == 'Jefe de Departamento') {
            $existingJefe = User::role('Jefe de Departamento')
                ->where('status', 'activo')
                ->where('department_code', $request->department)
                ->first();
            if ($existingJefe) {
                return redirect()
                    ->back()
                    ->withErrors(['error' => 'Ya existe un Jefe de Departamento habilitado en este departamento.']);
            }
        }

        // Crear el nuevo usuario
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'department_code' => $request->department,
            'status' => 'activo',
        ]);

        // Asignar rol al usuario
        $user->assignRole($request->role);

        return redirect()->route('usuarios.index')->with('success', 'Usuario creado exitosamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $user = User::findOrFail($id);
        $roles = Role::all();
        return view('users.edit', compact('user', 'roles'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
            'role' => 'required',
            'department' => 'required',
            'password' => 'nullable|min:6|confirmed',
        ]);

        $user = User::findOrFail($id);

        // Verificar si ya existe un Director habilitado y que no sea el usuario actual
        if ($request->role == 'Director') {
            $existingDirector = User::role('Director')
                ->where('status', 'activo')
                ->where('id', '!=', $user->id)
                ->first();
            if ($existingDirector) {
                return redirect()
                    ->back()
                    ->withErrors(['error' => 'Ya existe un Director habilitado. Solo puede haber uno.']);
            }
        }

        // Verificar si ya existe un Jefe de Departamento habilitado en el mismo departamento y que no sea el usuario actual
        if ($request->role == 'Jefe de Departamento') {
            $existingJefe = User::role('Jefe de Departamento')
                ->where('status', 'activo')
                ->where('department_code', $request->department)
                ->where('id', '!=', $user->id)
                ->first();
            if ($existingJefe) {
                return redirect()
                    ->back()
                    ->withErrors(['error' => 'Ya existe un Jefe de Departamento habilitado en este departamento.']);
            }
        }

        // Actualizar los datos del usuario
        $user->name = $request->name;
        $user->email = $request->email;
        $user->department_code = $request->department;

        if ($request->password) {
            $user->password = bcrypt($request->password);
        }

        $user->save();

        // Actualizar rol
        $user->syncRoles([$request->role]);
        return redirect()->route('usuarios.index')->with('success', 'Usuario actualizado exitosamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        User::findOrFail($id)->delete();
        return redirect()->route('usuarios.index')->with('success', 'Usuario eliminado exitosamente.');
    }

    public function toggleStatus($id)
    {
        $user = User::findOrFail($id);

        // Verificar si se intenta habilitar un Director cuando ya existe uno habilitado
        if ($user->hasRole('Director') && $user->status == 'inactivo') {
            $existingDirector = User::role('Director')->where('status', 'activo')->first();
            if ($existingDirector) {
                return redirect()
                    ->back()
                    ->withErrors(['error' => 'Ya existe un Director habilitado. Solo puede haber uno.']);
            }
        }

        // Verificar si se intenta habilitar un Jefe de Departamento cuando ya existe uno habilitado en ese departamento
        if ($user->hasRole('Jefe de Departamento') && $user->status == 'inactivo') {
            $existingJefe = User::role('Jefe de Departamento')
                ->where('status', 'activo')
                ->where('department_code', $user->department_code)
                ->first();
            if ($existingJefe) {
                return redirect()
                    ->back()
                    ->withErrors(['error' => 'Ya existe un Jefe de Departamento habilitado en este departamento.']);
            }
        }

        // Cambiar el estado del usuario (activar/desactivar)
        $user->status = $user->status == 'activo' ? 'inactivo' : 'activo';
        $user->save();

        return redirect()->route('usuarios.index')->with('success', 'Estatus de usuario actualizado.');
    }

    public function permisos()
    {
        $roles = Role::all(); // Obtener todos los roles
        $permissions = Permission::all(); // Obtener todos los permisos
        $assignedPermissions = [];
        return view('sistema/permisos', compact('roles', 'permissions', 'assignedPermissions'));
    }

    public function getRolePermissions(Request $request)
    {
        $role = Role::findByName($request->role); // Encuentra el rol seleccionado
        $assignedPermissions = $role->permissions->pluck('name'); // Obtener nombres de permisos asignados

        return response()->json($assignedPermissions);
    }

    // Asignar permisos a un rol
    public function assignPermissions(Request $request)
    {
        $request->validate([
            'role' => 'required|exists:roles,name', // Validar que el rol exista
            'permissions' => 'array', // Aceptar un array de permisos
        ]);

        // Obtener el rol seleccionado
        $role = Role::findByName($request->role);

        // Sincronizar los permisos seleccionados (elimina los actuales y asigna los nuevos)
        $role->syncPermissions($request->permissions);

        return redirect()->back()->with('success', 'Permisos asignados correctamente.');
    }

    public function agregarPermiso(Request $request)
    {
        // Validar el nombre del permiso
        $request->validate([
            'name' => 'required|string|unique:permissions,name|max:255',
        ]);

        // Crear el nuevo permiso
        Permission::create(['name' => $request->name]);

        return redirect()->back()->with('success', 'Permiso creado correctamente.');
    }
}
