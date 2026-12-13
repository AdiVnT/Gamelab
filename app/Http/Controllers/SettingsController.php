<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class SettingsController extends Controller
{
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => ['required', 'string'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = Auth::user();

        // Periksa password lama
        if (!Hash::check($request->current_password, $user->password)) {
            return back()
                ->withErrors([
                    'current_password' => 'Password lama yang kamu masukkan salah.',
                ])
                ->withInput();
        }

        // Simpan password baru
        $user->password = $request->password;
$user->save();

$user->refresh();

        return back()->with('success', 'Password berhasil diperbarui!');
    }
}
