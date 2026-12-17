@extends('layouts.admin')

@section('content')
    <div class="mb-6 flex justify-between items-start">
        <div>
            <h2 class="text-2xl font-bold text-primary">Data Keuangan Unit Usaha</h2>
            <p class="text-slate-500 text-sm mt-1">Menampilkan daftar pencatatan keuangan Unit Usaha <span class="font-semibold text-slate-700">{{ $unit->nama_unit_usaha }}</span> yang telah diverifikasi.</p>
        </div>
        <a href="/admin/pencatatan" class="text-sm font-semibold text-secondary hover:text-primary flex items-center transition duration-150">
            <span class="mr-1">←</span> Kembali ke Daftar Unit
        </a>
    </div>

    <!-- Info Card Identitas Unit Usaha -->
    <div class="card p-5 mb-6 flex items-center gap-4">
        <div class="w-12 h-12 rounded-xl bg-secondary-container text-secondary flex items-center justify-center text-xl font-bold">
            🏢
        </div>
        <div>
            <p class="text-sm font-bold text-primary">Nama Unit Usaha: {{ $unit->nama_unit_usaha }}</p>
            <p class="text-xs text-slate-500 mt-0.5">📍 Alamat: {{ $unit->alamat_unit_usaha }}</p>
        </div>
    </div>

    <div class="card p-6">
        <div class="mb-4 w-full sm:w-72 relative">
            <input type="text" id="searchPeriode" onkeyup="filterTable('searchPeriode', 'tablePeriode')"
                   placeholder="Cari periode..."
                   class="input pl-9 text-sm">
            <span class="absolute left-3 top-2.5 text-outline text-sm">🔍</span>
        </div>

        <div class="overflow-x-auto">
            <table id="tablePeriode" class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-outline-variant text-[11px] text-outline uppercase tracking-[0.4px] bg-surface-container-low">
                        <th class="py-3 px-4 font-semibold w-12">ID</th>
                        <th class="py-3 px-4 font-semibold">Periode</th>
                        <th class="py-3 px-4 font-semibold text-center">Status Verifikasi</th>
                        <th class="py-3 px-4 font-semibold text-center w-28">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($periodes as $index => $periode)
                    <tr class="border-b border-outline-variant hover:bg-surface-container-low transition duration-150 text-sm">
                        <td class="py-3 px-4 text-slate-600 num-tabular">{{ $index + 1 }}</td>
                        <td class="py-3 px-4 font-bold text-slate-800">{{ $periode->bulan }} {{ $periode->tahun }}</td>
                        <td class="py-3 px-4 text-center">
                            @if($periode->verifikasi && $periode->verifikasi->status_verifikasi == 'Disetujui')
                                <span class="badge badge-success"><span>●</span> Disetujui</span>
                            @elseif($periode->verifikasi && $periode->verifikasi->status_verifikasi == 'Ditolak')
                                <span class="badge badge-danger"><span>●</span> Ditolak</span>
                            @else
                                <span class="badge badge-warning"><span>●</span> Menunggu</span>
                            @endif
                        </td>
                        <td class="py-3 px-4 text-center">
                            <a href="/admin/pencatatan/periode/{{ $periode->id_periode }}"
                               class="inline-flex items-center gap-1 text-secondary hover:text-primary font-semibold text-xs transition duration-150 cursor-pointer">
                                👁️ Lihat
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-center py-6 text-slate-500">Unit usaha ini belum memiliki periode pencatatan.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4 flex justify-between items-center text-xs text-slate-500">
            <span>Menampilkan 1 hingga {{ $periodes->count() }} dari {{ $periodes->count() }} data</span>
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