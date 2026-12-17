@extends('layouts.unit')

@section('content')
    <div class="mb-6 max-w-2xl mx-auto">
        <h2 class="text-2xl font-bold text-primary">Edit Transaksi</h2>
        <p class="text-slate-500 text-sm mt-1">Periode: <span class="font-bold text-secondary">{{ $periode->bulan }} {{ $periode->tahun }}</span></p>
    </div>

    <div class="card p-8 max-w-2xl mx-auto">
        <form action="/unit/pencatatan/{{ $periode->id_periode }}/update-transaksi/{{ $transaksi->id_keuangan }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Tanggal Transaksi</label>
                    <input type="date" name="tanggal" value="{{ $transaksi->tanggal }}" required class="input">
                    @error('tanggal') <span class="text-coral text-xs mt-1 block">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Nomor Bukti</label>
                    <input type="text" name="no_bukti" value="{{ $transaksi->no_bukti }}" required class="input">
                    @error('no_bukti') <span class="text-coral text-xs mt-1 block">{{ $message }}</span> @enderror
                </div>
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Uraian Transaksi</label>
                <input type="text" name="uraian" value="{{ $transaksi->uraian }}" required class="input">
                @error('uraian') <span class="text-coral text-xs mt-1 block">{{ $message }}</span> @enderror
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Jenis Transaksi</label>
                    <select name="jenis_transaksi" required class="input bg-white">
                        <option value="Pemasukan" {{ $transaksi->pemasukan > 0 ? 'selected' : '' }}>Pemasukan</option>
                        <option value="Pengeluaran" {{ $transaksi->pengeluaran > 0 ? 'selected' : '' }}>Pengeluaran</option>
                    </select>
                    @error('jenis_transaksi') <span class="text-coral text-xs mt-1 block">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Nominal (Rp)</label>
                    <input type="number" name="nominal" value="{{ $transaksi->pemasukan > 0 ? $transaksi->pemasukan : $transaksi->pengeluaran }}" required min="1" class="input num-tabular">
                    @error('nominal') <span class="text-coral text-xs mt-1 block">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="pt-4 border-t border-outline-variant flex justify-end space-x-3">
                <a href="/unit/pencatatan/{{ $periode->id_periode }}" class="btn btn-outline">Batal</a>
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            </div>
        </form>
    </div>
@endsection