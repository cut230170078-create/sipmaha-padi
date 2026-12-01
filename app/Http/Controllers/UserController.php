<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Kecamatan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::with('kecamatan');
        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('nama', 'like', '%' . $request->search . '%')
                  ->orWhere('email', 'like', '%' . $request->search . '%');
            });
        }
        $users = $query->orderBy('nama')->paginate(20)->withQueryString();
        $kecamatanList = Kecamatan::orderBy('nama')->get();
        return view('users.index', compact('users', 'kecamatanList'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama'         => 'required|string|max:100',
            'email'        => 'required|email|unique:users,email',
            'password'     => ['required', Password::min(8)],
            'no_hp'        => 'nullable|string|max:20',
            'role'         => 'required|in:petani,petugas,admin,pimpinan',
            'kecamatan_id' => 'nullable|exists:kecamatan,id',
        ]);

        User::create([
            ...$validated,
            'password' => Hash::make($validated['password']),
        ]);

        return back()->with('success', 'Pengguna berhasil ditambahkan.');
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'nama'         => 'required|string|max:100',
            'email'        => 'required|email|unique:users,email,' . $user->id,
            'no_hp'        => 'nullable|string|max:20',
            'role'         => 'required|in:petani,petugas,admin,pimpinan',
            'kecamatan_id' => 'nullable|exists:kecamatan,id',
        ]);

        if ($request->filled('password')) {
            $request->validate(['password' => [Password::min(8)]]);
            $validated['password'] = Hash::make($request->password);
        }

        $user->update($validated);
        return back()->with('success', 'Data pengguna berhasil diperbarui.');
    }

    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Anda tidak dapat menghapus akun sendiri.');
        }
        $user->delete();
        return back()->with('success', 'Pengguna berhasil dihapus.');
    }
}
