@extends('layouts.unit')

@section('content')
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-primary">Laporan Saya</h2>
        <p class="text-slate-500 text-sm mt-1">Arsip laporan pencatatan keuangan unit usaha Anda yang telah disetujui oleh Admin.</p>
    </div>

    @if(session('error'))
        <div class="bg-coral-container border border-coral/30 text-coral-text px-4 py-3 rounded-lg mb-4 text-sm">
            {{ session('error') }}
        </div>
    @endif

    <div class="card p-6">
        <div class="mb-4 w-full sm:w-80 relative">
            <input type="text" id="searchLaporanUnit" onkeyup="filterTable('searchLaporanUnit', 'tableLaporanUnit')"
                   placeholder="Cari periode..."
                   class="input pl-9 text-sm">
            <x-icon name="search" class="w-4 h-4 absolute left-3 top-3 text-outline" />
        </div>

        <div class="overflow-x-auto">
            <table id="tableLaporanUnit" class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-outline-variant text-[11px] text-outline uppercase tracking-[0.4px] bg-surface-container-low">
                        <th class="py-3 px-4 font-semibold w-12">No</th>
                        <th class="py-3 px-4 font-semibold">Periode</th>
                        <th class="py-3 px-4 font-semibold">Tanggal Verifikasi</th>
                        <th class="py-3 px-4 font-semibold text-right">Total Pemasukan</th>
                        <th class="py-3 px-4 font-semibold text-right">Total Pengeluaran</th>
                        <th class="py-3 px-4 font-semibold text-center">Status</th>
                        <th class="py-3 px-4 font-semibold text-center w-44">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($periodes as $index => $periode)
                    <tr class="border-b border-outline-variant hover:bg-surface-container-low transition duration-150 text-sm">
                        <td class="py-3.5 px-4 text-slate-600 num-tabular">{{ $index + 1 }}</td>
                        <td class="py-3.5 px-4 font-bold text-slate-800">
                            {{ $periode->bulan }} {{ $periode->tahun }}
                            <span class="block text-xs font-normal text-slate-500 num-tabular">{{ $periode->jumlah_transaksi }} transaksi</span>
                        </td>
                        <td class="py-3.5 px-4 text-slate-600 num-tabular">
                            {{ $periode->verifikasi->tanggal_verifikasi ? \Carbon\Carbon::parse($periode->verifikasi->tanggal_verifikasi)->format('d-m-Y') : '-' }}
                        </td>
                        <td class="py-3.5 px-4 text-right text-emerald font-semibold num-tabular">
                            Rp {{ number_format($periode->total_pemasukan, 0, ',', '.') }}
                        </td>
                        <td class="py-3.5 px-4 text-right text-coral font-semibold num-tabular">
                            Rp {{ number_format($periode->total_pengeluaran, 0, ',', '.') }}
                        </td>
                        <td class="py-3.5 px-4 text-center">
                            <span class="badge badge-success"><span>●</span> Disetujui</span>
                        </td>
                        <td class="py-3.5 px-4 text-center">
                            <a href="/unit/laporan/{{ $periode->id_periode }}/preview"
                               class="btn btn-primary !py-1.5 !px-3 !text-xs">
                                <x-icon name="document-text" class="w-3.5 h-3.5" /> Preview / Cetak
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-6 text-slate-500">Belum ada laporan yang disetujui oleh Admin.</td>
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