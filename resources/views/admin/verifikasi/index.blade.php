@extends('layouts.admin')

@section('content')
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Verifikasi Keuangan</h2>
        <p class="text-gray-500 text-sm">Menampilkan aktivitas pencatatan keuangan yang sedang menunggu verifikasi admin.</p>
    </div>

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white rounded-lg shadow-sm border border-gray-100 p-6">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-gray-200 text-sm text-gray-500 bg-gray-50">
                    <th class="py-3 px-4 font-medium">TANGGAL PENGAJUAN</th>
                    <th class="py-3 px-4 font-medium">UNIT USAHA</th>
                    <th class="py-3 px-4 font-medium">PERIODE</th>
                    <th class="py-3 px-4 font-medium">STATUS VERIFIKASI</th>
                    <th class="py-3 px-4 font-medium text-center">AKSI</th>
                </tr>
            </thead>
            <tbody>
                @forelse($verifikasis as $v)
                <tr class="border-b border-gray-100 hover:bg-gray-50">
                    <td class="py-3 px-4 text-sm text-gray-600">{{ \Carbon\Carbon::parse($v->periode->tanggal_pengajuan)->format('d-m-Y') }}</td>
                    <td class="py-3 px-4 text-sm font-bold text-gray-800">{{ $v->periode->unitUsaha->nama_unit_usaha }}</td>
                    <td class="py-3 px-4 text-sm text-gray-600">{{ $v->periode->bulan }} {{ $v->periode->tahun }}</td>
                    <td class="py-3 px-4 text-sm">
                        <span class="bg-yellow-100 text-yellow-700 px-2 py-1 rounded text-xs font-semibold">Menunggu</span>
                    </td>
                    <td class="py-3 px-4 text-sm text-center">
                        <a href="/admin/verifikasi/{{ $v->id_verifikasi }}/show" class="text-blue-600 hover:underline font-medium text-sm">Lihat Semua Data</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center py-6 text-gray-500">Tidak ada data yang menunggu verifikasi.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection