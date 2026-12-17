@extends('layouts.unit')

@section('content')
    <!-- Judul & Sapaan -->
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-primary">Selamat Datang, {{ $unit->nama_unit_usaha }}!</h2>
        <p class="text-slate-500 text-sm mt-1">Ini adalah halaman dashboard pencatatan keuangan unit usaha Anda.</p>
    </div>

    <!-- Banner Identitas Unit Usaha -->
    <div class="card p-5 mb-6 flex items-center gap-4">
        <div class="w-12 h-12 rounded-xl bg-secondary-container text-secondary flex items-center justify-center text-2xl">
            🏢
        </div>
        <div>
            <h3 class="text-base font-bold text-primary">Nama Unit Usaha: {{ $unit->nama_unit_usaha }}</h3>
            <p class="text-xs text-slate-500 mt-1">📍 Alamat: {{ $unit->alamat_unit_usaha }}</p>
        </div>
    </div>

    <!-- 4 Kartu Ringkasan Realtime -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
        
        <!-- Status Laporan Bulan Ini -->
        <div class="card p-5 flex justify-between items-center">
            <div>
                <p class="text-[11px] font-semibold text-outline uppercase tracking-[0.4px]">Status Laporan {{ $bulanIni }}</p>
                <div class="mt-2.5">
                    @if($statusLaporan === 'Disetujui')
                        <span class="badge badge-success"><span>●</span> Disetujui</span>
                    @elseif($statusLaporan === 'Ditolak')
                        <span class="badge badge-danger"><span>●</span> Ditolak</span>
                    @elseif($statusLaporan === 'Menunggu Verifikasi')
                        <span class="badge badge-warning"><span>●</span> Menunggu</span>
                    @else
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-surface-container text-slate-500">
                            <span>●</span> {{ $statusLaporan }}
                        </span>
                    @endif
                </div>
            </div>
            <div class="w-11 h-11 rounded-xl bg-surface-container flex items-center justify-center text-xl">📊</div>
        </div>

        <!-- Total Transaksi Dicatat -->
        <div class="card p-5 flex justify-between items-center">
            <div>
                <p class="text-[11px] font-semibold text-outline uppercase tracking-[0.4px]">Total Transaksi Dicatat</p>
                <h3 class="text-2xl font-bold text-primary mt-2 num-tabular">{{ $totalTransaksi }} <span class="text-xs font-semibold text-slate-500">Transaksi</span></h3>
            </div>
            <div class="w-11 h-11 rounded-xl bg-secondary-container text-secondary flex items-center justify-center text-xl">💵</div>
        </div>

        <!-- Total Pendapatan Bulan Berjalan -->
        <div class="card p-5 flex justify-between items-center">
            <div>
                <p class="text-[11px] font-semibold text-outline uppercase tracking-[0.4px]">Total Pendapatan ({{ $bulanIni }})</p>
                <h3 class="text-xl font-bold text-emerald mt-2 num-tabular">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</h3>
            </div>
            <div class="w-11 h-11 rounded-xl bg-emerald-container text-emerald flex items-center justify-center text-xl">📈</div>
        </div>

        <!-- Total Pengeluaran Bulan Berjalan -->
        <div class="card p-5 flex justify-between items-center">
            <div>
                <p class="text-[11px] font-semibold text-outline uppercase tracking-[0.4px]">Total Pengeluaran ({{ $bulanIni }})</p>
                <h3 class="text-xl font-bold text-coral mt-2 num-tabular">Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}</h3>
            </div>
            <div class="w-11 h-11 rounded-xl bg-coral-container text-coral flex items-center justify-center text-xl">📉</div>
        </div>
    </div>

    <!-- Tabel Transaksi / Periode Terbaru -->
    <div class="card p-6">
        <div class="flex justify-between items-center mb-4">
            <div>
                <h3 class="text-lg font-bold text-primary">Transaksi Terbaru</h3>
                <p class="text-xs text-slate-500 mt-0.5">Tiga periode pencatatan terbaru unit usaha Anda.</p>
            </div>
            <a href="/unit/pencatatan" class="text-sm font-semibold text-secondary hover:text-primary transition duration-150">
                Lihat Semua →
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-outline-variant text-[11px] text-outline uppercase tracking-[0.4px] bg-surface-container-low">
                        <th class="py-3 px-4 font-semibold">Periode</th>
                        <th class="py-3 px-4 font-semibold text-center">Status Verifikasi</th>
                        <th class="py-3 px-4 font-semibold text-center w-28">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transaksiTerbaru as $item)
                    <tr class="border-b border-outline-variant hover:bg-surface-container-low transition duration-150 text-sm">
                        <td class="py-3.5 px-4 font-bold text-slate-800">{{ $item->bulan }} {{ $item->tahun }}</td>
                        <td class="py-3.5 px-4 text-center">
                            @php
                                $st = $item->verifikasi->status_verifikasi ?? 'Menunggu';
                            @endphp
                            @if($st === 'Disetujui')
                                <span class="badge badge-success"><span>●</span> Disetujui</span>
                            @elseif($st === 'Ditolak')
                                <span class="badge badge-danger"><span>●</span> Ditolak</span>
                            @else
                                <span class="badge badge-warning"><span>●</span> Menunggu</span>
                            @endif
                        </td>
                        <td class="py-3.5 px-4 text-center">
                            <a href="/unit/pencatatan/{{ $item->id_periode }}" 
                               class="btn btn-outline !py-1.5 !px-3 !text-xs !font-semibold">
                                Detail
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" class="text-center py-6 text-slate-500 text-sm">
                            Belum ada data periode atau transaksi. Silakan mulai melalui menu <a href="/unit/pencatatan" class="text-secondary underline font-semibold">Input Data Keuangan</a>.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4 pt-3 border-t border-outline-variant flex items-center gap-2 text-xs text-slate-500">
            <span class="text-secondary font-semibold">ℹ️</span>
            <span>Status verifikasi digunakan untuk mengetahui hasil pemeriksaan data keuangan.</span>
        </div>
    </div>
@endsection