@extends('layouts.admin')

@section('content')
    <div class="mb-6 max-w-2xl mx-auto">
        <h2 class="text-2xl font-bold text-primary">Edit Data Unit Usaha</h2>
        <p class="text-slate-500 text-sm mt-1">Perbarui data unit usaha yang telah terdaftar pada sistem.</p>
    </div>

    <div class="card p-8 max-w-2xl mx-auto">
        <form action="/admin/data-unit/{{ $unit->id_unit_usaha }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Nama Unit Usaha</label>
                <input type="text" name="nama_unit_usaha" value="{{ old('nama_unit_usaha', $unit->nama_unit_usaha) }}" required class="input">
                @error('nama_unit_usaha') <span class="text-coral text-xs mt-1 block">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Alamat Unit Usaha</label>
                <textarea name="alamat_unit_usaha" required rows="3" class="input">{{ old('alamat_unit_usaha', $unit->alamat_unit_usaha) }}</textarea>
                @error('alamat_unit_usaha') <span class="text-coral text-xs mt-1 block">{{ $message }}</span> @enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Username</label>
                    <input type="text" name="username" value="{{ old('username', $unit->username) }}" required class="input">
                    @error('username') <span class="text-coral text-xs mt-1 block">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Password</label>
                    <input type="password" name="password" placeholder="••••••••" class="input">
                    <p class="text-xs text-slate-500 mt-1">Kosongkan jika tidak ingin mengubah password.</p>
                    @error('password') <span class="text-coral text-xs mt-1 block">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Email</label>
                    <input type="email" name="email" value="{{ old('email', $unit->email) }}" required class="input">
                    @error('email') <span class="text-coral text-xs mt-1 block">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Nomor Telepon</label>
                    <input type="text" name="no_tlpn" value="{{ old('no_tlpn', $unit->no_tlpn) }}" required class="input">
                    @error('no_tlpn') <span class="text-coral text-xs mt-1 block">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="pt-4 border-t border-outline-variant flex justify-end space-x-3">
                <a href="/admin/data-unit" class="btn btn-outline">Batal</a>
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            </div>
        </form>
    </div>
@endsection