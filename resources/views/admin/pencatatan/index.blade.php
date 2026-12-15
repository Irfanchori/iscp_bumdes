@extends('layouts.admin')

@section('content')
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Pencatatan Keuangan</h2>
        <p class="text-gray-500 text-sm">Menampilkan daftar unit usaha yang memiliki data pencatatan keuangan.</p>
    </div>

    <div class="bg-white rounded-lg shadow-sm border border-gray-100 p-6">
        <!-- Pencarian Lokal -->
        <div class="mb-4 w-full sm:w-80 relative">
            <input type="text" id="searchUnitPencatatan" onkeyup="filterTable('searchUnitPencatatan', 'tablePencatatanUnit')" 
                   placeholder="Cari unit usaha..." 
                   class="w-full bg-gray-50 border border-gray-200 rounded-md pl-9 pr-4 py-2 focus:outline-none focus:ring-2 focus:ring-green-600 focus:border-green-600 text-sm">
            <span class="absolute left-3 top-2.5 text-gray-400 text-sm">🔍</span>
        </div>

        <div class="overflow-x-auto">
            <table id="tablePencatatanUnit" class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-gray-200 text-xs text-gray-500 bg-gray-50 uppercase">
                        <th class="py-3 px-4 font-semibold w-12">ID</th>
                        <th class="py-3 px-4 font-semibold">Nama Unit Usaha</th>
                        <th class="py-3 px-4 font-semibold">Alamat</th>
                        <th class="py-3 px-4 font-semibold text-center w-56">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($units as $index => $unit)
                    <tr class="border-b border-gray-100 hover:bg-gray-50 text-sm">
                        <td class="py-3 px-4 text-gray-600">{{ $index + 1 }}</td>
                        <td class="py-3 px-4 font-semibold text-gray-800">{{ $unit->nama_unit_usaha }}</td>
                        <td class="py-3 px-4 text-gray-600 max-w-xs truncate">{{ $unit->alamat_unit_usaha }}</td>
                        <td class="py-3 px-4 text-center">
                            <a href="/admin/pencatatan/unit/{{ $unit->id_unit_usaha }}" 
                               class="inline-flex items-center justify-center gap-1.5 border border-green-600 text-green-700 hover:bg-green-50 px-3 py-1.5 rounded-md text-xs font-semibold transition cursor-pointer">
                                <span>👁️</span> Lihat Data Keuangan
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-center py-6 text-gray-500">Belum ada unit usaha terdaftar.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4 flex justify-between items-center text-xs text-gray-500">
            <span>Menampilkan 1 hingga {{ $units->count() }} dari {{ $units->count() }} data</span>
            <div class="flex items-center space-x-1">
                <span class="px-2 py-1 border border-gray-200 rounded text-gray-400">&lt;</span>
                <span class="px-2.5 py-1 bg-green-100 text-green-700 rounded font-semibold">1</span>
                <span class="px-2 py-1 border border-gray-200 rounded text-gray-400">&gt;</span>
            </div>
        </div>
    </div>

    <script>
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