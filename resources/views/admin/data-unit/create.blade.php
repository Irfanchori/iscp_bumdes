@extends('layouts.admin')

@section('content')
    <div class="mb-6 max-w-2xl mx-auto">
        <h2 class="text-2xl font-bold text-primary">Tambah Data Unit Usaha</h2>
        <p class="text-slate-500 text-sm mt-1">Masukkan data unit usaha baru yang akan terdaftar pada sistem.</p>
    </div>

    <div class="card p-8 max-w-2xl mx-auto">
        <form action="/admin/data-unit" method="POST" class="space-y-5">
            @csrf

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Nama Unit Usaha</label>
                <input type="text" name="nama_unit_usaha" value="{{ old('nama_unit_usaha') }}" placeholder="Masukkan nama unit usaha" required class="input">
                @error('nama_unit_usaha') <span class="text-coral text-xs mt-1 block">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Alamat Unit Usaha</label>
                <textarea name="alamat_unit_usaha" placeholder="Masukkan alamat lengkap" required rows="3" class="input">{{ old('alamat_unit_usaha') }}</textarea>
                @error('alamat_unit_usaha') <span class="text-coral text-xs mt-1 block">{{ $message }}</span> @enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Username</label>
                    <input type="text" name="username" value="{{ old('username') }}" placeholder="Untuk login sistem" required class="input">
                    @error('username') <span class="text-coral text-xs mt-1 block">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Password</label>
                    <input type="password" name="password" placeholder="Minimal 8 karakter" required minlength="8" class="input">
                    @error('password') <span class="text-coral text-xs mt-1 block">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" placeholder="email@contoh.com" required class="input">
                    @error('email') <span class="text-coral text-xs mt-1 block">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Nomor Telepon</label>
                    <input type="text" name="no_tlpn" value="{{ old('no_tlpn') }}" placeholder="08xx xxxx xxxx" required class="input">
                    @error('no_tlpn') <span class="text-coral text-xs mt-1 block">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="pt-4 border-t border-outline-variant flex justify-end space-x-3">
                <a href="/admin/data-unit" class="btn btn-outline">Batal</a>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div>
@endsection