@extends('layouts.admin')

@section('content')
    <div class="mb-6 flex flex-col sm:flex-row justify-between sm:items-center gap-4">
        <div>
            <h2 class="text-2xl font-bold text-primary">Verifikasi Keuangan</h2>
            <p class="text-slate-500 text-sm mt-1">Menampilkan aktivitas pencatatan keuangan yang sedang menunggu verifikasi admin.</p>
        </div>
        <a href="/admin/verifikasi/riwayat" class="btn btn-outline">
            <x-icon name="clock" class="w-4 h-4" /> Riwayat Verifikasi Keuangan
        </a>
    </div>

    @if(session('success'))
        <div class="bg-emerald-container border border-emerald/30 text-emerald-text px-4 py-3 rounded-lg mb-4 text-sm">
            {{ session('success') }}
        </div>
    @endif

    <div class="card p-6">
        <div class="mb-4 w-full sm:w-80 relative">
            <input type="text" id="searchVerifikasi" onkeyup="filterTable('searchVerifikasi', 'tableVerifikasi')"
                   placeholder="Cari unit usaha, periode, atau tanggal..."
                   class="input pl-9 text-sm">
            <x-icon name="search" class="w-4 h-4 absolute left-3 top-3 text-outline" />
        </div>

        <div class="overflow-x-auto">
            <table id="tableVerifikasi" class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-outline-variant text-[11px] text-outline uppercase tracking-[0.4px] bg-surface-container-low">
                        <th class="py-3 px-4 font-semibold">Tanggal Pengajuan</th>
                        <th class="py-3 px-4 font-semibold">Unit Usaha</th>
                        <th class="py-3 px-4 font-semibold">Periode</th>
                        <th class="py-3 px-4 font-semibold text-center">Status Verifikasi</th>
                        <th class="py-3 px-4 font-semibold text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($verifikasis as $v)
                    <tr class="border-b border-outline-variant hover:bg-surface-container-low transition duration-150 text-sm">
                        <td class="py-3 px-4 text-slate-600 num-tabular">{{ \Carbon\Carbon::parse($v->periode->tanggal_pengajuan)->format('d-m-Y') }}</td>
                        <td class="py-3 px-4 font-bold text-slate-800">{{ $v->periode->unitUsaha->nama_unit_usaha }}</td>
                        <td class="py-3 px-4 text-slate-600">{{ $v->periode->bulan }} {{ $v->periode->tahun }}</td>
                        <td class="py-3 px-4 text-center">
                            <span class="badge badge-warning"><span>●</span> Menunggu</span>
                        </td>
                        <td class="py-3 px-4 text-center">
                            <a href="/admin/verifikasi/{{ $v->id_verifikasi }}/show"
                               class="btn btn-outline !py-1.5 !px-3 !text-xs">
                                <x-icon name="eye" class="w-3.5 h-3.5" /> Lihat Semua Data
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-6 text-slate-500">Tidak ada data yang menunggu verifikasi.</td>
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