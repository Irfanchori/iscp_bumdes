@extends('layouts.admin')

@section('content')
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Detail Pencatatan Keuangan</h2>
        <p class="text-gray-500 text-sm">
            Menampilkan rincian pencatatan keuangan Unit Usaha <span class="font-semibold text-gray-700">{{ $periode->unitUsaha->nama_unit_usaha }}</span> 
            pada Periode <span class="font-semibold text-gray-700">{{ $periode->bulan }} {{ $periode->tahun }}</span>.
        </p>
    </div>

    <!-- Summary Card Atas -->
    <div class="bg-white p-5 rounded-lg shadow-sm border border-gray-100 mb-6 grid grid-cols-1 md:grid-cols-3 gap-4">
        <div>
            <p class="text-xs text-gray-500 uppercase font-semibold">Unit Usaha</p>
            <p class="text-base font-bold text-gray-800 mt-1">{{ $periode->unitUsaha->nama_unit_usaha }}</p>
        </div>
        <div>
            <p class="text-xs text-gray-500 uppercase font-semibold">Periode</p>
            <p class="text-base font-bold text-gray-800 mt-1">📅 {{ $periode->bulan }} {{ $periode->tahun }}</p>
        </div>
        <div>
            <p class="text-xs text-gray-500 uppercase font-semibold">Status Verifikasi</p>
            <div class="mt-1.5">
                @if($periode->verifikasi && $periode->verifikasi->status_verifikasi == 'Disetujui')
                    <span class="inline-flex items-center gap-1 bg-green-100 text-green-700 px-2.5 py-1 rounded-full text-xs font-semibold">✔ Disetujui</span>
                @elseif($periode->verifikasi && $periode->verifikasi->status_verifikasi == 'Ditolak')
                    <span class="inline-flex items-center gap-1 bg-red-100 text-red-700 px-2.5 py-1 rounded-full text-xs font-semibold">✖ Ditolak</span>
                @else
                    <span class="inline-flex items-center gap-1 bg-yellow-100 text-yellow-700 px-2.5 py-1 rounded-full text-xs font-semibold">⏳ Menunggu</span>
                @endif
            </div>
        </div>
    </div>

    <!-- Tabel Rincian Transaksi -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-100 p-6">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-gray-200 text-xs text-gray-500 bg-gray-50 uppercase">
                        <th class="py-3 px-4 font-semibold">Tanggal</th>
                        <th class="py-3 px-4 font-semibold">Nomor Bukti</th>
                        <th class="py-3 px-4 font-semibold">Uraian</th>
                        <th class="py-3 px-4 font-semibold text-right">Pemasukan</th>
                        <th class="py-3 px-4 font-semibold text-right">Pengeluaran</th>
                        <th class="py-3 px-4 font-semibold text-right">Saldo</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transaksis as $trx)
                    <tr class="border-b border-gray-100 hover:bg-gray-50 text-sm">
                        <td class="py-3 px-4 text-gray-800">{{ \Carbon\Carbon::parse($trx->tanggal)->format('d-m-Y') }}</td>
                        <td class="py-3 px-4 text-blue-600 font-semibold">{{ $trx->no_bukti }}</td>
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
                        <td colspan="6" class="text-center py-6 text-gray-500">Belum ada transaksi pada periode ini.</td>
                    </tr>
                    @endforelse
                </tbody>
                <tfoot>
                    <tr class="bg-gray-50 font-bold text-sm border-t-2 border-gray-200">
                        <td colspan="3" class="py-3.5 px-4 text-right text-gray-700">TOTAL</td>
                        <td class="py-3.5 px-4 text-right text-blue-700">Rp {{ number_format($totalPemasukan, 0, ',', '.') }}</td>
                        <td class="py-3.5 px-4 text-right text-red-600">Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}</td>
                        <td class="py-3.5 px-4 text-right text-green-700">Rp {{ number_format($totalPemasukan - $totalPengeluaran, 0, ',', '.') }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <div class="mt-5">
            <a href="/admin/pencatatan/unit/{{ $periode->id_unit_usaha }}" 
               class="inline-flex items-center gap-1.5 px-4 py-2 border border-red-400 text-red-600 hover:bg-red-50 rounded-md text-xs font-semibold transition cursor-pointer">
                ← Kembali
            </a>
        </div>
    </div>
@endsection