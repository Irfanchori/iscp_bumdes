@extends('layouts.admin')

@section('content')
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-primary">Dashboard Admin</h2>
        <p class="text-slate-500 text-sm mt-1">Ringkasan Sistem Informasi Pencatatan dan Verifikasi Keuangan BUMDes.</p>
    </div>

    <!-- Statistik Cards (Interaktif & Clickable) -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        
        <!-- Card 1: Total Unit Usaha -->
        <a href="/admin/data-unit" 
           class="card card-interactive p-6 flex justify-between items-center group">
            <div>
                <p class="text-[11px] font-semibold text-outline uppercase tracking-[0.4px] group-hover:text-secondary transition">Total Unit Usaha</p>
                <h3 class="text-3xl font-bold text-primary mt-2 num-tabular">{{ $totalUnit }} <span class="text-base font-semibold text-slate-500">Unit</span></h3>
                <p class="text-xs font-medium text-emerald mt-1.5">Semua unit aktif</p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-secondary-container text-secondary flex items-center justify-center text-2xl transition group-hover:scale-105">
                🏢
            </div>
        </a>

        <!-- Card 2: Total Data Keuangan -->
        <a href="/admin/pencatatan" 
           class="card card-interactive p-6 flex justify-between items-center group">
            <div>
                <p class="text-[11px] font-semibold text-outline uppercase tracking-[0.4px] group-hover:text-secondary transition">Total Data Keuangan</p>
                <h3 class="text-3xl font-bold text-primary mt-2 num-tabular">{{ $totalKeuangan }} <span class="text-base font-semibold text-slate-500">Data</span></h3>
                <p class="text-xs font-medium text-secondary mt-1.5">Seluruh transaksi tercatat</p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-secondary-container text-secondary flex items-center justify-center text-2xl transition group-hover:scale-105">
                💵
            </div>
        </a>

        <!-- Card 3: Verifikasi Menunggu -->
        <a href="/admin/verifikasi" 
           class="card card-interactive p-6 flex justify-between items-center group">
            <div>
                <p class="text-[11px] font-semibold text-outline uppercase tracking-[0.4px] group-hover:text-amber transition">Verifikasi Menunggu</p>
                <h3 class="text-3xl font-bold text-amber mt-2 num-tabular">{{ $verifikasiMenunggu }} <span class="text-base font-semibold text-slate-500">Data</span></h3>
                <p class="text-xs font-medium text-amber-text mt-1.5">Perlu ditindaklanjuti</p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-amber-container text-amber flex items-center justify-center text-2xl transition group-hover:scale-105">
                ⏳
            </div>
        </a>
    </div>

    <!-- Tabel Aktivitas Terkini -->
    <div class="card p-6">
        <div class="flex justify-between items-center mb-4">
            <div>
                <h3 class="text-lg font-bold text-primary">Aktivitas Terkini</h3>
                <p class="text-xs text-slate-500 mt-0.5">Riwayat pencatatan dan status verifikasi laporan unit usaha.</p>
            </div>
            <a href="/admin/verifikasi/riwayat" class="text-sm font-semibold text-secondary hover:text-primary transition duration-150">
                Lihat Semua →
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-outline-variant text-[11px] text-outline uppercase tracking-[0.4px] bg-surface-container-low">
                        <th class="py-3 px-4 font-semibold">Tanggal</th>
                        <th class="py-3 px-4 font-semibold">Unit Usaha</th>
                        <th class="py-3 px-4 font-semibold">Aktivitas</th>
                        <th class="py-3 px-4 font-semibold">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($aktivitas as $act)
                    <tr class="border-b border-outline-variant hover:bg-surface-container-low transition duration-150">
                        <td class="py-3.5 px-4 text-sm text-slate-600 num-tabular">
                            {{ $act->tanggal_verifikasi ? \Carbon\Carbon::parse($act->tanggal_verifikasi)->format('d-m-Y') : \Carbon\Carbon::parse($act->created_at)->format('d-m-Y') }}
                        </td>
                        <td class="py-3.5 px-4 text-sm font-semibold text-slate-800">{{ $act->periode->unitUsaha->nama_unit_usaha }}</td>
                        <td class="py-3.5 px-4 text-sm text-slate-600">Pencatatan Periode {{ $act->periode->bulan }} {{ $act->periode->tahun }}</td>
                        <td class="py-3.5 px-4 text-sm">
                            @if($act->status_verifikasi == 'Menunggu')
                                <span class="badge badge-warning"><span>●</span> Menunggu</span>
                            @elseif($act->status_verifikasi == 'Disetujui')
                                <span class="badge badge-success"><span>●</span> Disetujui</span>
                            @elseif($act->status_verifikasi == 'Ditolak')
                                <span class="badge badge-danger"><span>●</span> Ditolak</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="py-6 text-center text-sm text-outline">Belum ada aktivitas terkini.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection