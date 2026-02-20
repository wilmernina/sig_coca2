<?php

namespace App\Http\Controllers;

use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class RoleController extends Controller
{
    public function index()
    {
        $roles = Role::orderBy('name')->get();

        return view('roles.index', compact('roles'));
    }

    public function create()
    {
        return view('roles.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'unique:roles,slug'],
        ]);

        $slug = $validated['slug'] ?? Str::slug($validated['name']);

        Role::create([
            'name' => $validated['name'],
            'slug' => $slug,
            'status' => true,
        ]);

        return redirect()
            ->route('roles.index')
            ->with('swal', 'Registrado');
    }

    public function edit(Role $role)
    {
        return view('roles.edit', compact('role'));
    }

    public function update(Request $request, Role $role)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'unique:roles,slug,' . $role->id],
        ]);

        $slug = $validated['slug'] ?? Str::slug($validated['name']);

        $role->update([
            'name' => $validated['name'],
            'slug' => $slug,
        ]);

        return redirect()
            ->route('roles.index')
            ->with('swal', 'Actualizado');
    }

    public function destroy(Role $role)
    {
        $role->status = false;
        $role->save();

        return redirect()->route('roles.index');
    }

    public function activate(Role $role)
    {
        $role->status = true;
        $role->save();

        return redirect()->route('roles.index');
    }
}
