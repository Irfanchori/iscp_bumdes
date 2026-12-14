@extends('layouts.admin')

@section('content')
    <div class="mb-6 max-w-2xl mx-auto">
        <h2 class="text-2xl font-bold text-gray-800">Edit Data Unit Usaha</h2>
        <p class="text-gray-500 text-sm">Perbarui data unit usaha yang telah terdaftar pada sistem.</p>
    </div>

    <div class="bg-white rounded-lg shadow-sm border border-gray-100 p-8 max-w-2xl mx-auto">
        <form action="/admin/data-unit/{{ $unit->id_unit_usaha }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Nama Unit Usaha</label>
                <input type="text" name="nama_unit_usaha" value="{{ old('nama_unit_usaha', $unit->nama_unit_usaha) }}" required
                    class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:border-green-600 focus:ring-1 focus:ring-green-600 text-sm">
                @error('nama_unit_usaha') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Alamat Unit Usaha</label>
                <textarea name="alamat_unit_usaha" required rows="3"
                    class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:border-green-600 focus:ring-1 focus:ring-green-600 text-sm">{{ old('alamat_unit_usaha', $unit->alamat_unit_usaha) }}</textarea>
                @error('alamat_unit_usaha') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Username</label>
                    <input type="text" name="username" value="{{ old('username', $unit->username) }}" required
                        class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:border-green-600 focus:ring-1 focus:ring-green-600 text-sm">
                    @error('username') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                    <input type="password" name="password" placeholder="••••••••"
                        class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:border-green-600 focus:ring-1 focus:ring-green-600 text-sm">
                    <p class="text-xs text-gray-500 mt-1">Kosongkan jika tidak ingin mengubah password.</p>
                    @error('password') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                    <input type="email" name="email" value="{{ old('email', $unit->email) }}" required
                        class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:border-green-600 focus:ring-1 focus:ring-green-600 text-sm">
                    @error('email') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nomor Telepon</label>
                    <input type="text" name="no_tlpn" value="{{ old('no_tlpn', $unit->no_tlpn) }}" required
                        class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:border-green-600 focus:ring-1 focus:ring-green-600 text-sm">
                    @error('no_tlpn') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="pt-4 border-t border-gray-100 flex justify-end space-x-3">
                <a href="/admin/data-unit" class="px-4 py-2 border border-red-400 text-red-600 rounded-md hover:bg-red-50 transition text-sm font-medium cursor-pointer">Batal</a>
                <button type="submit" class="px-4 py-2 bg-green-700 text-white rounded-md hover:bg-green-800 transition text-sm font-medium cursor-pointer">Simpan Perubahan</button>
            </div>
        </form>
    </div>
@endsection