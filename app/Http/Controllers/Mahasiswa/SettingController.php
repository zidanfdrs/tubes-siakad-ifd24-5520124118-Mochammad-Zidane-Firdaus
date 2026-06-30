<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Mahasiswa;

class SettingController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        return view('mahasiswa.settings', compact('user'));
    }

    public function update(Request $request)
    {
        $user = auth()->user();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        // Update User
        $user->name = $request->name;
        $user->email = $request->email;
        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }
        $user->save();

        // Also update Mahasiswa record if necessary
        $mahasiswa = Mahasiswa::where('npm', $user->npm)->first();
        if ($mahasiswa) {
            $mahasiswa->nama = $request->name;
            $mahasiswa->save();
        }

        return redirect()->route('mahasiswa.settings')->with('success', 'Profil berhasil diperbarui!');
    }
}
