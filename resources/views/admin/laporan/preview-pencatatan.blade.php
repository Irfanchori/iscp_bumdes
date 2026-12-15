@extends('layouts.admin')

@section('content')
    <div class="mb-6 flex justify-between items-center max-w-4xl mx-auto">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Preview Laporan Pencatatan Keuangan</h2>
            <p class="text-gray-500 text-sm">Pratinjau dokumen sebelum dicetak atau diunduh.</p>
        </div>
    </div>

    <!-- Kertas Pratinjau -->
    <div class="bg-white p-10 rounded-xl shadow-md border border-gray-200 max-w-4xl mx-auto">
        
        <!-- KOP SURAT RESMI DENGAN LOGO -->
        <div class="flex items-center gap-5 border-b-4 border-double border-gray-800 pb-4 mb-6">
            <img src="{{ asset('images/logo-bumdes.png') }}" alt="Logo BUMDes" class="h-20 w-auto object-contain">
            <div class="flex-1 text-center">
                <h1 class="text-2xl font-extrabold text-gray-900 tracking-wide">BUMDes SAMBIMULYO</h1>
                <p class="text-xs text-gray-700 mt-1">
                    Jl. Candi Ijo, Gn. Sari, Sambirejo, Kec. Prambanan, Kabupaten Sleman, Daerah Istimewa Yogyakarta 55572
                </p>
                <p class="text-xs text-gray-700 mt-0.5">
                    No. Tlp: (0274) 487-711 | email: bumdessambimulyo@gmail.com
                </p>
            </div>
        </div>

        <h2 class="text-center text-lg font-bold text-gray-900 underline mb-6 tracking-wide">
            LAPORAN PENCATATAN KEUANGAN
        </h2>

        <!-- Metadata -->
        <div class="grid grid-cols-2 gap-2 text-sm text-gray-800 mb-6">
            <div>
                <p><span class="font-semibold inline-block w-32">Unit Usaha</span> : {{ $verifikasi->periode->unitUsaha->nama_unit_usaha }}</p>
                <p><span class="font-semibold inline-block w-32">Periode</span> : {{ $verifikasi->periode->bulan }} {{ $verifikasi->periode->tahun }}</p>
            </div>
            <div>
                <p><span class="font-semibold inline-block w-32">Status Dokumen</span> : {{ $verifikasi->status_verifikasi }}</p>
                <p><span class="font-semibold inline-block w-32">Tanggal Cetak</span> : {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}</p>
            </div>
        </div>

        <!-- Tabel Transaksi -->
        <div class="overflow-x-auto">
            <table class="w-full border-collapse border border-gray-800 text-sm">
                <thead>
                    <tr class="bg-gray-100 text-gray-800">
                        <th class="border border-gray-800 py-2 px-3 text-center w-12">No</th>
                        <th class="border border-gray-800 py-2 px-3 text-center">Tanggal</th>
                        <th class="border border-gray-800 py-2 px-3 text-center">Nomor Bukti</th>
                        <th class="border border-gray-800 py-2 px-3 text-left">Uraian</th>
                        <th class="border border-gray-800 py-2 px-3 text-right">Pemasukan</th>
                        <th class="border border-gray-800 py-2 px-3 text-right">Pengeluaran</th>
                        <th class="border border-gray-800 py-2 px-3 text-right">Saldo</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transaksis as $idx => $trx)
                    <tr class="text-gray-800">
                        <td class="border border-gray-800 py-2 px-3 text-center">{{ $idx + 1 }}</td>
                        <td class="border border-gray-800 py-2 px-3 text-center">{{ \Carbon\Carbon::parse($trx->tanggal)->format('d-m-Y') }}</td>
                        <td class="border border-gray-800 py-2 px-3 text-center">{{ $trx->no_bukti }}</td>
                        <td class="border border-gray-800 py-2 px-3">{{ $trx->uraian }}</td>
                        <td class="border border-gray-800 py-2 px-3 text-right">{{ $trx->pemasukan > 0 ? 'Rp ' . number_format($trx->pemasukan, 0, ',', '.') : '-' }}</td>
                        <td class="border border-gray-800 py-2 px-3 text-right">{{ $trx->pengeluaran > 0 ? 'Rp ' . number_format($trx->pengeluaran, 0, ',', '.') : '-' }}</td>
                        <td class="border border-gray-800 py-2 px-3 text-right font-semibold">Rp {{ number_format($trx->saldo, 0, ',', '.') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="border border-gray-800 py-4 text-center text-gray-500">Tidak ada data transaksi.</td>
                    </tr>
                    @endforelse
                </tbody>
                <tfoot>
                    <tr class="bg-gray-100 font-bold text-gray-900">
                        <td colspan="4" class="border border-gray-800 py-2.5 px-3 text-center">TOTAL</td>
                        <td class="border border-gray-800 py-2.5 px-3 text-right">Rp {{ number_format($totalPemasukan, 0, ',', '.') }}</td>
                        <td class="border border-gray-800 py-2.5 px-3 text-right">Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}</td>
                        <td class="border border-gray-800 py-2.5 px-3 text-right">Rp {{ number_format($totalPemasukan - $totalPengeluaran, 0, ',', '.') }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <!-- Blok Tanda Tangan Verifikator -->
        <div class="mt-10 flex justify-end">
            <div class="text-center text-sm text-gray-800 w-64">
                <p>Yogyakarta, {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}</p>
                <p class="mt-1">Verifikator,</p>
                <div class="h-20"></div>
                <p class="font-bold underline">Sugi Muslimah, S.Pd</p>
            </div>
        </div>

        <!-- Tombol Aksi Bawah -->
        <div class="mt-8 pt-4 border-t border-gray-200 flex justify-between items-center">
            <a href="/admin/laporan-pencatatan" class="inline-flex items-center gap-1.5 px-4 py-2 border border-red-400 text-red-600 hover:bg-red-50 rounded-md text-xs font-semibold transition cursor-pointer">
                ← Kembali
            </a>
            <a href="/admin/laporan-pencatatan/{{ $verifikasi->id_verifikasi }}/cetak" target="_blank" 
               class="inline-flex items-center gap-2 bg-green-600 hover:bg-green-700 text-white px-5 py-2 rounded-md text-xs font-semibold transition shadow-sm cursor-pointer">
                <span>🖨️</span> Cetak PDF
            </a>
        </div>
    </div>
@endsection