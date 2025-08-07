<?php

namespace App\Http\Controllers;

use App\Models\Datauser;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class DatauserController extends Controller
{
    /**
     * Menampilkan daftar semua user.
     */
    public function index()
    {
        $users = Datauser::with('role')->latest()->get();
        return view('pages.datauser.index', compact('users'));
    }

    /**
     * Menampilkan formulir untuk membuat user baru.
     */
    public function create()
    {
        $roles = Role::all();
        return view('pages.datauser.create', compact('roles'));
    }

    /**
     * Menyimpan user baru ke database.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nip' => ['required', 'string', 'max:255', 'unique:datausers'],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:datausers'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'unitKantor' => ['nullable', 'string', 'max:255'],
            'noHp' => ['nullable', 'string', 'max:20'],
            'jabatan' => ['nullable', 'string', 'max:255'],
            'role_id' => ['required', 'exists:roles,id'],
        ]);

        Datauser::create([
            'nip' => $request->nip,
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'office_unit' => $request->unitKantor,
            'phone_number' => $request->noHp,
            'position' => $request->jabatan,
            'is_active' => true,
            'role_id' => $request->role_id,
        ]);

        return redirect()->route('datauser.index')->with('success', 'User berhasil ditambahkan.');
    }

    /**
     * Menampilkan formulir untuk mengedit user.
     */
    public function edit(Datauser $user)
    {
        $roles = Role::all();
        return view('pages.datauser.edit', compact('user', 'roles'));
    }

    /**
     * Memperbarui user yang sudah ada.
     */
    public function update(Request $request, Datauser $user)
    {
        $request->validate([
            'nip' => ['required', 'string', 'max:255', Rule::unique('datausers')->ignore($user->id)],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('datausers')->ignore($user->id)],
            'unitKantor' => ['nullable', 'string', 'max:255'],
            'noHp' => ['nullable', 'string', 'max:20'],
            'jabatan' => ['nullable', 'string', 'max:255'],
            'role_id' => ['required', 'exists:roles,id'],
        ]);

        $user->update([
            'nip' => $request->nip,
            'name' => $request->name,
            'email' => $request->email,
            'office_unit' => $request->unitKantor,
            'phone_number' => $request->noHp,
            'position' => $request->jabatan,
            'role_id' => $request->role_id,
        ]);

        return redirect()->route('datauser.index')->with('success', 'User berhasil diperbarui.');
    }

    /**
     * Menghapus user.
     */
    public function destroy(Datauser $user)
    {
        $user->delete();
        return redirect()->route('datauser.index')->with('success', 'User berhasil dihapus.');
    }

    /**
     * Mereset password user menjadi password default.
     */
    public function resetPassword(Datauser $user)
    {
        $user->password = Hash::make('password'); // Ganti dengan password default yang diinginkan
        $user->save();

        return back()->with('success', 'Password berhasil direset.');
    }

    /**
     * Mengaktifkan atau menonaktifkan status user.
     */
    public function toggleStatus(Datauser $user)
    {
        $user->is_active = !$user->is_active;
        $user->save();

        $status = $user->is_active ? 'diaktifkan' : 'dinonaktifkan';
        return back()->with('success', "User berhasil $status.");
    }
}
