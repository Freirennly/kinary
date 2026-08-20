<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index()
    {
        $perPage = request()->input('per_page', 15);
        if ($perPage === 'all') {
            $totalCount = User::count();
            $perPage = $totalCount > 100 ? 100 : ($totalCount ?: 1);
        } elseif (!in_array($perPage, [15, 20, 50, 100])) {
            $perPage = 15;
        }
        $users = User::latest()->paginate($perPage)->withQueryString();
        return view('admin.users.index', compact('users'));
    }

    public function create()
    {
        return view('admin.users.create');
    }

    public function store(Request $request)
    {
        if ($request->has('email')) {
            $request->merge([
                'email' => strtolower(trim($request->email))
            ]);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                'unique:users',
                function ($attribute, $value, $fail) {
                    $parts = explode('@', $value);
                    $domain = end($parts);
                    if ($domain !== 'kinarya.id') {
                        $fail('Email akun harus menggunakan domain @kinarya.id.');
                    }
                },
            ],
            'password' => 'required|string|min:8|confirmed',
            'role' => ['required', Rule::in(['admin', 'umkm'])],
        ]);

        $validated['password'] = Hash::make($validated['password']);

        User::create($validated);

        return redirect()->route('admin.users.index')->with('success', 'Pengguna berhasil ditambahkan.');
    }

    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        if ($request->has('email')) {
            $request->merge([
                'email' => strtolower(trim($request->email))
            ]);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => [
                'required', 
                'string', 
                'email', 
                'max:255', 
                Rule::unique('users')->ignore($user->id),
                function ($attribute, $value, $fail) {
                    $parts = explode('@', $value);
                    $domain = end($parts);
                    if ($domain !== 'kinarya.id') {
                        $fail('Email akun harus menggunakan domain @kinarya.id.');
                    }
                },
            ],
            'password' => 'nullable|string|min:8|confirmed',
            'role' => ['required', Rule::in(['admin', 'umkm'])],
        ]);

        if ($request->filled('password')) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        // Prevent downgrading the last admin
        if ($user->role === 'admin' && $validated['role'] === 'umkm') {
            $adminCount = User::where('role', 'admin')->count();
            if ($adminCount <= 1) {
                return back()->withErrors(['role' => 'Tidak dapat mengubah role karena ini adalah admin terakhir.']);
            }
        }

        $user->update($validated);

        return redirect()->route('admin.users.index')->with('success', 'Pengguna berhasil diperbarui.');
    }

    public function destroy(User $user)
    {
        if ($user->role === 'admin') {
            $adminCount = User::where('role', 'admin')->count();
            if ($adminCount <= 1) {
                return back()->with('error', 'Tidak dapat menghapus pengguna karena ini adalah admin terakhir.');
            }
        }

        $user->delete();

        return redirect()->route('admin.users.index')->with('success', 'Pengguna berhasil dihapus.');
    }
}
