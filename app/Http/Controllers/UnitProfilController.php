<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UnitProfilController extends Controller
{
    // 1. Menampilkan halaman Profil Unit Usaha
    public function edit()
    {
        $unit = Auth::guard('unit')->user();
        return view('unit.profil.edit', compact('unit'));
    }

    // 2. Memproses update HANYA password (jika diisi) dan no_tlpn
    public function update(Request $request)
    {
        $unit = Auth::guard('unit')->user();

        $request->validate([
            'no_tlpn' => 'required|string|max:15',
            'password' => 'nullable|string|min:8|confirmed',
            'password_confirmation' => 'nullable|string|min:8',
        ], [
            'no_tlpn.required' => 'Nomor telepon wajib diisi.',
            'no_tlpn.max' => 'Nomor telepon maksimal 15 karakter.',
            'password.min' => 'Password baru minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok dengan password baru.',
        ]);

        $data = [
            'no_tlpn' => $request->no_tlpn,
        ];

        // Hanya update password jika diisi
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $unit->update($data);

        return redirect('/unit/profil')->with('success', 'Profil berhasil diperbarui!');
    }
}