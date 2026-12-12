@extends('layouts.admin')

@section('content')
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Dashboard Admin</h2>
        <p class="text-gray-500 text-sm">Ringkasan Sistem Informasi Pencatatan dan Verifikasi Keuangan BUMDes.</p>
    </div>

    <!-- Statistik Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-100 flex justify-between items-center">
            <div>
                <p class="text-sm text-gray-500 font-medium">TOTAL UNIT USAHA</p>
                <h3 class="text-3xl font-bold text-gray-800 mt-2">7 Unit</h3>
            </div>
            <div class="text-3xl">🏢</div>
        </div>

        <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-100 flex justify-between items-center">
            <div>
                <p class="text-sm text-gray-500 font-medium">TOTAL DATA KEUANGAN</p>
                <h3 class="text-3xl font-bold text-gray-800 mt-2">0 Data</h3>
            </div>
            <div class="text-3xl">💵</div>
        </div>

        <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-100 flex justify-between items-center">
            <div>
                <p class="text-sm text-gray-500 font-medium">VERIFIKASI MENUNGGU</p>
                <h3 class="text-3xl font-bold text-gray-800 mt-2">0 Data</h3>
            </div>
            <div class="text-3xl">⏳</div>
        </div>
    </div>

    <!-- Tabel Aktivitas -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-100 p-6">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-lg font-bold text-gray-800">Aktivitas Terkini</h3>
            <a href="#" class="text-sm text-blue-600 hover:underline">Lihat Semua</a>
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
                <tr class="border-b border-gray-100">
                    <td class="py-4 text-sm text-gray-600">-</td>
                    <td class="py-4 text-sm font-medium text-gray-800">Belum ada aktivitas</td>
                    <td class="py-4 text-sm text-gray-600">-</td>
                    <td class="py-4 text-sm text-gray-600">-</td>
                </tr>
            </tbody>
        </table>
    </div>
@endsection