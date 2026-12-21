@extends('layouts.admin')

@section('content')
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-primary">Riwayat Verifikasi Keuangan</h2>
        <p class="text-slate-500 text-sm mt-1">Menampilkan data pencatatan keuangan yang telah diverifikasi oleh admin.</p>
    </div>

    <div class="card p-6">
        <div class="mb-4 w-full sm:w-96 relative">
            <input type="text" id="searchRiwayat" onkeyup="filterTable('searchRiwayat', 'tableRiwayat')"
                   placeholder="Cari unit usaha, periode, status, tanggal, atau catatan..."
                   class="input pl-9 text-sm">
            <x-icon name="search" class="w-4 h-4 absolute left-3 top-3 text-outline" />
        </div>

        <div class="overflow-x-auto">
            <table id="tableRiwayat" class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-outline-variant text-[11px] text-outline uppercase tracking-[0.4px] bg-surface-container-low">
                        <th class="py-3 px-4 font-semibold">Tanggal Verifikasi</th>
                        <th class="py-3 px-4 font-semibold">Unit Usaha</th>
                        <th class="py-3 px-4 font-semibold">Periode</th>
                        <th class="py-3 px-4 font-semibold text-center">Status Verifikasi</th>
                        <th class="py-3 px-4 font-semibold">Catatan Verifikasi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($riwayats as $r)
                    <tr class="border-b border-outline-variant hover:bg-surface-container-low transition duration-150 text-sm">
                        <td class="py-3 px-4 text-slate-700 font-medium num-tabular">
                            {{ $r->tanggal_verifikasi ? \Carbon\Carbon::parse($r->tanggal_verifikasi)->format('d-m-Y') : '-' }}
                        </td>
                        <td class="py-3 px-4 font-bold text-slate-800">{{ $r->periode->unitUsaha->nama_unit_usaha }}</td>
                        <td class="py-3 px-4 text-slate-600">{{ $r->periode->bulan }} {{ $r->periode->tahun }}</td>
                        <td class="py-3 px-4 text-center">
                            @if($r->status_verifikasi == 'Disetujui')
                                <span class="badge badge-success"><span>●</span> Disetujui</span>
                            @elseif($r->status_verifikasi == 'Ditolak')
                                <span class="badge badge-danger"><span>●</span> Ditolak</span>
                            @endif
                        </td>
                        <td class="py-3 px-4 text-slate-600 max-w-md">{{ $r->catatan_verifikasi ?? '-' }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-6 text-slate-500">Belum ada riwayat verifikasi keuangan.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-5">
            <a href="/admin/verifikasi"
               class="btn btn-outline !border-coral !text-coral hover:!bg-coral-container !py-1.5 !px-3 !text-xs">
                <x-icon name="arrow-left" class="w-3.5 h-3.5" /> Kembali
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