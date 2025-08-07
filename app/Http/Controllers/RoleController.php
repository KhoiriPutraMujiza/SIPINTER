<?php

namespace App\Http\Controllers;

use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class RoleController extends Controller
{
    /**
     * Menampilkan daftar semua role.
     */
    public function index()
    {
        $roles = Role::latest()->get();
        return view('pages.role.index', compact('roles'));
    }

    /**
     * Menampilkan formulir untuk membuat role baru.
     */
    public function create()
    {
        return view('pages.role.create');
    }

    /**
     * Menyimpan role baru ke database.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:roles'],
            'description' => ['nullable', 'string'],
        ]);

        Role::create($request->all());

        return redirect()->route('role.index')->with('success', 'Role berhasil ditambahkan.');
    }

    /**
     * Menampilkan formulir untuk mengedit role.
     */
    public function edit(Role $role)
    {
        return view('pages.role.edit', compact('role'));
    }

    /**
     * Memperbarui role yang sudah ada.
     */
    public function update(Request $request, Role $role)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique('roles')->ignore($role->id)],
            'description' => ['nullable', 'string'],
        ]);

        $role->update($request->all());

        return redirect()->route('role.index')->with('success', 'Role berhasil diperbarui.');
    }

    /**
     * Menghapus role.
     */
    public function destroy(Role $role)
    {
        if ($role->datausers()->count() > 0) {
            return back()->with('error', 'Tidak bisa menghapus role yang masih digunakan oleh user.');
        }

        $role->delete();

        return redirect()->route('role.index')->with('success', 'Role berhasil dihapus.');
    }
}
