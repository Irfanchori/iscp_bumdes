@extends('layouts.admin')

@section('content')
    <div class="mb-6 flex justify-between items-center">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Laporan Verifikasi Keuangan</h2>
            <p class="text-gray-500 text-sm">Menampilkan data hasil verifikasi pencatatan keuangan yang telah tersimpan dalam sistem.</p>
        </div>
        <a href="/admin/laporan-verifikasi/cetak" target="_blank" class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-md text-sm font-medium transition flex items-center gap-2 cursor-pointer">
            <span>🖨️</span> Cetak Rekap Semua Verifikasi
        </a>
    </div>

    <div class="bg-white rounded-lg shadow-sm border border-gray-100 p-6">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-gray-200 text-sm text-gray-500 bg-gray-50">
                    <th class="py-3 px-4 font-medium">NO</th>
                    <th class="py-3 px-4 font-medium">UNIT USAHA</th>
                    <th class="py-3 px-4 font-medium">PERIODE</th>
                    <th class="py-3 px-4 font-medium">STATUS</th>
                    <th class="py-3 px-4 font-medium">TGL VERIFIKASI</th>
                    <th class="py-3 px-4 font-medium">CATATAN</th>
                </tr>
            </thead>
            <tbody>
                @forelse($laporans as $laporan)
                <tr class="border-b border-gray-100 hover:bg-gray-50">
                    <td class="py-3 px-4 text-sm text-gray-600">{{ $loop->iteration }}</td>
                    <td class="py-3 px-4 text-sm font-bold text-gray-800">{{ $laporan->periode->unitUsaha->nama_unit_usaha }}</td>
                    <td class="py-3 px-4 text-sm text-gray-600">{{ $laporan->periode->bulan }} {{ $laporan->periode->tahun }}</td>
                    <td class="py-3 px-4 text-sm">
                        @if($laporan->status_verifikasi == 'Disetujui')
                            <span class="bg-green-100 text-green-700 px-2 py-1 rounded text-xs font-semibold">Disetujui</span>
                        @else
                            <span class="bg-red-100 text-red-700 px-2 py-1 rounded text-xs font-semibold">Ditolak</span>
                        @endif
                    </td>
                    <td class="py-3 px-4 text-sm text-gray-600">{{ \Carbon\Carbon::parse($laporan->tanggal_verifikasi)->format('d-m-Y') }}</td>
                    <td class="py-3 px-4 text-sm text-gray-600 max-w-xs truncate">{{ $laporan->catatan_verifikasi ?? '-' }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-6 text-gray-500">Belum ada data verifikasi.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection