@extends('layouts.unit')

@section('content')
    <div class="mb-6 max-w-lg mx-auto">
        <h2 class="text-2xl font-bold text-primary">Buat Periode Baru</h2>
        <p class="text-slate-500 text-sm mt-1">Pilih bulan dan tahun untuk mulai mencatat transaksi keuangan.</p>
    </div>

    <div class="card p-8 max-w-lg mx-auto">
        <form action="/unit/pencatatan" method="POST" class="space-y-5">
            @csrf
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Bulan</label>
                <select name="bulan" required class="input bg-white">
                    <option value="">-- Pilih Bulan --</option>
                    @foreach(['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'] as $bulan)
                        <option value="{{ $bulan }}" {{ old('bulan') == $bulan ? 'selected' : '' }}>{{ $bulan }}</option>
                    @endforeach
                </select>
                @error('bulan') <span class="text-coral text-xs mt-1 block">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Tahun</label>
                <input type="number" name="tahun" value="{{ old('tahun', date('Y')) }}" required class="input">
                @error('tahun') <span class="text-coral text-xs mt-1 block">{{ $message }}</span> @enderror
            </div>

            <div class="pt-4 border-t border-outline-variant flex justify-end space-x-3">
                <a href="/unit/pencatatan" class="btn btn-outline">Batal</a>
                <button type="submit" class="btn btn-primary">Simpan Periode</button>
            </div>
        </form>
    </div>
@endsection