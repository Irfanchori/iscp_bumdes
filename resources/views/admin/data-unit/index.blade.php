@extends('layouts.admin')

@section('content')
    <div class="mb-6 flex justify-between items-center">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Data Unit Usaha</h2>
            <p class="text-gray-500 text-sm">Kelola data unit usaha yang terdaftar dalam sistem BUMDes Sambimulyo.</p>
        </div>
    </div>

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-4 text-sm">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white rounded-lg shadow-sm border border-gray-100 p-6">
        <div class="flex flex-col sm:flex-row justify-between items-center gap-4 mb-4">
            <!-- Pencarian Lokal -->
            <div class="w-full sm:w-80 relative">
                <input type="text" id="searchUnit" onkeyup="filterTable('searchUnit', 'tableUnit')" 
                       placeholder="Cari data unit usaha..." 
                       class="w-full bg-gray-50 border border-gray-200 rounded-md pl-9 pr-4 py-2 focus:outline-none focus:ring-2 focus:ring-green-600 focus:border-green-600 text-sm">
                <span class="absolute left-3 top-2.5 text-gray-400 text-sm">🔍</span>
            </div>

            <a href="/admin/data-unit/create" class="bg-green-700 hover:bg-green-800 text-white px-4 py-2 rounded-md text-sm font-medium transition duration-150 cursor-pointer w-full sm:w-auto text-center">
                + Tambah Data
            </a>
        </div>

        <div class="overflow-x-auto">
            <table id="tableUnit" class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-gray-200 text-xs text-gray-500 bg-gray-50 uppercase">
                        <th class="py-3 px-4 font-semibold w-12">ID</th>
                        <th class="py-3 px-4 font-semibold">Nama Unit Usaha</th>
                        <th class="py-3 px-4 font-semibold">Alamat</th>
                        <th class="py-3 px-4 font-semibold">Email</th>
                        <th class="py-3 px-4 font-semibold">Nomor Telepon</th>
                        <th class="py-3 px-4 font-semibold text-center w-28">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($units as $index => $unit)
                    <tr class="border-b border-gray-100 hover:bg-gray-50 text-sm">
                        <td class="py-3 px-4 text-gray-600">{{ $index + 1 }}</td>
                        <td class="py-3 px-4 font-semibold text-gray-800">
                            <div class="flex items-center gap-2.5">
                                <div class="w-8 h-8 rounded-full bg-green-100 text-green-700 flex items-center justify-center font-bold text-xs">
                                    {{ substr($unit->nama_unit_usaha, 0, 1) }}
                                </div>
                                {{ $unit->nama_unit_usaha }}
                            </div>
                        </td>
                        <td class="py-3 px-4 text-gray-600 max-w-xs truncate" title="{{ $unit->alamat_unit_usaha }}">{{ $unit->alamat_unit_usaha }}</td>
                        <td class="py-3 px-4 text-gray-600">{{ $unit->email }}</td>
                        <td class="py-3 px-4 text-gray-600">{{ $unit->no_tlpn }}</td>
                        <td class="py-3 px-4 text-center space-x-2">
                            <a href="/admin/data-unit/{{ $unit->id_unit_usaha }}/edit" class="text-blue-600 hover:text-blue-800 cursor-pointer text-base" title="Edit">✏️</a>
                            <button type="button" onclick="openDeleteModal('/admin/data-unit/{{ $unit->id_unit_usaha }}')" class="text-red-500 hover:text-red-700 cursor-pointer text-base" title="Hapus">🗑️</button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-6 text-gray-500">Belum ada data unit usaha.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4 flex justify-between items-center text-xs text-gray-500">
            <span>Menampilkan {{ $units->count() }} dari {{ $units->count() }} data</span>
        </div>
    </div>

    <!-- MODAL KONFIRMASI HAPUS -->
    <div id="deleteModal" class="hidden fixed inset-0 bg-gray-900/30 backdrop-blur-md flex items-center justify-center z-50 transition-opacity duration-300">
        <div class="bg-white rounded-2xl p-8 max-w-sm w-full mx-4 shadow-2xl transform transition-all">
            <div class="text-center">
                <div class="mx-auto flex items-center justify-center h-16 w-16 rounded-full bg-red-50 mb-5">
                    <span class="text-3xl">⚠️</span>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-2">Konfirmasi Hapus</h3>
                <p class="text-sm text-gray-500 mb-8 leading-relaxed">Apakah Anda yakin ingin menghapus data unit usaha ini? Tindakan ini tidak dapat dibatalkan.</p>
            </div>
            <form id="deleteForm" method="POST" class="flex justify-center space-x-3">
                @csrf
                @method('DELETE')
                <button type="button" onclick="closeDeleteModal()" class="px-4 py-2.5 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition w-full font-medium cursor-pointer">Batal</button>
                <button type="submit" class="px-4 py-2.5 bg-red-600 text-white rounded-lg hover:bg-red-700 transition w-full font-medium shadow-sm cursor-pointer">Ya, Hapus</button>
            </form>
        </div>
    </div>

    <script>
        function openDeleteModal(actionUrl) {
            document.getElementById('deleteForm').action = actionUrl;
            document.getElementById('deleteModal').classList.remove('hidden');
        }
        function closeDeleteModal() {
            document.getElementById('deleteModal').classList.add('hidden');
        }
        function filterTable(inputId, tableId) {
            const filter = document.getElementById(inputId).value.toLowerCase();
            const rows = document.querySelectorAll(`#${tableId} tbody tr`);
            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(filter) ? '' : 'none';
            });
        }
    </script>
@endsection