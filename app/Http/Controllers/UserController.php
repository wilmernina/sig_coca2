<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        $users = User::with('role')->orderBy('name')->get();
        $roles = Role::orderBy('name')->get();

        return view('users.index', compact('users', 'roles'));
    }

    public function create()
    {
        $roles = Role::orderBy('name')->get();

        return view('users.create', compact('roles'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'role_id' => ['nullable', 'exists:roles,id'],
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role_id' => $validated['role_id'] ?? null,
            'status' => true,
        ]);

        return redirect()
            ->route('usuarios.index')
            ->with('status', 'Usuario creado correctamente.')
            ->with('swal', 'Registrado');
    }

    public function edit(User $usuario)
    {
        $roles = Role::orderBy('name')->get();

        return view('users.edit', [
            'user' => $usuario,
            'roles' => $roles,
        ]);
    }

    public function update(Request $request, User $usuario)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,' . $usuario->id],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
            'role_id' => ['nullable', 'exists:roles,id'],
        ]);

        $usuario->name = $validated['name'];
        $usuario->email = $validated['email'];
        $usuario->role_id = $validated['role_id'] ?? null;

        if (!empty($validated['password'])) {
            $usuario->password = Hash::make($validated['password']);
        }

        $usuario->save();

        return redirect()
            ->route('usuarios.index')
            ->with('swal', 'Actualizado');
    }

    public function destroy(User $usuario)
    {
        $usuario->status = false;
        $usuario->save();

        return redirect()->route('usuarios.index')->with('status', 'Usuario desactivado.');
    }

    public function activate(User $usuario)
    {
        $usuario->status = true;
        $usuario->save();

        return redirect()->route('usuarios.index')->with('status', 'Usuario activado.');
    }
}
