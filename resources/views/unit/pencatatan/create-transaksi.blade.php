@extends('layouts.unit')

@section('content')
    <div class="mb-6 max-w-2xl mx-auto">
        <h2 class="text-2xl font-bold text-primary">Tambah Transaksi</h2>
        <p class="text-slate-500 text-sm mt-1">Periode: <span class="font-bold text-secondary">{{ $periode->bulan }} {{ $periode->tahun }}</span></p>
    </div>

    <div class="card p-8 max-w-2xl mx-auto">
        <form action="/unit/pencatatan/{{ $periode->id_periode }}/store-transaksi" method="POST" class="space-y-5">
            @csrf

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Tanggal Transaksi</label>
                    <input type="date" name="tanggal" value="{{ old('tanggal', date('Y-m-d')) }}" required class="input">
                    @error('tanggal') <span class="text-coral text-xs mt-1 block">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Nomor Bukti</label>
                    <input type="text" name="no_bukti" value="{{ old('no_bukti') }}" placeholder="Contoh: TRX001" required class="input">
                    @error('no_bukti') <span class="text-coral text-xs mt-1 block">{{ $message }}</span> @enderror
                </div>
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Uraian Transaksi</label>
                <input type="text" name="uraian" value="{{ old('uraian') }}" placeholder="Contoh: Penjualan Tiket" required class="input">
                @error('uraian') <span class="text-coral text-xs mt-1 block">{{ $message }}</span> @enderror
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Jenis Transaksi</label>
                    <select name="jenis_transaksi" required class="input bg-white">
                        <option value="Pemasukan" {{ old('jenis_transaksi') == 'Pemasukan' ? 'selected' : '' }}>Pemasukan</option>
                        <option value="Pengeluaran" {{ old('jenis_transaksi') == 'Pengeluaran' ? 'selected' : '' }}>Pengeluaran</option>
                    </select>
                    @error('jenis_transaksi') <span class="text-coral text-xs mt-1 block">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Nominal (Rp)</label>
                    <input type="number" name="nominal" value="{{ old('nominal') }}" placeholder="Contoh: 1000000" required min="1" class="input num-tabular">
                    @error('nominal') <span class="text-coral text-xs mt-1 block">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="pt-4 border-t border-outline-variant flex justify-end space-x-3">
                <a href="/unit/pencatatan/{{ $periode->id_periode }}" class="btn btn-outline">Batal</a>
                <button type="submit" class="btn btn-primary">Simpan Transaksi</button>
            </div>
        </form>
    </div>
@endsection