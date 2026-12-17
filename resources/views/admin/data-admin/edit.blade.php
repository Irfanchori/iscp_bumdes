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

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Username</label>
                <input type="text" name="username" value="{{ old('username', $admin->username) }}" required class="input">
                @error('username') <span class="text-coral text-xs mt-1 block">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Password Baru (Kosongkan jika tidak diubah)</label>
                <input type="password" name="password" placeholder="********" class="input">
                @error('password') <span class="text-coral text-xs mt-1 block">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Email</label>
                <input type="email" name="email" value="{{ old('email', $admin->email) }}" required class="input">
                @error('email') <span class="text-coral text-xs mt-1 block">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Nomor Telepon</label>
                <input type="text" name="no_tlpn" value="{{ old('no_tlpn', $admin->no_tlpn) }}" required class="input">
                @error('no_tlpn') <span class="text-coral text-xs mt-1 block">{{ $message }}</span> @enderror
            </div>

            <div class="pt-4 border-t border-outline-variant flex justify-end space-x-3">
                <a href="/admin/data-admin" class="btn btn-outline">Batal</a>
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            </div>
        </form>
    </div>
@endsection