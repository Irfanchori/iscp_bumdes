@extends('layouts.unit')

@section('content')
    <div class="mb-6 max-w-2xl mx-auto">
        <h2 class="text-2xl font-bold text-primary">Profil Unit Usaha</h2>
        <p class="text-slate-500 text-sm mt-1">Lihat informasi profil dan perbarui password atau nomor telepon unit usaha Anda.</p>
    </div>

    @if(session('success'))
        <div class="max-w-2xl mx-auto bg-emerald-container border border-emerald/30 text-emerald-text px-4 py-3 rounded-lg mb-4 text-sm">
            {{ session('success') }}
        </div>
    @endif

    <div class="card p-8 max-w-2xl mx-auto">
        <form action="/unit/profil" method="POST" class="space-y-5">
            @csrf
            @method('PUT')

            <!-- Field Terkunci (Read-Only Abu-abu) -->
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Nama Unit Usaha</label>
                <input type="text" value="{{ $unit->nama_unit_usaha }}" readonly disabled
                    class="w-full px-4 py-2.5 border border-outline-variant rounded-lg bg-surface-container text-slate-500 cursor-not-allowed text-sm">
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Alamat Unit Usaha</label>
                <textarea rows="3" readonly disabled
                    class="w-full px-4 py-2.5 border border-outline-variant rounded-lg bg-surface-container text-slate-500 cursor-not-allowed text-sm">{{ $unit->alamat_unit_usaha }}</textarea>
            </div>

            <!-- Baris 1: Username & Password -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Username</label>
                    <input type="text" value="{{ $unit->username }}" readonly disabled
                        class="w-full px-4 py-2.5 border border-outline-variant rounded-lg bg-surface-container text-slate-500 cursor-not-allowed text-sm">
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

            <!-- Baris 3: Email & Nomor Telepon -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Email</label>
                    <input type="email" value="{{ $unit->email }}" readonly disabled
                        class="w-full px-4 py-2.5 border border-outline-variant rounded-lg bg-surface-container text-slate-500 cursor-not-allowed text-sm">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Nomor Telepon</label>
                    <input type="text" name="no_tlpn" value="{{ old('no_tlpn', $unit->no_tlpn) }}" required class="input num-tabular">
                    @error('no_tlpn') <span class="text-coral text-xs mt-1 block">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="pt-4 border-t border-outline-variant flex justify-end space-x-3">
                <a href="/unit/dashboard" class="btn btn-outline">Batal</a>
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            </div>
        </form>
    </div>
@endsection