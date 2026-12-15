@extends('layouts.unit')

@section('content')
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Laporan Saya</h2>
        <p class="text-gray-500 text-sm">Arsip laporan pencatatan keuangan unit usaha Anda yang telah disetujui oleh Admin.</p>
    </div>

    @if(session('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-4 text-sm">
            {{ session('error') }}
        </div>
    @endif

    <div class="bg-white rounded-lg shadow-sm border border-gray-100 p-6">
        <!-- Pencarian Lokal -->
        <div class="mb-4 w-full sm:w-80 relative">
            <input type="text" id="searchLaporanUnit" onkeyup="filterTable('searchLaporanUnit', 'tableLaporanUnit')" 
                   placeholder="Cari periode..." 
                   class="w-full bg-gray-50 border border-gray-200 rounded-md pl-9 pr-4 py-2 focus:outline-none focus:ring-2 focus:ring-green-600 focus:border-green-600 text-sm">
            <span class="absolute left-3 top-2.5 text-gray-400 text-sm">🔍</span>
        </div>

        <div class="overflow-x-auto">
            <table id="tableLaporanUnit" class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-gray-200 text-xs text-gray-500 bg-gray-50 uppercase">
                        <th class="py-3 px-4 font-semibold w-12">No</th>
                        <th class="py-3 px-4 font-semibold">Periode</th>
                        <th class="py-3 px-4 font-semibold">Tanggal Verifikasi</th>
                        <th class="py-3 px-4 font-semibold text-right">Total Pemasukan</th>
                        <th class="py-3 px-4 font-semibold text-right">Total Pengeluaran</th>
                        <th class="py-3 px-4 font-semibold text-center">Status</th>
                        <th class="py-3 px-4 font-semibold text-center w-44">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($periodes as $index => $periode)
                    <tr class="border-b border-gray-100 hover:bg-gray-50 text-sm">
                        <td class="py-3.5 px-4 text-gray-600">{{ $index + 1 }}</td>
                        <td class="py-3.5 px-4 font-bold text-gray-800">
                            {{ $periode->bulan }} {{ $periode->tahun }}
                            <span class="block text-xs font-normal text-gray-500">{{ $periode->jumlah_transaksi }} transaksi</span>
                        </td>
                        <td class="py-3.5 px-4 text-gray-600">
                            {{ $periode->verifikasi->tanggal_verifikasi ? \Carbon\Carbon::parse($periode->verifikasi->tanggal_verifikasi)->format('d-m-Y') : '-' }}
                        </td>
                        <td class="py-3.5 px-4 text-right text-green-700 font-semibold">
                            Rp {{ number_format($periode->total_pemasukan, 0, ',', '.') }}
                        </td>
                        <td class="py-3.5 px-4 text-right text-red-600 font-semibold">
                            Rp {{ number_format($periode->total_pengeluaran, 0, ',', '.') }}
                        </td>
                        <td class="py-3.5 px-4 text-center">
                            <span class="inline-flex items-center gap-1 bg-green-100 text-green-700 px-2.5 py-1 rounded-full text-xs font-semibold">✔ Disetujui</span>
                        </td>
                        <td class="py-3.5 px-4 text-center">
                            <a href="/unit/laporan/{{ $periode->id_periode }}/preview" 
                               class="inline-flex items-center justify-center gap-1.5 bg-green-600 hover:bg-green-700 text-white px-3 py-1.5 rounded-md text-xs font-semibold transition cursor-pointer">
                                <span>📄</span> Preview / Cetak
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-6 text-gray-500">Belum ada laporan yang disetujui oleh Admin.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <script>
        function filterTable(inputId, tableId) {
            const filter = document.getElementById(inputId).value.toLowerCase();
            const rows = document.querySelectorAll(`#${tableId} tbody tr`);
            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(filter) ? '' : 'none';
            });
        }
    </script>
@endsection