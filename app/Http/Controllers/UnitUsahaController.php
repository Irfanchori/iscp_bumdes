<?php

namespace App\Http\Controllers;

use App\Models\UnitUsaha;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UnitUsahaController extends Controller
{
    public function index()
    {
        $units = UnitUsaha::all();
        return view('admin.data-unit.index', compact('units'));
    }

    public function create()
    {
        return view('admin.data-unit.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_unit_usaha' => 'required|string|max:100',
            'alamat_unit_usaha' => 'required|string',
            'username' => 'required|string|max:50|unique:unit_usaha,username',
            'password' => 'required|string|min:8', // Diperbarui sesuai Analisis Gap: minimal 8 karakter
            'email' => 'required|email|max:100|unique:unit_usaha,email',
            'no_tlpn' => 'required|string|max:15',
        ]);

        UnitUsaha::create([
            'nama_unit_usaha' => $request->nama_unit_usaha,
            'alamat_unit_usaha' => $request->alamat_unit_usaha,
            'username' => $request->username,
            'password' => Hash::make($request->password),
            'email' => $request->email,
            'no_tlpn' => $request->no_tlpn,
        ]);

        return redirect('/admin/data-unit')->with('success', 'Data Unit Usaha berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $unit = UnitUsaha::findOrFail($id);
        return view('admin.data-unit.edit', compact('unit'));
    }

    public function update(Request $request, $id)
    {
        $unit = UnitUsaha::findOrFail($id);

        $request->validate([
            'nama_unit_usaha' => 'required|string|max:100',
            'alamat_unit_usaha' => 'required|string',
            'username' => 'required|string|max:50|unique:unit_usaha,username,' . $id . ',id_unit_usaha',
            'password' => 'nullable|string|min:8', // Validasi jika password baru diisi saat edit
            'email' => 'required|email|max:100|unique:unit_usaha,email,' . $id . ',id_unit_usaha',
            'no_tlpn' => 'required|string|max:15',
        ]);

        $data = [
            'nama_unit_usaha' => $request->nama_unit_usaha,
            'alamat_unit_usaha' => $request->alamat_unit_usaha,
            'username' => $request->username,
            'email' => $request->email,
            'no_tlpn' => $request->no_tlpn,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $unit->update($data);

        return redirect('/admin/data-unit')->with('success', 'Data Unit Usaha berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $unit = UnitUsaha::findOrFail($id);
        $unit->delete();

        return redirect('/admin/data-unit')->with('success', 'Data Unit Usaha berhasil dihapus!');
    }
}