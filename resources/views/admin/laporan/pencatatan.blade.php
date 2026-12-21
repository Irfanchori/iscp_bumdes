@extends('layouts.admin')

@section('content')
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-primary">Laporan Pencatatan Keuangan</h2>
        <p class="text-slate-500 text-sm mt-1">Menampilkan data laporan pencatatan keuangan yang telah tersimpan dalam sistem.</p>
    </div>

    <div class="card p-6">
        <div class="mb-4 w-full sm:w-80 relative">
            <input type="text" id="searchLaporanPencatatan" onkeyup="filterTable('searchLaporanPencatatan', 'tableLaporanPencatatan')"
                   placeholder="Cari unit usaha atau periode..."
                   class="input pl-9 text-sm">
            <x-icon name="search" class="w-4 h-4 absolute left-3 top-3 text-outline" />
        </div>

        <div class="overflow-x-auto">
            <table id="tableLaporanPencatatan" class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-outline-variant text-[11px] text-outline uppercase tracking-[0.4px] bg-surface-container-low">
                        <th class="py-3 px-4 font-semibold w-12">No</th>
                        <th class="py-3 px-4 font-semibold">Unit Usaha</th>
                        <th class="py-3 px-4 font-semibold">Periode</th>
                        <th class="py-3 px-4 font-semibold text-center">Status Verifikasi</th>
                        <th class="py-3 px-4 font-semibold text-center w-56">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($laporans as $index => $laporan)
                    <tr class="border-b border-outline-variant hover:bg-surface-container-low transition duration-150 text-sm">
                        <td class="py-3 px-4 text-slate-600 num-tabular">{{ $index + 1 }}</td>
                        <td class="py-3 px-4 font-bold text-slate-800">{{ $laporan->periode->unitUsaha->nama_unit_usaha }}</td>
                        <td class="py-3 px-4 text-slate-600">{{ $laporan->periode->bulan }} {{ $laporan->periode->tahun }}</td>
                        <td class="py-3 px-4 text-center">
                            @if($laporan->status_verifikasi == 'Disetujui')
                                <span class="badge badge-success"><span>●</span> Disetujui</span>
                            @else
                                <span class="badge badge-danger"><span>●</span> Ditolak</span>
                            @endif
                        </td>
                        <td class="py-3 px-4 text-center">
                            <a href="/admin/laporan-pencatatan/{{ $laporan->id_verifikasi }}/preview"
                               class="btn btn-primary !py-1.5 !px-3 !text-xs">
                                <x-icon name="document-text" class="w-3.5 h-3.5" /> Preview / Export PDF
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-6 text-slate-500">Belum ada data laporan yang disetujui/ditolak.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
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