@extends('layouts.unit')

@section('content')
    <!-- Judul & Sapaan -->
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Selamat Datang, {{ $unit->nama_unit_usaha }}!</h2>
        <p class="text-gray-500 text-sm">Ini adalah halaman dashboard pencatatan keuangan unit usaha Anda.</p>
    </div>

    <!-- Banner Identitas Unit Usaha -->
    <div class="bg-white p-5 rounded-lg shadow-sm border border-gray-100 mb-6 flex items-center gap-4">
        <div class="w-12 h-12 rounded-lg bg-green-50 text-green-700 flex items-center justify-center text-2xl font-bold">
            🏢
        </div>
        <div>
            <h3 class="text-base font-bold text-gray-800">Nama Unit Usaha: {{ $unit->nama_unit_usaha }}</h3>
            <p class="text-xs text-gray-500 mt-1">📍 Alamat: {{ $unit->alamat_unit_usaha }}</p>
        </div>
    </div>

    <!-- 4 Kartu Ringkasan Realtime -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
        
        <!-- Status Laporan Bulan Ini -->
        <div class="bg-white p-5 rounded-lg shadow-sm border border-gray-100 flex justify-between items-center">
            <div>
                <p class="text-xs text-gray-500 font-medium uppercase">Status Laporan {{ $bulanIni }}</p>
                <span class="inline-block mt-2 px-2.5 py-1 rounded-full text-xs font-semibold {{ $statusBadge }}">
                    {{ $statusLaporan }}
                </span>
            </div>
            <div class="text-2xl">📊</div>
        </div>

        <!-- Total Transaksi Dicatat -->
        <div class="bg-white p-5 rounded-lg shadow-sm border border-gray-100 flex justify-between items-center">
            <div>
                <p class="text-xs text-gray-500 font-medium uppercase">Total Transaksi Dicatat</p>
                <h3 class="text-2xl font-bold text-gray-800 mt-2">{{ $totalTransaksi }} <span class="text-sm font-normal text-gray-500">Transaksi</span></h3>
            </div>
            <div class="text-2xl">💵</div>
        </div>

        <!-- Total Pendapatan Bulan Berjalan -->
        <div class="bg-white p-5 rounded-lg shadow-sm border border-gray-100 flex justify-between items-center">
            <div>
                <p class="text-xs text-gray-500 font-medium uppercase">Total Pendapatan ({{ $bulanIni }})</p>
                <h3 class="text-xl font-bold text-green-700 mt-2">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</h3>
            </div>
            <div class="text-2xl text-green-600">📈</div>
        </div>

        <!-- Total Pengeluaran Bulan Berjalan -->
        <div class="bg-white p-5 rounded-lg shadow-sm border border-gray-100 flex justify-between items-center">
            <div>
                <p class="text-xs text-gray-500 font-medium uppercase">Total Pengeluaran ({{ $bulanIni }})</p>
                <h3 class="text-xl font-bold text-red-600 mt-2">Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}</h3>
            </div>
            <div class="text-2xl text-red-500">📉</div>
        </div>
    </div>

    <!-- Tabel Transaksi / Periode Terbaru -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-100 p-6">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-lg font-bold text-gray-800">Transaksi Terbaru</h3>
            <a href="/unit/pencatatan" class="text-sm font-semibold text-green-700 hover:text-green-900 hover:underline">
                Lihat Semua →
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-gray-200 text-xs text-gray-500 bg-gray-50 uppercase">
                        <th class="py-3 px-4 font-semibold">Periode</th>
                        <th class="py-3 px-4 font-semibold text-center">Status Verifikasi</th>
                        <th class="py-3 px-4 font-semibold text-center w-28">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transaksiTerbaru as $item)
                    <tr class="border-b border-gray-100 hover:bg-gray-50 text-sm">
                        <td class="py-3.5 px-4 font-bold text-gray-800">{{ $item->bulan }} {{ $item->tahun }}</td>
                        <td class="py-3.5 px-4 text-center">
                            @php
                                $st = $item->verifikasi->status_verifikasi ?? 'Menunggu';
                            @endphp
                            @if($st === 'Disetujui')
                                <span class="inline-flex items-center gap-1 bg-green-100 text-green-700 px-2.5 py-1 rounded-full text-xs font-semibold">✔ Disetujui</span>
                            @elseif($st === 'Ditolak')
                                <span class="inline-flex items-center gap-1 bg-red-100 text-red-700 px-2.5 py-1 rounded-full text-xs font-semibold">✖ Ditolak</span>
                            @else
                                <span class="inline-flex items-center gap-1 bg-yellow-100 text-yellow-700 px-2.5 py-1 rounded-full text-xs font-semibold">⏳ Menunggu</span>
                            @endif
                        </td>
                        <td class="py-3.5 px-4 text-center">
                            <a href="/unit/pencatatan/{{ $item->id_periode }}" 
                               class="inline-flex items-center justify-center px-3 py-1.5 border border-green-600 text-green-700 hover:bg-green-50 rounded-md text-xs font-semibold transition cursor-pointer">
                                Detail
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" class="text-center py-6 text-gray-500 text-sm">
                            Belum ada data periode atau transaksi. Silakan mulai melalui menu <a href="/unit/pencatatan" class="text-green-700 underline font-semibold">Input Data Keuangan</a>.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4 pt-3 border-t border-gray-100 flex items-center gap-2 text-xs text-gray-500">
            <span>ℹ️</span>
            <span>Status verifikasi digunakan untuk mengetahui hasil pemeriksaan data keuangan.</span>
        </div>
    </div>
@endsection