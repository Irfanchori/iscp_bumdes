@extends('layouts.unit')

@section('content')
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Pencatatan Keuangan</h2>
        <p class="text-gray-500 text-sm">Kelola periode dan catatan transaksi keuangan unit usaha Anda.</p>
    </div>

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white rounded-lg shadow-sm border border-gray-100 p-6">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-lg font-bold text-gray-800">Daftar Periode</h3>
            <a href="/unit/pencatatan/create" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md text-sm font-medium transition duration-200">
                + Buat Periode Baru
            </a>
        </div>

        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-gray-200 text-sm text-gray-500 bg-gray-50">
                    <th class="py-3 px-4 font-medium">NO</th>
                    <th class="py-3 px-4 font-medium">PERIODE</th>
                    <th class="py-3 px-4 font-medium">TANGGAL DIBUAT</th>
                    <th class="py-3 px-4 font-medium">STATUS</th>
                    <th class="py-3 px-4 font-medium text-center">AKSI</th>
                </tr>
            </thead>
            <tbody>
                @forelse($periodes as $periode)
                <tr class="border-b border-gray-100 hover:bg-gray-50">
                    <td class="py-3 px-4 text-sm text-gray-600">{{ $loop->iteration }}</td>
                    <td class="py-3 px-4 text-sm font-bold text-gray-800">{{ $periode->bulan }} {{ $periode->tahun }}</td>
                    <td class="py-3 px-4 text-sm text-gray-600">{{ \Carbon\Carbon::parse($periode->tanggal_pengajuan)->format('d-m-Y') }}</td>
                    <td class="py-3 px-4 text-sm">
                        @if($periode->verifikasi && $periode->verifikasi->status_verifikasi == 'Menunggu')
                            <span class="bg-yellow-100 text-yellow-700 px-2 py-1 rounded text-xs font-semibold">Menunggu</span>
                        @elseif($periode->verifikasi && $periode->verifikasi->status_verifikasi == 'Disetujui')
                            <span class="bg-green-100 text-green-700 px-2 py-1 rounded text-xs font-semibold">Disetujui</span>
                        @elseif($periode->verifikasi && $periode->verifikasi->status_verifikasi == 'Ditolak')
                            <span class="bg-red-100 text-red-700 px-2 py-1 rounded text-xs font-semibold">Ditolak</span>
                        @endif
                    </td>
                    <td class="py-3 px-4 text-sm text-center">
                        <!-- Tombol menuju detail transaksi (kita buat di langkah selanjutnya) -->
                        <a href="/unit/pencatatan/{{ $periode->id_periode }}" class="bg-blue-100 text-blue-700 hover:bg-blue-200 px-3 py-1 rounded text-xs font-medium transition cursor-pointer">Lihat Data</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center py-4 text-gray-500">Belum ada periode yang dibuat. Silakan klik "Buat Periode Baru".</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection