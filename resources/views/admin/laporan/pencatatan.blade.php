@extends('layouts.admin')

@section('content')
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Laporan Pencatatan Keuangan</h2>
        <p class="text-gray-500 text-sm">Menampilkan data laporan pencatatan keuangan yang telah tersimpan dalam sistem.</p>
    </div>

    <div class="bg-white rounded-lg shadow-sm border border-gray-100 p-6">
        <!-- Pencarian Lokal -->
        <div class="mb-4 w-full sm:w-80 relative">
            <input type="text" id="searchLaporanPencatatan" onkeyup="filterTable('searchLaporanPencatatan', 'tableLaporanPencatatan')" 
                   placeholder="Cari unit usaha atau periode..." 
                   class="w-full bg-gray-50 border border-gray-200 rounded-md pl-9 pr-4 py-2 focus:outline-none focus:ring-2 focus:ring-green-600 focus:border-green-600 text-sm">
            <span class="absolute left-3 top-2.5 text-gray-400 text-sm">🔍</span>
        </div>

        <div class="overflow-x-auto">
            <table id="tableLaporanPencatatan" class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-gray-200 text-xs text-gray-500 bg-gray-50 uppercase">
                        <th class="py-3 px-4 font-semibold w-12">No</th>
                        <th class="py-3 px-4 font-semibold">Unit Usaha</th>
                        <th class="py-3 px-4 font-semibold">Periode</th>
                        <th class="py-3 px-4 font-semibold text-center">Status Verifikasi</th>
                        <th class="py-3 px-4 font-semibold text-center w-48">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($laporans as $index => $laporan)
                    <tr class="border-b border-gray-100 hover:bg-gray-50 text-sm">
                        <td class="py-3 px-4 text-gray-600">{{ $index + 1 }}</td>
                        <td class="py-3 px-4 font-bold text-gray-800">{{ $laporan->periode->unitUsaha->nama_unit_usaha }}</td>
                        <td class="py-3 px-4 text-gray-600">{{ $laporan->periode->bulan }} {{ $laporan->periode->tahun }}</td>
                        <td class="py-3 px-4 text-center">
                            @if($laporan->status_verifikasi == 'Disetujui')
                                <span class="inline-flex items-center gap-1 bg-green-100 text-green-700 px-2.5 py-1 rounded-full text-xs font-semibold">✔ Disetujui</span>
                            @else
                                <span class="inline-flex items-center gap-1 bg-red-100 text-red-700 px-2.5 py-1 rounded-full text-xs font-semibold">✖ Ditolak</span>
                            @endif
                        </td>
                        <td class="py-3 px-4 text-center">
                            <a href="/admin/laporan-pencatatan/{{ $laporan->id_verifikasi }}/preview" 
                               class="inline-flex items-center justify-center gap-1.5 bg-green-600 hover:bg-green-700 text-white px-3 py-1.5 rounded-md text-xs font-semibold transition cursor-pointer">
                                <span>📄</span> Preview / Export PDF
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-6 text-gray-500">Belum ada data laporan yang disetujui/ditolak.</td>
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