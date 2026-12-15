@extends('layouts.admin')

@section('content')
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Laporan Verifikasi Keuangan</h2>
        <p class="text-gray-500 text-sm">Menampilkan data hasil verifikasi pencatatan keuangan yang telah tersimpan dalam sistem.</p>
    </div>

    <!-- Panel Filter Rentang Periode (Tahap 1 & 2) -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-100 p-6 mb-6">
        <h3 class="text-sm font-bold text-gray-800 mb-4">Filter Berdasarkan Rentang Periode</h3>
        <form action="/admin/laporan-verifikasi" method="GET" class="grid grid-cols-1 md:grid-cols-5 gap-4 items-end">
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">Bulan Mulai</label>
                <select name="bulan_mulai" class="w-full px-3 py-2 border border-gray-300 rounded-md text-sm bg-white focus:outline-none focus:border-green-600">
                    @foreach($bulanList as $b)
                        <option value="{{ $b }}" {{ $bulanMulai == $b ? 'selected' : '' }}>{{ $b }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">Tahun Mulai</label>
                <input type="number" name="tahun_mulai" value="{{ $tahunMulai }}" min="2024" max="2030"
                       class="w-full px-3 py-2 border border-gray-300 rounded-md text-sm focus:outline-none focus:border-green-600">
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">Bulan Selesai</label>
                <select name="bulan_selesai" class="w-full px-3 py-2 border border-gray-300 rounded-md text-sm bg-white focus:outline-none focus:border-green-600">
                    @foreach($bulanList as $b)
                        <option value="{{ $b }}" {{ $bulanSelesai == $b ? 'selected' : '' }}>{{ $b }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">Tahun Selesai</label>
                <input type="number" name="tahun_selesai" value="{{ $tahunSelesai }}" min="2024" max="2030"
                       class="w-full px-3 py-2 border border-gray-300 rounded-md text-sm focus:outline-none focus:border-green-600">
            </div>
            <div class="flex gap-2">
                <button type="submit" class="w-full bg-green-700 hover:bg-green-800 text-white px-4 py-2 rounded-md text-sm font-medium transition cursor-pointer">
                    Terapkan Filter
                </button>
            </div>
        </form>

        <div class="mt-4 pt-4 border-t border-gray-100 flex flex-col sm:flex-row justify-between items-center gap-3">
            <p class="text-sm text-gray-600">
                Periode aktif: <span class="font-bold text-green-700">{{ $periodeLabel }}</span> 
                ({{ $laporans->count() }} data ditemukan)
            </p>
            <a href="/admin/laporan-verifikasi/preview?bulan_mulai={{ $bulanMulai }}&tahun_mulai={{ $tahunMulai }}&bulan_selesai={{ $bulanSelesai }}&tahun_selesai={{ $tahunSelesai }}" 
               class="inline-flex items-center gap-2 bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-md text-sm font-semibold transition shadow-sm cursor-pointer">
                <span>🖨️</span> Preview & Cetak Rekap ({{ $periodeLabel }})
            </a>
        </div>
    </div>

    <!-- Tabel Hasil Filter -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-100 p-6">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-gray-200 text-xs text-gray-500 bg-gray-50 uppercase">
                        <th class="py-3 px-4 font-semibold w-12">No</th>
                        <th class="py-3 px-4 font-semibold">Unit Usaha</th>
                        <th class="py-3 px-4 font-semibold">Periode</th>
                        <th class="py-3 px-4 font-semibold text-center">Status</th>
                        <th class="py-3 px-4 font-semibold text-center">Tanggal Verifikasi</th>
                        <th class="py-3 px-4 font-semibold">Catatan</th>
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
                        <td class="py-3 px-4 text-center text-gray-600">
                            {{ $laporan->tanggal_verifikasi ? \Carbon\Carbon::parse($laporan->tanggal_verifikasi)->format('d-m-Y') : '-' }}
                        </td>
                        <td class="py-3 px-4 text-gray-600 max-w-xs truncate" title="{{ $laporan->catatan_verifikasi }}">{{ $laporan->catatan_verifikasi ?? '-' }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-6 text-gray-500">Tidak ada data verifikasi pada rentang periode {{ $periodeLabel }}.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection