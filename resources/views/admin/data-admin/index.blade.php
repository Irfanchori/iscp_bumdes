@extends('layouts.admin')

@section('content')
    <!-- 1. Judul Halaman -->
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Data Admin</h2>
        <p class="text-gray-500 text-sm">Kelola data admin yang memiliki akses terhadap sistem.</p>
    </div>

    <!-- 2. LANGKAH 5: Pesan Sukses Ditambahkan Di Sini -->
    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white rounded-lg shadow-sm border border-gray-100 p-6">
        <!-- Header Tabel & Tombol Tambah -->
        <div class="flex justify-between items-center mb-4">
            <div class="w-72">
                <input type="text" placeholder="Cari admin..." class="w-full bg-gray-50 border border-gray-200 rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-green-500 text-sm">
            </div>
            
            <!-- 3. LANGKAH 4: Tombol <button> diganti menjadi <a> (Link) -->
            <a href="/admin/data-admin/create" class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-md text-sm font-medium transition duration-200">
                + Tambah Data
            </a>
        </div>

        <!-- Tabel -->
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-gray-200 text-sm text-gray-500 bg-gray-50">
                    <th class="py-3 px-4 font-medium">ID</th>
                    <th class="py-3 px-4 font-medium">NAMA ADMIN</th>
                    <th class="py-3 px-4 font-medium">USERNAME</th>
                    <th class="py-3 px-4 font-medium">EMAIL</th>
                    <th class="py-3 px-4 font-medium">NOMOR TELEPON</th>
                    <th class="py-3 px-4 font-medium text-center">AKSI</th>
                </tr>
            </thead>
            <tbody>
                @forelse($admins as $admin)
                <tr class="border-b border-gray-100 hover:bg-gray-50">
                    <td class="py-3 px-4 text-sm text-gray-600">{{ $loop->iteration }}</td>
                    <td class="py-3 px-4 text-sm font-medium text-gray-800 flex items-center gap-2">
                        <!-- Avatar Inisial -->
                        <div class="w-8 h-8 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center font-bold">
                            {{ substr($admin->nama_admin, 0, 1) }}
                        </div>
                        {{ $admin->nama_admin }}
                    </td>
                    <td class="py-3 px-4 text-sm text-gray-600">{{ $admin->username }}</td>
                    <td class="py-3 px-4 text-sm text-gray-600">{{ $admin->email }}</td>
                    <td class="py-3 px-4 text-sm text-gray-600">{{ $admin->no_tlpn }}</td>
                    <td class="py-3 px-4 text-sm text-center flex justify-center items-center space-x-3">
                        <!-- Tombol Edit -->
                        <a href="/admin/data-admin/{{ $admin->id_admin }}/edit" class="text-blue-500 hover:text-blue-700">
                            ✏️
                        </a>

                        <!-- Tombol Hapus (Harus pakai Form karena method DELETE) -->
                        <form action="/admin/data-admin/{{ $admin->id_admin }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus admin ini?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-500 hover:text-red-700">
                                🗑️
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-4 text-gray-500">Belum ada data admin.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
        
        <!-- Paginasi (Dummy) -->
        <div class="mt-4 text-sm text-gray-500">
            Menampilkan {{ $admins->count() }} data
        </div>
    </div>
@endsection