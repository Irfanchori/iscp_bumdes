@extends('layouts.admin')

@section('content')
    <!-- 1. Judul Halaman -->
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Data Admin</h2>
        <p class="text-gray-500 text-sm">Kelola data admin yang memiliki akses terhadap sistem.</p>
    </div>

    <!-- 2. Pesan Sukses -->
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
                    
                    <!-- Kolom Aksi (Hanya ada satu td yang benar) -->
                    <td class="py-3 px-4 text-sm text-center flex justify-center items-center space-x-3">
                        <!-- Tombol Edit -->
                        <a href="/admin/data-admin/{{ $admin->id_admin }}/edit" class="text-blue-500 hover:text-blue-700">
                            ✏️
                        </a>

                        <!-- Tombol Hapus (Memanggil Modal) -->
                        <button type="button" onclick="openDeleteModal('/admin/data-admin/{{ $admin->id_admin }}')" class="text-red-500 hover:text-red-700 cursor-pointer">
                            🗑️
                        </button>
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

    <!-- MODAL KONFIRMASI HAPUS (Versi Blur & Elegan) -->
    <div id="deleteModal" class="hidden fixed inset-0 bg-gray-900/30 backdrop-blur-md flex items-center justify-center z-50 transition-opacity duration-300">
        <!-- Kotak Modal (Sudut lebih membulat & bayangan lebih halus) -->
        <div class="bg-white rounded-2xl p-8 max-w-sm w-full mx-4 shadow-2xl transform transition-all">
            <div class="text-center">
                <!-- Ikon Peringatan -->
                <div class="mx-auto flex items-center justify-center h-16 w-16 rounded-full bg-red-50 mb-5">
                    <span class="text-3xl">⚠️</span>
                </div>
                
                <h3 class="text-xl font-bold text-gray-900 mb-2">Konfirmasi Hapus</h3>
                <p class="text-sm text-gray-500 mb-8 leading-relaxed">Apakah Anda yakin ingin menghapus data ini? Tindakan ini tidak dapat dibatalkan.</p>
            </div>
            
            <!-- Form Hapus Tersembunyi -->
            <form id="deleteForm" method="POST" class="flex justify-center space-x-3">
                @csrf
                @method('DELETE')
                <button type="button" onclick="closeDeleteModal()" class="px-4 py-2.5 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition w-full font-medium">
                    Batal
                </button>
                <button type="submit" class="px-4 py-2.5 bg-red-500 text-white rounded-lg hover:bg-red-600 transition w-full font-medium shadow-sm">
                    Ya, Hapus
                </button>
            </form>
        </div>
    </div>

    <!-- Script untuk Modal -->
    <script>
        function openDeleteModal(actionUrl) {
            // Mengatur URL action form secara dinamis
            document.getElementById('deleteForm').action = actionUrl;
            // Menampilkan modal
            document.getElementById('deleteModal').classList.remove('hidden');
        }

        function closeDeleteModal() {
            // Menyembunyikan modal
            document.getElementById('deleteModal').classList.add('hidden');
        }
    </script>
@endsection