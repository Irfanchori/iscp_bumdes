@extends('layouts.unit')

@section('content')
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Edit Transaksi</h2>
        <p class="text-gray-500 text-sm">Periode: <span class="font-bold text-blue-700">{{ $periode->bulan }} {{ $periode->tahun }}</span></p>
    </div>

    <div class="bg-white rounded-lg shadow-sm border border-gray-100 p-8 max-w-2xl">
        <form action="/unit/pencatatan/{{ $periode->id_periode }}/update-transaksi/{{ $transaksi->id_keuangan }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')
            
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Transaksi</label>
                    <input type="date" name="tanggal" value="{{ $transaksi->tanggal }}" required
                        class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    @error('tanggal') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nomor Bukti</label>
                    <input type="text" name="no_bukti" value="{{ $transaksi->no_bukti }}" required
                        class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    @error('no_bukti') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Uraian Transaksi</label>
                <input type="text" name="uraian" value="{{ $transaksi->uraian }}" required
                    class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                @error('uraian') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Jenis Transaksi</label>
                    <select name="jenis_transaksi" required class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 bg-white">
                        <option value="Pemasukan" {{ $transaksi->pemasukan > 0 ? 'selected' : '' }}>Pemasukan</option>
                        <option value="Pengeluaran" {{ $transaksi->pengeluaran > 0 ? 'selected' : '' }}>Pengeluaran</option>
                    </select>
                    @error('jenis_transaksi') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nominal (Rp)</label>
                    <!-- Ambil nilai nominal, apakah dari pemasukan atau pengeluaran -->
                    <input type="number" name="nominal" value="{{ $transaksi->pemasukan > 0 ? $transaksi->pemasukan : $transaksi->pengeluaran }}" required min="1"
                        class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    @error('nominal') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="pt-4 border-t border-gray-100 flex justify-end space-x-3">
                <a href="/unit/pencatatan/{{ $periode->id_periode }}" class="px-4 py-2 border border-gray-300 text-gray-700 rounded-md hover:bg-gray-50 transition">Batal</a>
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition cursor-pointer">Simpan Perubahan</button>
            </div>
        </form>
    </div>
@endsection