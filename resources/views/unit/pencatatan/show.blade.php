@extends('layouts.unit')

@section('content')
    <div class="mb-6 flex justify-between items-start">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Detail Pencatatan Keuangan</h2>
            <p class="text-gray-500 text-sm">Periode: <span class="font-bold text-blue-700">{{ $periode->bulan }} {{ $periode->tahun }}</span></p>
        </div>
        <a href="/unit/pencatatan" class="text-sm text-gray-500 hover:text-gray-800 flex items-center">
            <span class="mr-1">←</span> Kembali ke Daftar Periode
        </a>
    </div>

    <!-- Info Status -->
    <div class="bg-white p-4 rounded-lg shadow-sm border border-gray-100 mb-6 flex justify-between items-center">
        <div>
            <p class="text-sm text-gray-500">Status Verifikasi:</p>
            @if($periode->verifikasi && $periode->verifikasi->status_verifikasi == 'Menunggu')
                <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-xs font-semibold">Menunggu Verifikasi Admin</span>
            @elseif($periode->verifikasi && $periode->verifikasi->status_verifikasi == 'Disetujui')
                <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-semibold">Disetujui</span>
            @elseif($periode->verifikasi && $periode->verifikasi->status_verifikasi == 'Ditolak')
                <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-xs font-semibold">Ditolak (Silakan Perbaiki)</span>
            @endif
        </div>
        
        <!-- Tombol Tambah Transaksi (Hanya muncul jika belum disetujui admin) -->
        @if(!$periode->verifikasi || $periode->verifikasi->status_verifikasi != 'Disetujui')
            <a href="/unit/pencatatan/{{ $periode->id_periode }}/create-transaksi" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md text-sm font-medium transition duration-200">
                + Tambah Transaksi
            </a>
        @endif
    </div>

    <!-- Ringkasan Saldo -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
        <div class="bg-green-50 p-4 rounded-lg border border-green-100">
            <p class="text-sm text-green-700 font-medium">Total Pemasukan</p>
            <h3 class="text-xl font-bold text-green-800 mt-1">Rp {{ number_format($totalPemasukan, 0, ',', '.') }}</h3>
        </div>
        <div class="bg-red-50 p-4 rounded-lg border border-red-100">
            <p class="text-sm text-red-700 font-medium">Total Pengeluaran</p>
            <h3 class="text-xl font-bold text-red-800 mt-1">Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}</h3>
        </div>
        <div class="bg-blue-50 p-4 rounded-lg border border-blue-100">
            <p class="text-sm text-blue-700 font-medium">Saldo Akhir Periode Ini</p>
            <h3 class="text-xl font-bold text-blue-800 mt-1">Rp {{ number_format($totalPemasukan - $totalPengeluaran, 0, ',', '.') }}</h3>
        </div>
    </div>

    <!-- Tabel Transaksi -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-100 p-6">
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
                @forelse($transaksis as $trx)
                <tr class="border-b border-gray-100 hover:bg-gray-50 text-sm">
                    <td class="py-3 px-4 text-gray-800">{{ \Carbon\Carbon::parse($trx->tanggal)->format('d-m-Y') }}</td>
                    <td class="py-3 px-4 text-blue-600 font-medium">{{ $trx->no_bukti }}</td>
                    <td class="py-3 px-4 text-gray-600">{{ $trx->uraian }}</td>
                    <td class="py-3 px-4 text-right text-green-600 font-medium">
                        {{ $trx->pemasukan > 0 ? 'Rp ' . number_format($trx->pemasukan, 0, ',', '.') : '-' }}
                    </td>
                    <td class="py-3 px-4 text-right text-red-600 font-medium">
                        {{ $trx->pengeluaran > 0 ? 'Rp ' . number_format($trx->pengeluaran, 0, ',', '.') : '-' }}
                    </td>
                    <td class="py-3 px-4 text-right font-bold text-gray-800">
                        Rp {{ number_format($trx->saldo, 0, ',', '.') }}
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-6 text-gray-500">
                        Belum ada transaksi di periode ini. Silakan klik "+ Tambah Transaksi".
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection