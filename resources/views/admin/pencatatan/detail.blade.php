@extends('layouts.admin')

@section('content')
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-primary">Detail Pencatatan Keuangan</h2>
        <p class="text-slate-500 text-sm mt-1">
            Menampilkan rincian pencatatan keuangan Unit Usaha <span class="font-semibold text-slate-700">{{ $periode->unitUsaha->nama_unit_usaha }}</span>
            pada Periode <span class="font-semibold text-slate-700">{{ $periode->bulan }} {{ $periode->tahun }}</span>.
        </p>
    </div>

    <!-- Summary Card Atas -->
    <div class="card p-5 mb-6 grid grid-cols-1 md:grid-cols-3 gap-4">
        <div>
            <p class="text-[11px] text-outline uppercase font-semibold tracking-[0.4px]">Unit Usaha</p>
            <p class="text-base font-bold text-primary mt-1">{{ $periode->unitUsaha->nama_unit_usaha }}</p>
        </div>
        <div>
            <p class="text-[11px] text-outline uppercase font-semibold tracking-[0.4px]">Periode</p>
            <p class="text-base font-bold text-primary mt-1 inline-flex items-center gap-1.5">
                <x-icon name="calendar" class="w-4 h-4 text-secondary" />
                {{ $periode->bulan }} {{ $periode->tahun }}
            </p>
        </div>
        <div>
            <p class="text-[11px] text-outline uppercase font-semibold tracking-[0.4px]">Status Verifikasi</p>
            <div class="mt-1.5">
                @if($periode->verifikasi && $periode->verifikasi->status_verifikasi == 'Disetujui')
                    <span class="badge badge-success"><span>●</span> Disetujui</span>
                @elseif($periode->verifikasi && $periode->verifikasi->status_verifikasi == 'Ditolak')
                    <span class="badge badge-danger"><span>●</span> Ditolak</span>
                @else
                    <span class="badge badge-warning"><span>●</span> Menunggu</span>
                @endif
            </div>
        </div>
    </div>

    <!-- Tabel Rincian Transaksi -->
    <div class="card p-6">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-outline-variant text-[11px] text-outline uppercase tracking-[0.4px] bg-surface-container-low">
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
                    <tr class="border-b border-outline-variant hover:bg-surface-container-low transition duration-150 text-sm">
                        <td class="py-3 px-4 text-slate-800 num-tabular">{{ \Carbon\Carbon::parse($trx->tanggal)->format('d-m-Y') }}</td>
                        <td class="py-3 px-4 text-secondary font-semibold">{{ $trx->no_bukti }}</td>
                        <td class="py-3 px-4 text-slate-600">{{ $trx->uraian }}</td>
                        <td class="py-3 px-4 text-right text-emerald-text font-medium num-tabular">
                            {{ $trx->pemasukan > 0 ? 'Rp ' . number_format($trx->pemasukan, 0, ',', '.') : '-' }}
                        </td>
                        <td class="py-3 px-4 text-right text-coral-text font-medium num-tabular">
                            {{ $trx->pengeluaran > 0 ? 'Rp ' . number_format($trx->pengeluaran, 0, ',', '.') : '-' }}
                        </td>
                        <td class="py-3 px-4 text-right font-bold text-slate-800 num-tabular">
                            Rp {{ number_format($trx->saldo, 0, ',', '.') }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-6 text-slate-500">Belum ada transaksi pada periode ini.</td>
                    </tr>
                    @endforelse
                </tbody>
                <tfoot>
                    <tr class="bg-surface-container font-bold text-sm border-t-2 border-outline-variant">
                        <td colspan="3" class="py-3.5 px-4 text-right text-slate-700">TOTAL</td>
                        <td class="py-3.5 px-4 text-right text-emerald-text num-tabular">Rp {{ number_format($totalPemasukan, 0, ',', '.') }}</td>
                        <td class="py-3.5 px-4 text-right text-coral-text num-tabular">Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}</td>
                        <td class="py-3.5 px-4 text-right text-primary num-tabular">Rp {{ number_format($totalPemasukan - $totalPengeluaran, 0, ',', '.') }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <div class="mt-5">
            <a href="/admin/pencatatan/unit/{{ $periode->id_unit_usaha }}"
               class="btn btn-outline !border-coral !text-coral hover:!bg-coral-container !py-1.5 !px-3 !text-xs">
                <x-icon name="arrow-left" class="w-3.5 h-3.5" /> Kembali
            </a>
        </div>
    </div>
@endsection