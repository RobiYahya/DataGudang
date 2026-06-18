<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search', '');
        $users = User::whereIn('role', ['admin', 'manager'])
            ->when($search, fn($q) => $q->where('nama', 'like', "%{$search}%")
                                        ->orWhere('email', 'like', "%{$search}%")
                                        ->orWhere('id_pegawai', 'like', "%{$search}%"))
            ->orderBy('created_at', 'desc')->paginate(10)->withQueryString();
        return view('users.index', compact('users', 'search'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama'     => 'required|string|max:50',
            'email'    => 'required|string|email|max:50|unique:users,email',
            'role'     => 'required|in:admin,manager',
            // BUG-015 Fix: Password rule lebih kuat — min 8 char, harus ada huruf dan angka
            'password' => ['required', 'confirmed', Password::min(8)->letters()->numbers()],
        ]);

        // Step 1: create tanpa id_pegawai (belum ada id_user)
        $user = User::create([
            'nama'     => $request->nama,
            'email'    => $request->email,
            'role'     => $request->role,
            'password' => Hash::make($request->password),
        ]);

        // Step 2: auto-generate id_pegawai dari id_user yang baru di-assign
        $user->id_pegawai = 'EMP' . str_pad($user->id_user, 4, '0', STR_PAD_LEFT);
        $user->save();

        return redirect()->route('users.index')->with('success', 'User added successfully.');
    }

    public function update(Request $request, User $user)
    {
        if ($user->role === 'super_admin') {
            abort(403, 'Cannot edit Super Admin account');
        }

        $rules = [
            'nama'  => 'required|string|max:50',
            'email' => 'required|string|email|max:50|unique:users,email,' . $user->id_user . ',id_user',
            'role'  => 'required|in:admin,manager',
        ];

        // Validate password together with other fields so update only runs if everything is valid
        if ($request->filled('password')) {
            // BUG-015 Fix: Password rule lebih kuat
            $rules['password']              = ['required', 'confirmed', Password::min(8)->letters()->numbers()];
            $rules['password_confirmation'] = 'required';
        }

        $validated = $request->validate($rules);

        // id_pegawai tidak diubah setelah dibuat (immutable)
        $data = [
            'nama'  => $validated['nama'],
            'email' => $validated['email'],
            'role'  => $validated['role'],
        ];

        if (!empty($validated['password'])) {
            $data['password'] = Hash::make($validated['password']);
        }

        $user->update($data);

        return redirect()->route('users.index')->with('success', 'User updated successfully.');
    }

    public function destroy(User $user)
    {
        if ($user->role === 'super_admin') {
            abort(403, 'Cannot delete Super Admin account');
        }
        if ($user->id_user === auth()->user()->id_user) {
            abort(403, 'Cannot delete your own account');
        }
        $user->delete();
        return redirect()->route('users.index')->with('success', 'User deleted successfully.');
    }
}
