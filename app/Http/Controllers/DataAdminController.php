<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class DataAdminController extends Controller
{
    public function index()
    {
        $admins = Admin::all();
        return view('admin.data-admin.index', compact('admins'));
    }

    public function create()
    {
        return view('admin.data-admin.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_admin' => 'required|string|max:100',
            'username' => 'required|string|max:50|unique:admin,username',
            'password' => 'required|string|min:6',
            'email' => 'required|email|max:100|unique:admin,email',
            'no_tlpn' => 'required|string|max:15',
        ]);

        Admin::create([
            'nama_admin' => $request->nama_admin,
            'username' => $request->username,
            'password' => Hash::make($request->password),
            'email' => $request->email,
            'no_tlpn' => $request->no_tlpn,
        ]);

        return redirect('/admin/data-admin')->with('success', 'Data Admin berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $admin = Admin::findOrFail($id);
        return view('admin.data-admin.edit', compact('admin'));
    }

    public function update(Request $request, $id)
    {
        $admin = Admin::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'nama_admin' => 'required|string|max:100',
            'username' => 'required|string|max:50|unique:admin,username,' . $id . ',id_admin',
            'email' => 'required|email|max:100|unique:admin,email,' . $id . ',id_admin',
            'no_tlpn' => 'required|string|max:15',
            'password' => 'nullable|string|min:8',
            'password_confirmation' => 'nullable|string|min:8',
        ], [
            'password.min' => 'Password baru minimal 8 karakter.',
            'password_confirmation.min' => 'Konfirmasi password minimal 8 karakter.',
        ]);

        // Error ketidakcocokan ditempel ke field password_confirmation (konsisten dgn Profil Unit)
        $validator->after(function ($validator) use ($request) {
            if ($request->filled('password') && $request->password !== $request->password_confirmation) {
                $validator->errors()->add('password_confirmation', 'Konfirmasi password tidak cocok dengan password baru.');
            }
        });

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }

        $data = [
            'nama_admin' => $request->nama_admin,
            'username' => $request->username,
            'email' => $request->email,
            'no_tlpn' => $request->no_tlpn,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $admin->update($data);

        return redirect('/admin/data-admin')->with('success', 'Data Admin berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $admin = Admin::findOrFail($id);
        $admin->delete();

        return redirect('/admin/data-admin')->with('success', 'Data Admin berhasil dihapus!');
    }
}