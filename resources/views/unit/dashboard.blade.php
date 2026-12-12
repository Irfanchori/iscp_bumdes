@extends('layouts.unit')

@section('content')
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Selamat Datang, {{ Auth::guard('unit')->user()->nama_unit_usaha }}!</h2>
        <p class="text-gray-500 text-sm">Ini adalah halaman dashboard pencatatan keuangan unit usaha Anda.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
        <!-- Card Status Verifikasi -->
        <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-100 flex justify-between items-center">
            <div>
                <p class="text-sm text-gray-500 font-medium">STATUS LAPORAN BULAN INI</p>
                <h3 class="text-2xl font-bold text-gray-800 mt-2">Belum Ada Data</h3>
            </div>
            <div class="text-3xl">📊</div>
        </div>

        <!-- Card Total Transaksi -->
        <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-100 flex justify-between items-center">
            <div>
                <p class="text-sm text-gray-500 font-medium">TOTAL TRANSAKSI DICATAT</p>
                <h3 class="text-3xl font-bold text-gray-800 mt-2">0 Transaksi</h3>
            </div>
            <div class="text-3xl">💵</div>
        </div>
    </div>
@endsection