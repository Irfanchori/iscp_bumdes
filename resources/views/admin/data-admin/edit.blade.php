@extends('layouts.admin')

@section('content')
    <div class="mb-6 max-w-2xl mx-auto">
        <h2 class="text-2xl font-bold text-primary">Edit Data Admin</h2>
        <p class="text-slate-500 text-sm mt-1">Perbarui data admin yang memiliki akses terhadap sistem operasional.</p>
    </div>

    <div class="card p-8 max-w-2xl mx-auto">
        <form action="/admin/data-admin/{{ $admin->id_admin }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Nama Admin</label>
                <input type="text" name="nama_admin" value="{{ old('nama_admin', $admin->nama_admin) }}" required class="input">
                @error('nama_admin') <span class="text-coral text-xs mt-1 block">{{ $message }}</span> @enderror
            </div>

            <!-- Baris 1: Username (Kiri) & Password (Kanan) -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Username</label>
                    <input type="text" name="username" value="{{ old('username', $admin->username) }}" required class="input">
                    @error('username') <span class="text-coral text-xs mt-1 block">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Password</label>
                    <input type="password" name="password" placeholder="••••••••" class="input">
                    <p class="text-xs text-slate-500 mt-1">Kosongkan jika tidak ingin mengubah password.</p>
                    @error('password') <span class="text-coral text-xs mt-1 block">{{ $message }}</span> @enderror
                </div>
            </div>

            <!-- Baris 2: Konfirmasi Password Baru (Sejajar Kolom Kanan) -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="hidden md:block"></div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Konfirmasi Password Baru</label>
                    <input type="password" name="password_confirmation" placeholder="Ulangi password baru" class="input">
                    <p class="text-xs text-slate-500 mt-1">Isi hanya jika Anda mengubah password di atas.</p>
                    @error('password_confirmation') <span class="text-coral text-xs mt-1 block">{{ $message }}</span> @enderror
                </div>
            </div>

            <!-- Baris 3: Email (Kiri) & Nomor Telepon (Kanan) -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Email</label>
                    <input type="email" name="email" value="{{ old('email', $admin->email) }}" required class="input">
                    @error('email') <span class="text-coral text-xs mt-1 block">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Nomor Telepon</label>
                    <input type="text" name="no_tlpn" value="{{ old('no_tlpn', $admin->no_tlpn) }}" required class="input num-tabular">
                    @error('no_tlpn') <span class="text-coral text-xs mt-1 block">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="pt-4 border-t border-outline-variant flex justify-end space-x-3">
                <a href="/admin/data-admin" class="btn btn-outline">Batal</a>
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            </div>
        </form>
    </div>
@endsection