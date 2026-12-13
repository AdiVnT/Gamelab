<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AdminUserController extends Controller
{
    public function index()
    {
        $users = User::latest()->get();

        $statistics = [
            'total' => User::count(),
            'admin' => User::where('role', 'admin')->count(),
            'newstator' => User::where('role', 'newstator')->count(),
            'user' => User::where('role', 'user')->count(),
        ];

        return view('admin.users', compact('users', 'statistics'));
    }

    public function updateRole(Request $request, $id)
    {
        $request->validate([
            'role' => ['required', Rule::in(['admin', 'newstator', 'user'])],
        ]);

        $user = User::findOrFail($id);

        // Mencegah admin menurunkan role dirinya sendiri.
        if ($user->id_users === auth()->user()->id_users
            && $request->role !== 'admin') {
            return back()->with('error', 'Kamu tidak bisa mengubah role admin milik sendiri.');
        }

        // Mencegah jumlah admin menjadi nol.
        if (
            $user->role === 'admin'
            && $request->role !== 'admin'
            && User::where('role', 'admin')->count() <= 1
        ) {
            return back()->with('error', 'Tidak bisa mengubah role admin terakhir.');
        }

        $user->role = $request->role;
        $user->save();

        return back()->with('success', 'Role pengguna berhasil diperbarui.');
    }
}
