<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use Illuminate\Http\Request;

class DataAdminController extends Controller
{
    public function index()
    {
        // Mengambil semua data admin dari database
        $admins = Admin::all(); 
        
        // Mengirim data ke view
        return view('admin.data-admin.index', compact('admins'));
    }

        // 1. Menampilkan form tambah
    public function create()
    {
        return view('admin.data-admin.create');
    }

    // 2. Menyimpan data ke database
    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'nama_admin' => 'required|string|max:100',
            'username' => 'required|string|max:50|unique:admin,username',
            'password' => 'required|string|min:6',
            'email' => 'required|email|max:100|unique:admin,email',
            'no_tlpn' => 'required|string|max:15',
        ]);

        // Simpan ke database
        Admin::create([
            'nama_admin' => $request->nama_admin,
            'username' => $request->username,
            'password' => \Illuminate\Support\Facades\Hash::make($request->password),
            'email' => $request->email,
            'no_tlpn' => $request->no_tlpn,
        ]);

        // Kembali ke halaman tabel dengan pesan sukses
        return redirect('/admin/data-admin')->with('success', 'Data Admin berhasil ditambahkan!');
    }

    #EDIT DATA ADMIN
        // 1. Menampilkan form edit
    public function edit($id)
    {
        $admin = Admin::findOrFail($id);
        return view('admin.data-admin.edit', compact('admin'));
    }

    // 2. Memproses update data
    public function update(Request $request, $id)
    {
        $admin = Admin::findOrFail($id);

        $request->validate([
            'nama_admin' => 'required|string|max:100',
            // Unique rule mengabaikan ID admin yang sedang diedit
            'username' => 'required|string|max:50|unique:admin,username,' . $id . ',id_admin',
            'email' => 'required|email|max:100|unique:admin,email,' . $id . ',id_admin',
            'no_tlpn' => 'required|string|max:15',
        ]);

        // Siapkan data yang mau diupdate
        $data = [
            'nama_admin' => $request->nama_admin,
            'username' => $request->username,
            'email' => $request->email,
            'no_tlpn' => $request->no_tlpn,
        ];

        // Jika password diisi, berarti admin ingin ganti password
        if ($request->filled('password')) {
            $data['password'] = \Illuminate\Support\Facades\Hash::make($request->password);
        }

        $admin->update($data);

        return redirect('/admin/data-admin')->with('success', 'Data Admin berhasil diperbarui!');
    }

    // 3. Memproses hapus data
    public function destroy($id)
    {
        $admin = Admin::findOrFail($id);
        $admin->delete();

        return redirect('/admin/data-admin')->with('success', 'Data Admin berhasil dihapus!');
    }
}