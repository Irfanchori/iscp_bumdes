@extends('layouts.admin')

@section('content')
    <div class="mb-6 flex justify-between items-start">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Detail Verifikasi Keuangan</h2>
            <p class="text-gray-500 text-sm">Menampilkan seluruh data pencatatan keuangan Unit Usaha {{ $verifikasi->periode->unitUsaha->nama_unit_usaha }} untuk dilakukan verifikasi.</p>
        </div>
        <a href="/admin/verifikasi" class="text-sm text-gray-500 hover:text-gray-800 flex items-center">
            <span class="mr-1">←</span> Kembali
        </a>
    </div>

    <!-- Info Periode -->
    <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-100 mb-6 grid grid-cols-3 gap-4">
        <div>
            <p class="text-xs text-gray-500 uppercase font-semibold">Unit Usaha</p>
            <p class="text-lg font-bold text-gray-800">{{ $verifikasi->periode->unitUsaha->nama_unit_usaha }}</p>
        </div>
        <div>
            <p class="text-xs text-gray-500 uppercase font-semibold">Periode</p>
            <p class="text-lg font-bold text-gray-800">{{ $verifikasi->periode->bulan }} {{ $verifikasi->periode->tahun }}</p>
        </div>
        <div>
            <p class="text-xs text-gray-500 uppercase font-semibold">Tanggal Pengajuan</p>
            <p class="text-lg font-bold text-gray-800">{{ \Carbon\Carbon::parse($verifikasi->periode->tanggal_pengajuan)->format('d-m-Y') }}</p>
        </div>
    </div>

    <!-- Tabel Rincian Transaksi -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-100 p-6 mb-6">
        <h3 class="text-lg font-bold text-gray-800 mb-4">Rincian Transaksi</h3>
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-gray-200 text-sm text-gray-500 bg-gray-50">
                    <th class="py-3 px-4 font-medium">TANGGAL</th>
                    <th class="py-3 px-4 font-medium">NO BUKTI</th>
                    <th class="py-3 px-4 font-medium">URAIAN</th>
                    <th class="py-3 px-4 font-medium text-right">PEMASUKAN</th>
                    <th class="py-3 px-4 font-medium text-right">PENGELUARAN</th>
                    <th class="py-3 px-4 font-medium text-right">SALDO</th>
                </tr>
            </thead>
            <tbody>
                @foreach($transaksis as $trx)
                <tr class="border-b border-gray-100 text-sm">
                    <td class="py-3 px-4">{{ \Carbon\Carbon::parse($trx->tanggal)->format('d-m-Y') }}</td>
                    <td class="py-3 px-4 text-blue-600 font-medium">{{ $trx->no_bukti }}</td>
                    <td class="py-3 px-4">{{ $trx->uraian }}</td>
                    <td class="py-3 px-4 text-right text-green-600 font-medium">{{ $trx->pemasukan > 0 ? 'Rp ' . number_format($trx->pemasukan, 0, ',', '.') : '-' }}</td>
                    <td class="py-3 px-4 text-right text-red-600 font-medium">{{ $trx->pengeluaran > 0 ? 'Rp ' . number_format($trx->pengeluaran, 0, ',', '.') : '-' }}</td>
                    <td class="py-3 px-4 text-right font-bold text-gray-800">Rp {{ number_format($trx->saldo, 0, ',', '.') }}</td>
                </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr class="bg-gray-50 font-bold text-gray-800 border-t-2 border-gray-300">
                    <td colspan="3" class="py-3 px-4 text-right">TOTAL</td>
                    <td class="py-3 px-4 text-right text-green-700">Rp {{ number_format($totalPemasukan, 0, ',', '.') }}</td>
                    <td class="py-3 px-4 text-right text-red-700">Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}</td>
                    <td class="py-3 px-4 text-right text-blue-700">Rp {{ number_format($totalPemasukan - $totalPengeluaran, 0, ',', '.') }}</td>
                </tr>
            </tfoot>
        </table>
    </div>

    <!-- Form Tindakan Verifikasi -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-100 p-6">
        <h3 class="text-lg font-bold text-gray-800 mb-4">Tindakan Verifikasi</h3>
        <form action="/admin/verifikasi/{{ $verifikasi->id_verifikasi }}/process" method="POST">
            @csrf
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">Catatan Verifikasi (Opsional)</label>
                <textarea name="catatan_verifikasi" rows="3" placeholder="Masukkan catatan verifikasi..." class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500"></textarea>
            </div>
            
            <div class="flex justify-end space-x-3 border-t border-gray-100 pt-4">
                <button type="submit" name="status_verifikasi" value="Ditolak" class="px-4 py-2 bg-red-100 text-red-700 rounded-md hover:bg-red-200 transition font-medium cursor-pointer flex items-center gap-2">
                    <span>✖</span> Ditolak
                </button>
                <button type="submit" name="status_verifikasi" value="Disetujui" class="px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700 transition font-medium cursor-pointer flex items-center gap-2">
                    <span>✔</span> Disetujui
                </button>
            </div>
        </form>
    </div>
@endsection