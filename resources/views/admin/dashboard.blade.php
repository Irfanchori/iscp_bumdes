@extends('layouts.admin')

@section('content')
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Dashboard Admin</h2>
        <p class="text-gray-500 text-sm">Ringkasan Sistem Informasi Pencatatan dan Verifikasi Keuangan BUMDes.</p>
    </div>

    <!-- Statistik Cards (Interaktif & Clickable) -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        
        <!-- Card 1: Total Unit Usaha -> ke Data Unit Usaha -->
        <a href="/admin/data-unit" 
           class="bg-white p-6 rounded-lg shadow-sm border border-gray-100 hover:border-green-300 hover:shadow-md transition-all duration-200 flex justify-between items-center cursor-pointer group">
            <div>
                <p class="text-sm text-gray-500 font-medium group-hover:text-green-700 transition">TOTAL UNIT USAHA</p>
                <h3 class="text-3xl font-bold text-gray-800 mt-2">{{ $totalUnit }} Unit</h3>
            </div>
            <div class="text-3xl bg-slate-50 p-3 rounded-lg group-hover:bg-green-50 transition">🏢</div>
        </a>

        <!-- Card 2: Total Data Keuangan -> ke Pencatatan Keuangan -->
        <a href="/admin/pencatatan" 
           class="bg-white p-6 rounded-lg shadow-sm border border-gray-100 hover:border-green-300 hover:shadow-md transition-all duration-200 flex justify-between items-center cursor-pointer group">
            <div>
                <p class="text-sm text-gray-500 font-medium group-hover:text-green-700 transition">TOTAL DATA KEUANGAN</p>
                <h3 class="text-3xl font-bold text-gray-800 mt-2">{{ $totalKeuangan }} Data</h3>
            </div>
            <div class="text-3xl bg-slate-50 p-3 rounded-lg group-hover:bg-green-50 transition">💵</div>
        </a>

        <!-- Card 3: Verifikasi Menunggu -> ke Verifikasi Keuangan -->
        <a href="/admin/verifikasi" 
           class="bg-white p-6 rounded-lg shadow-sm border border-gray-100 hover:border-orange-300 hover:shadow-md transition-all duration-200 flex justify-between items-center cursor-pointer group">
            <div>
                <p class="text-sm text-gray-500 font-medium group-hover:text-orange-600 transition">VERIFIKASI MENUNGGU</p>
                <h3 class="text-3xl font-bold text-orange-600 mt-2">{{ $verifikasiMenunggu }} Data</h3>
            </div>
            <div class="text-3xl bg-slate-50 p-3 rounded-lg group-hover:bg-orange-50 transition">⏳</div>
        </a>
    </div>

    <!-- Tabel Aktivitas Terkini -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-100 p-6">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-lg font-bold text-gray-800">Aktivitas Terkini</h3>
            <a href="/admin/verifikasi/riwayat" class="text-sm text-green-700 hover:underline font-semibold">Lihat Semua</a>
        </div>
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-gray-200 text-sm text-gray-500">
                    <th class="pb-3 font-medium">TANGGAL</th>
                    <th class="pb-3 font-medium">UNIT USAHA</th>
                    <th class="pb-3 font-medium">AKTIVITAS</th>
                    <th class="pb-3 font-medium">STATUS</th>
                </tr>
            </thead>
            <tbody>
                @forelse($aktivitas as $act)
                <tr class="border-b border-gray-100 hover:bg-gray-50">
                    <td class="py-4 text-sm text-gray-600">
                        {{ $act->tanggal_verifikasi ? \Carbon\Carbon::parse($act->tanggal_verifikasi)->format('d-m-Y') : \Carbon\Carbon::parse($act->created_at)->format('d-m-Y') }}
                    </td>
                    <td class="py-4 text-sm font-medium text-gray-800">{{ $act->periode->unitUsaha->nama_unit_usaha }}</td>
                    <td class="py-4 text-sm text-gray-600">Pencatatan Periode {{ $act->periode->bulan }} {{ $act->periode->tahun }}</td>
                    <td class="py-4 text-sm">
                        @if($act->status_verifikasi == 'Menunggu')
                            <span class="bg-yellow-100 text-yellow-700 px-2 py-1 rounded text-xs font-semibold">Menunggu</span>
                        @elseif($act->status_verifikasi == 'Disetujui')
                            <span class="bg-green-100 text-green-700 px-2 py-1 rounded text-xs font-semibold">Disetujui</span>
                        @elseif($act->status_verifikasi == 'Ditolak')
                            <span class="bg-red-100 text-red-700 px-2 py-1 rounded text-xs font-semibold">Ditolak</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="py-6 text-center text-sm text-gray-500">Belum ada aktivitas terkini.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection