@extends('layouts.admin')

@section('content')
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-primary">Laporan Verifikasi Keuangan</h2>
        <p class="text-slate-500 text-sm mt-1">Menampilkan data hasil verifikasi pencatatan keuangan yang telah tersimpan dalam sistem.</p>
    </div>

    <!-- Panel Filter Rentang Periode -->
    <div class="card p-6 mb-6">
        <h3 class="text-sm font-bold text-primary mb-4">Filter Berdasarkan Rentang Periode</h3>
        <form action="/admin/laporan-verifikasi" method="GET" class="grid grid-cols-1 md:grid-cols-5 gap-4 items-end">
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Bulan Mulai</label>
                <select name="bulan_mulai" class="input bg-white !py-2 text-sm">
                    @foreach($bulanList as $b)
                        <option value="{{ $b }}" {{ $bulanMulai == $b ? 'selected' : '' }}>{{ $b }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Tahun Mulai</label>
                <input type="number" name="tahun_mulai" value="{{ $tahunMulai }}" min="2024" max="2030" class="input !py-2 text-sm num-tabular">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Bulan Selesai</label>
                <select name="bulan_selesai" class="input bg-white !py-2 text-sm">
                    @foreach($bulanList as $b)
                        <option value="{{ $b }}" {{ $bulanSelesai == $b ? 'selected' : '' }}>{{ $b }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Tahun Selesai</label>
                <input type="number" name="tahun_selesai" value="{{ $tahunSelesai }}" min="2024" max="2030" class="input !py-2 text-sm num-tabular">
            </div>
            <div>
                <button type="submit" class="btn btn-primary w-full">
                    <x-icon name="funnel" class="w-4 h-4" /> Terapkan Filter
                </button>
            </div>
        </form>

        <div class="mt-4 pt-4 border-t border-outline-variant flex flex-col sm:flex-row justify-between items-center gap-3">
            <p class="text-sm text-slate-600">
                Periode aktif: <span class="font-bold text-primary">{{ $periodeLabel }}</span>
                ({{ $laporans->count() }} data ditemukan)
            </p>
            <a href="/admin/laporan-verifikasi/preview?bulan_mulai={{ $bulanMulai }}&tahun_mulai={{ $tahunMulai }}&bulan_selesai={{ $bulanSelesai }}&tahun_selesai={{ $tahunSelesai }}"
               class="btn btn-primary !text-xs">
                <x-icon name="printer" class="w-4 h-4" /> Preview & Cetak Rekap ({{ $periodeLabel }})
            </a>
        </div>
    </div>

    <!-- Tabel Hasil Filter -->
    <div class="card p-6">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-outline-variant text-[11px] text-outline uppercase tracking-[0.4px] bg-surface-container-low">
                        <th class="py-3 px-4 font-semibold w-12">No</th>
                        <th class="py-3 px-4 font-semibold">Unit Usaha</th>
                        <th class="py-3 px-4 font-semibold">Periode</th>
                        <th class="py-3 px-4 font-semibold text-center">Status</th>
                        <th class="py-3 px-4 font-semibold text-center">Tanggal Verifikasi</th>
                        <th class="py-3 px-4 font-semibold text-center">Verifikator</th>
                        <th class="py-3 px-4 font-semibold">Catatan</th>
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
                        <td class="py-3 px-4 text-center text-slate-600 num-tabular">
                            {{ $laporan->tanggal_verifikasi ? \Carbon\Carbon::parse($laporan->tanggal_verifikasi)->format('d-m-Y') : '-' }}
                        </td>
                        <td class="py-3 px-4 text-center text-slate-700 font-medium">
                            {{ $laporan->admin->nama_admin ?? '-' }}
                        </td>
                        <td class="py-3 px-4 text-slate-600 max-w-xs truncate" title="{{ $laporan->catatan_verifikasi }}">{{ $laporan->catatan_verifikasi ?? '-' }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-6 text-slate-500">Tidak ada data verifikasi pada rentang periode {{ $periodeLabel }}.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection