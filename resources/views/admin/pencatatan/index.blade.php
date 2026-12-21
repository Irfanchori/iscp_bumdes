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
            <x-icon name="search" class="w-4 h-4 absolute left-3 top-3 text-outline" />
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
                                <x-icon name="eye" class="w-3.5 h-3.5" /> Lihat Data Keuangan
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

        <div class="mt-4 text-xs text-slate-500">
            Menampilkan {{ $units->count() }} dari {{ $units->count() }} data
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