@extends('layouts.admin')

@section('content')
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-primary">Pencatatan Keuangan</h2>
        <p class="text-slate-500 text-sm mt-1">Menampilkan daftar unit usaha yang memiliki data pencatatan keuangan.</p>
    </div>

    <div class="card p-6">
        <div class="mb-4 w-full sm:w-80 relative">
            <input type="text" id="searchUnitPencatatan" onkeyup="filterTable('searchUnitPencatatan', 'tablePencatatanUnit')"
                   placeholder="Cari unit usaha..."
                   class="input pl-9 text-sm">
            <span class="absolute left-3 top-2.5 text-outline text-sm">🔍</span>
        </div>

        <div class="overflow-x-auto">
            <table id="tablePencatatanUnit" class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-outline-variant text-[11px] text-outline uppercase tracking-[0.4px] bg-surface-container-low">
                        <th class="py-3 px-4 font-semibold w-12">ID</th>
                        <th class="py-3 px-4 font-semibold">Nama Unit Usaha</th>
                        <th class="py-3 px-4 font-semibold">Alamat</th>
                        <th class="py-3 px-4 font-semibold text-center w-56">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($units as $index => $unit)
                    <tr class="border-b border-outline-variant hover:bg-surface-container-low transition duration-150 text-sm">
                        <td class="py-3 px-4 text-slate-600 num-tabular">{{ $index + 1 }}</td>
                        <td class="py-3 px-4 font-semibold text-slate-800">{{ $unit->nama_unit_usaha }}</td>
                        <td class="py-3 px-4 text-slate-600 max-w-xs truncate">{{ $unit->alamat_unit_usaha }}</td>
                        <td class="py-3 px-4 text-center">
                            <a href="/admin/pencatatan/unit/{{ $unit->id_unit_usaha }}"
                               class="btn btn-outline !py-1.5 !px-3 !text-xs">
                                <span>👁️</span> Lihat Data Keuangan
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-center py-6 text-slate-500">Belum ada unit usaha terdaftar.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4 flex justify-between items-center text-xs text-slate-500">
            <span>Menampilkan 1 hingga {{ $units->count() }} dari {{ $units->count() }} data</span>
            <div class="flex items-center space-x-1">
                <span class="px-2 py-1 border border-outline-variant rounded text-outline">&lt;</span>
                <span class="px-2.5 py-1 bg-secondary-container text-secondary rounded font-semibold">1</span>
                <span class="px-2 py-1 border border-outline-variant rounded text-outline">&gt;</span>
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