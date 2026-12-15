@extends('layouts.admin')

@section('content')
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Riwayat Verifikasi Keuangan</h2>
        <p class="text-gray-500 text-sm">Menampilkan data pencatatan keuangan yang telah diverifikasi oleh admin.</p>
    </div>

    <div class="bg-white rounded-lg shadow-sm border border-gray-100 p-6">
        <!-- Pencarian Lokal Riwayat -->
        <div class="mb-4 w-full sm:w-96 relative">
            <input type="text" id="searchRiwayat" onkeyup="filterTable('searchRiwayat', 'tableRiwayat')" 
                   placeholder="Cari unit usaha, periode, status, tanggal, atau catatan..." 
                   class="w-full bg-gray-50 border border-gray-200 rounded-md pl-9 pr-4 py-2 focus:outline-none focus:ring-2 focus:ring-green-600 focus:border-green-600 text-sm">
            <span class="absolute left-3 top-2.5 text-gray-400 text-sm">🔍</span>
        </div>

        <div class="overflow-x-auto">
            <table id="tableRiwayat" class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-gray-200 text-xs text-gray-500 bg-gray-50 uppercase">
                        <th class="py-3 px-4 font-semibold">Tanggal Verifikasi</th>
                        <th class="py-3 px-4 font-semibold">Unit Usaha</th>
                        <th class="py-3 px-4 font-semibold">Periode</th>
                        <th class="py-3 px-4 font-semibold text-center">Status Verifikasi</th>
                        <th class="py-3 px-4 font-semibold">Catatan Verifikasi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($riwayats as $r)
                    <tr class="border-b border-gray-100 hover:bg-gray-50 text-sm">
                        <td class="py-3 px-4 text-gray-700 font-medium">
                            {{ $r->tanggal_verifikasi ? \Carbon\Carbon::parse($r->tanggal_verifikasi)->format('d-m-Y') : '-' }}
                        </td>
                        <td class="py-3 px-4 font-bold text-gray-800">{{ $r->periode->unitUsaha->nama_unit_usaha }}</td>
                        <td class="py-3 px-4 text-gray-600">{{ $r->periode->bulan }} {{ $r->periode->tahun }}</td>
                        <td class="py-3 px-4 text-center">
                            @if($r->status_verifikasi == 'Disetujui')
                                <span class="inline-flex items-center gap-1 bg-green-100 text-green-700 px-2.5 py-1 rounded-full text-xs font-semibold">✔ Disetujui</span>
                            @elseif($r->status_verifikasi == 'Ditolak')
                                <span class="inline-flex items-center gap-1 bg-red-100 text-red-700 px-2.5 py-1 rounded-full text-xs font-semibold">✖ Ditolak</span>
                            @endif
                        </td>
                        <td class="py-3 px-4 text-gray-600 max-w-md">{{ $r->catatan_verifikasi ?? '-' }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-6 text-gray-500">Belum ada riwayat verifikasi keuangan.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-5">
            <a href="/admin/verifikasi" 
               class="inline-flex items-center gap-1.5 px-4 py-2 border border-red-400 text-red-600 hover:bg-red-50 rounded-md text-xs font-semibold transition cursor-pointer">
                ← Kembali
            </a>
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