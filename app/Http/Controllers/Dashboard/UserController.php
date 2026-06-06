<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class UserController extends Controller
{
    public function index()
    {
        abort_if(auth()->user()->hasRole('guru'), 403, 'Akses ditolak.');
        $users = User::with('roles')->latest()->paginate(10);
        return view('dashboard.users.index', compact('users'));
    }

    public function create()
    {
        abort_if(auth()->user()->hasRole('guru'), 403, 'Akses ditolak.');
        $roles = Role::pluck('name', 'name')->all();
        return view('dashboard.users.create', compact('roles'));
    }

    public function store(Request $request)
    {
        abort_if(auth()->user()->hasRole('guru'), 403, 'Akses ditolak.');
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => ['required', 'confirmed', Password::defaults()],
            'roles' => 'required|array',
            'is_active' => 'boolean',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'is_active' => $request->is_active ?? true,
        ]);

        $user->assignRole($request->roles);

        return redirect()->route('dashboard.users.index')->with('success', 'User berhasil ditambahkan');
    }

    public function edit(User $user)
    {
        abort_if(auth()->user()->hasRole('guru'), 403, 'Akses ditolak.');
        $roles = Role::pluck('name', 'name')->all();
        $userRoles = $user->roles->pluck('name', 'name')->all();
        return view('dashboard.users.edit', compact('user', 'roles', 'userRoles'));
    }

    public function update(Request $request, User $user)
    {
        abort_if(auth()->user()->hasRole('guru'), 403, 'Akses ditolak.');
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,'.$user->id,
            'password' => ['nullable', 'confirmed', Password::defaults()],
            'roles' => 'required|array',
            'is_active' => 'boolean',
        ]);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'is_active' => $request->is_active ?? false,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);
        
        $user->syncRoles($request->roles);

        return redirect()->route('dashboard.users.index')->with('success', 'User berhasil diperbarui');
    }

    public function destroy(User $user)
    {
        abort_if(auth()->user()->hasRole('guru'), 403, 'Akses ditolak.');
        // Prevent deleting yourself
        if (auth()->id() === $user->id) {
            return redirect()->route('dashboard.users.index')->with('error', 'Tidak dapat menghapus akun Anda sendiri.');
        }

        $user->delete();
        return redirect()->route('dashboard.users.index')->with('success', 'User berhasil dihapus');
    }
}
