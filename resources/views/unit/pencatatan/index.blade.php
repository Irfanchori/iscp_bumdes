@extends('layouts.unit')

@section('content')
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-primary">Pencatatan Keuangan</h2>
        <p class="text-slate-500 text-sm mt-1">Kelola periode dan catatan transaksi keuangan unit usaha Anda.</p>
    </div>

    @if(session('success'))
        <div class="bg-emerald-container border border-emerald/30 text-emerald-text px-4 py-3 rounded-lg mb-4 text-sm">
            {{ session('success') }}
        </div>
    @endif

    <div class="card p-6">
        <div class="flex flex-col sm:flex-row justify-between items-center gap-4 mb-4">
            <h3 class="text-lg font-bold text-primary">Daftar Periode</h3>
            <a href="/unit/pencatatan/create" class="btn btn-primary w-full sm:w-auto">
                + Buat Periode Baru
            </a>
        </div>

        <!-- Pencarian Lokal -->
        <div class="mb-4 w-full sm:w-80 relative">
            <input type="text" id="searchPeriodeUnit" onkeyup="filterTable('searchPeriodeUnit', 'tablePeriodeUnit')"
                   placeholder="Cari periode..."
                   class="input pl-9 text-sm">
            <span class="absolute left-3 top-2.5 text-outline text-sm">🔍</span>
        </div>

        <div class="overflow-x-auto">
            <table id="tablePeriodeUnit" class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-outline-variant text-[11px] text-outline uppercase tracking-[0.4px] bg-surface-container-low">
                        <th class="py-3 px-4 font-semibold w-12">No</th>
                        <th class="py-3 px-4 font-semibold">Periode</th>
                        <th class="py-3 px-4 font-semibold">Tanggal Dibuat</th>
                        <th class="py-3 px-4 font-semibold text-center">Status</th>
                        <th class="py-3 px-4 font-semibold text-center w-36">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($periodes as $periode)
                    <tr class="border-b border-outline-variant hover:bg-surface-container-low transition duration-150 text-sm">
                        <td class="py-3 px-4 text-slate-600 num-tabular">{{ $loop->iteration }}</td>
                        <td class="py-3 px-4 font-bold text-slate-800">{{ $periode->bulan }} {{ $periode->tahun }}</td>
                        <td class="py-3 px-4 text-slate-600 num-tabular">{{ \Carbon\Carbon::parse($periode->tanggal_pengajuan)->format('d-m-Y') }}</td>
                        <td class="py-3 px-4 text-center">
                            @if($periode->verifikasi && $periode->verifikasi->status_verifikasi == 'Menunggu')
                                <span class="badge badge-warning"><span>●</span> Menunggu</span>
                            @elseif($periode->verifikasi && $periode->verifikasi->status_verifikasi == 'Disetujui')
                                <span class="badge badge-success"><span>●</span> Disetujui</span>
                            @elseif($periode->verifikasi && $periode->verifikasi->status_verifikasi == 'Ditolak')
                                <span class="badge badge-danger"><span>●</span> Ditolak</span>
                            @endif
                        </td>
                        <td class="py-3 px-4 text-center">
                            <a href="/unit/pencatatan/{{ $periode->id_periode }}"
                               class="btn btn-outline !py-1.5 !px-3 !text-xs whitespace-nowrap">
                                <span>👁️</span> Lihat Data
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-6 text-slate-500">Belum ada periode yang dibuat. Silakan klik "Buat Periode Baru".</td>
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