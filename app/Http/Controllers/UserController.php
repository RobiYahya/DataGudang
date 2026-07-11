<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search', '');
        $users = User::whereIn('role', ['admin', 'manager'])
            ->when($search, fn($q) => $q->where(fn($q2) => $q2
                ->where('nama', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%")
                ->orWhere('id_pegawai', 'like', "%{$search}%")))
            ->orderBy('created_at', 'desc')->paginate(10)->withQueryString();
        return view('users.index', compact('users', 'search'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama'     => 'required|string|max:50',
            'email'    => 'nullable|string|email|max:50|unique:users,email',
            'role'     => 'required|in:admin,manager',
            'password' => ['required', 'confirmed', Password::min(8)->letters()->numbers()],
        ], [
            'password.confirmed' => 'Password confirmation does not match.',
            'password.min'       => 'Password must be at least 8 characters with letters and numbers.',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // Step 1: create without id_pegawai (not yet assigned)
        $user = User::create([
            'nama'     => $request->nama,
            'email'    => $request->email ?: null,
            'role'     => $request->role,
            'password' => Hash::make($request->password),
        ]);

        // Step 2: auto-generate id_pegawai from newly assigned id_user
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
            'email' => 'nullable|string|email|max:50|unique:users,email,' . $user->id_user . ',id_user',
            'role'  => 'required|in:admin,manager',
        ];

        if ($request->filled('password')) {
            $rules['password']              = ['required', 'confirmed', Password::min(8)->letters()->numbers()];
            $rules['password_confirmation'] = 'required';
        }

        $validator = Validator::make($request->all(), $rules, [
            'password.confirmed' => 'Password confirmation does not match.',
            'password.min'       => 'Password must be at least 8 characters with letters and numbers.',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $validated = $validator->validated();

        $data = [
            'nama'  => $validated['nama'],
            'email' => $request->email ?: null,
            'role'  => $validated['role'],
        ];

        if (!empty($validated['password'])) {
            $data['password'] = Hash::make($validated['password']);
        }

        $user->fill($data);

        // If nothing changed (no new password either), silently redirect
        if (!$user->isDirty() && empty($validated['password'] ?? null)) {
            return redirect()->route('users.index');
        }

        $user->save();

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
