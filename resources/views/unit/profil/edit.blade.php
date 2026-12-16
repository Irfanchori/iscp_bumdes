@extends('layouts.unit')

@section('content')
    <div class="mb-6 max-w-2xl mx-auto">
        <h2 class="text-2xl font-bold text-gray-800">Profil Unit Usaha</h2>
        <p class="text-gray-500 text-sm">Lihat informasi profil dan perbarui password atau nomor telepon unit usaha Anda.</p>
    </div>

    @if(session('success'))
        <div class="max-w-2xl mx-auto bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-4 text-sm">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white rounded-lg shadow-sm border border-gray-100 p-8 max-w-2xl mx-auto">
        <form action="/unit/profil" method="POST" class="space-y-5">
            @csrf
            @method('PUT')

            <!-- Field Terkunci (Read-Only Abu-abu) -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Nama Unit Usaha</label>
                <input type="text" value="{{ $unit->nama_unit_usaha }}" readonly disabled
                    class="w-full px-4 py-2 border border-gray-200 rounded-md bg-gray-100 text-gray-500 cursor-not-allowed text-sm">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Alamat Unit Usaha</label>
                <textarea rows="3" readonly disabled
                    class="w-full px-4 py-2 border border-gray-200 rounded-md bg-gray-100 text-gray-500 cursor-not-allowed text-sm">{{ $unit->alamat_unit_usaha }}</textarea>
            </div>

            <!-- Baris 1: Username (Kiri) & Password (Kanan) -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Username</label>
                    <input type="text" value="{{ $unit->username }}" readonly disabled
                        class="w-full px-4 py-2 border border-gray-200 rounded-md bg-gray-100 text-gray-500 cursor-not-allowed text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                    <input type="password" name="password" placeholder="••••••••"
                        class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:border-green-600 focus:ring-1 focus:ring-green-600 text-sm">
                    <p class="text-xs text-gray-500 mt-1">Kosongkan jika tidak ingin mengubah password.</p>
                    @error('password') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                </div>
            </div>

            <!-- Baris 2: Konfirmasi Password Baru (Sejajar Kolom Kanan / di bawah Password) -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="hidden md:block"></div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Konfirmasi Password Baru</label>
                    <input type="password" name="password_confirmation" placeholder="Ulangi password baru"
                        class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:border-green-600 focus:ring-1 focus:ring-green-600 text-sm">
                    <p class="text-xs text-gray-500 mt-1">Isi hanya jika Anda mengubah password di atas.</p>
                    @error('password_confirmation') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                </div>
            </div>

            <!-- Baris 3: Email (Kiri) & Nomor Telepon (Kanan) -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                    <input type="email" value="{{ $unit->email }}" readonly disabled
                        class="w-full px-4 py-2 border border-gray-200 rounded-md bg-gray-100 text-gray-500 cursor-not-allowed text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nomor Telepon</label>
                    <input type="text" name="no_tlpn" value="{{ old('no_tlpn', $unit->no_tlpn) }}" required
                        class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:border-green-600 focus:ring-1 focus:ring-green-600 text-sm">
                    @error('no_tlpn') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="pt-4 border-t border-gray-100 flex justify-end space-x-3">
                <a href="/unit/dashboard" class="px-4 py-2 border border-red-400 text-red-600 rounded-md hover:bg-red-50 transition text-sm font-medium cursor-pointer">
                    Batal
                </a>
                <button type="submit" class="px-4 py-2 bg-green-700 text-white rounded-md hover:bg-green-800 transition text-sm font-medium cursor-pointer">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
@endsection