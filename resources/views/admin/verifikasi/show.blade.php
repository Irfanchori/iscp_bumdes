@extends('layouts.admin')

@section('content')
    <div class="mb-6 flex justify-between items-start gap-4">
        <div>
            <h2 class="text-2xl font-bold text-primary">Detail Verifikasi Keuangan</h2>
            <p class="text-slate-500 text-sm mt-1">Menampilkan seluruh data pencatatan keuangan Unit Usaha {{ $verifikasi->periode->unitUsaha->nama_unit_usaha }} untuk dilakukan verifikasi.</p>
        </div>
        <a href="/admin/verifikasi"
           class="btn btn-outline !border-coral !text-coral hover:!bg-coral-container !py-1.5 !px-3 !text-xs shrink-0">
            <x-icon name="arrow-left" class="w-3.5 h-3.5" /> Kembali
        </a>
    </div>

    <!-- Info Periode -->
    <div class="card p-6 mb-6 grid grid-cols-1 md:grid-cols-3 gap-4">
        <div>
            <p class="text-[11px] text-outline uppercase font-semibold tracking-[0.4px]">Unit Usaha</p>
            <p class="text-lg font-bold text-primary">{{ $verifikasi->periode->unitUsaha->nama_unit_usaha }}</p>
        </div>
        <div>
            <p class="text-[11px] text-outline uppercase font-semibold tracking-[0.4px]">Periode</p>
            <p class="text-lg font-bold text-primary">{{ $verifikasi->periode->bulan }} {{ $verifikasi->periode->tahun }}</p>
        </div>
        <div>
            <p class="text-[11px] text-outline uppercase font-semibold tracking-[0.4px]">Tanggal Pengajuan</p>
            <p class="text-lg font-bold text-primary num-tabular">{{ \Carbon\Carbon::parse($verifikasi->periode->tanggal_pengajuan)->format('d-m-Y') }}</p>
        </div>
    </div>

    <!-- Tabel Rincian Transaksi -->
    <div class="card p-6 mb-6">
        <h3 class="text-lg font-bold text-primary mb-4">Rincian Transaksi</h3>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-outline-variant text-[11px] text-outline uppercase tracking-[0.4px] bg-surface-container-low">
                        <th class="py-3 px-4 font-semibold">Tanggal</th>
                        <th class="py-3 px-4 font-semibold">No Bukti</th>
                        <th class="py-3 px-4 font-semibold">Uraian</th>
                        <th class="py-3 px-4 font-semibold text-right">Pemasukan</th>
                        <th class="py-3 px-4 font-semibold text-right">Pengeluaran</th>
                        <th class="py-3 px-4 font-semibold text-right">Saldo</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($transaksis as $trx)
                    <tr class="border-b border-outline-variant hover:bg-surface-container-low transition duration-150 text-sm">
                        <td class="py-3 px-4 text-slate-800 num-tabular">{{ \Carbon\Carbon::parse($trx->tanggal)->format('d-m-Y') }}</td>
                        <td class="py-3 px-4 text-secondary font-semibold">{{ $trx->no_bukti }}</td>
                        <td class="py-3 px-4 text-slate-600">{{ $trx->uraian }}</td>
                        <td class="py-3 px-4 text-right text-emerald-text font-medium num-tabular">{{ $trx->pemasukan > 0 ? 'Rp ' . number_format($trx->pemasukan, 0, ',', '.') : '-' }}</td>
                        <td class="py-3 px-4 text-right text-coral-text font-medium num-tabular">{{ $trx->pengeluaran > 0 ? 'Rp ' . number_format($trx->pengeluaran, 0, ',', '.') : '-' }}</td>
                        <td class="py-3 px-4 text-right font-bold text-slate-800 num-tabular">Rp {{ number_format($trx->saldo, 0, ',', '.') }}</td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr class="bg-surface-container font-bold text-slate-800 border-t-2 border-outline-variant">
                        <td colspan="3" class="py-3 px-4 text-right">TOTAL</td>
                        <td class="py-3 px-4 text-right text-emerald-text num-tabular">Rp {{ number_format($totalPemasukan, 0, ',', '.') }}</td>
                        <td class="py-3 px-4 text-right text-coral-text num-tabular">Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}</td>
                        <td class="py-3 px-4 text-right text-primary num-tabular">Rp {{ number_format($totalPemasukan - $totalPengeluaran, 0, ',', '.') }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

    <!-- Form Tindakan Verifikasi -->
    <div class="card p-6">
        <h3 class="text-lg font-bold text-primary mb-4">Tindakan Verifikasi</h3>
        <form action="/admin/verifikasi/{{ $verifikasi->id_verifikasi }}/process" method="POST">
            @csrf
            <div class="mb-4">
                <label class="block text-sm font-semibold text-slate-700 mb-2">Catatan Verifikasi (Opsional)</label>
                <textarea name="catatan_verifikasi" rows="3" placeholder="Masukkan catatan verifikasi..." class="input"></textarea>
            </div>

            <div class="flex justify-end space-x-3 border-t border-outline-variant pt-4">
                <button type="submit" name="status_verifikasi" value="Ditolak" class="btn btn-destructive">
                    <x-icon name="x-mark" class="w-4 h-4" /> Ditolak
                </button>
                <button type="submit" name="status_verifikasi" value="Disetujui" class="btn btn-primary">
                    <x-icon name="check" class="w-4 h-4" /> Disetujui
                </button>
            </div>
        </form>
    </div>
@endsection