<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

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

        $validator = Validator::make($request->all(), [
            'no_tlpn' => 'required|string|max:15',
            'password' => 'nullable|string|min:8',
            'password_confirmation' => 'nullable|string|min:8',
        ], [
            'no_tlpn.required' => 'Nomor telepon wajib diisi.',
            'no_tlpn.max' => 'Nomor telepon maksimal 15 karakter.',
            'password.min' => 'Password baru minimal 8 karakter.',
        ]);

        // Cek kecocokan password baru & konfirmasi -> error ditempel ke field password_confirmation
        $validator->after(function ($validator) use ($request) {
            if ($request->filled('password') && $request->password !== $request->password_confirmation) {
                $validator->errors()->add('password_confirmation', 'Konfirmasi password tidak cocok dengan password baru.');
            }
        });

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }

        $data = [
            'no_tlpn' => $request->no_tlpn,
        ];

        // Hanya update password jika diisi
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        // Update hanya pada akun unit yang sedang login
        // Field nama_unit_usaha, alamat_unit_usaha, username, email sengaja tidak diikutkan
        $unit->update($data);

        return redirect('/unit/profil')->with('success', 'Profil berhasil diperbarui!');
    }
}