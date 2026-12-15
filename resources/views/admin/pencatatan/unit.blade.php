@extends('layouts.admin')

@section('content')
    <div class="mb-6 flex justify-between items-start">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Data Keuangan Unit Usaha</h2>
            <p class="text-gray-500 text-sm">Menampilkan daftar pencatatan keuangan Unit Usaha <span class="font-semibold text-gray-700">{{ $unit->nama_unit_usaha }}</span> yang telah diverifikasi.</p>
        </div>
        <a href="/admin/pencatatan" class="text-sm text-gray-500 hover:text-green-700 flex items-center transition">
            <span class="mr-1">←</span> Kembali ke Daftar Unit
        </a>
    </div>

    <!-- Info Card Identitas Unit Usaha -->
    <div class="bg-white p-5 rounded-lg shadow-sm border border-gray-100 mb-6 flex items-center gap-4">
        <div class="w-12 h-12 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center text-xl font-bold">
            🏢
        </div>
        <div>
            <p class="text-sm font-bold text-gray-800">Nama Unit Usaha: {{ $unit->nama_unit_usaha }}</p>
            <p class="text-xs text-gray-500 mt-0.5">📍 Alamat: {{ $unit->alamat_unit_usaha }}</p>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-sm border border-gray-100 p-6">
        <!-- Pencarian Lokal Periode -->
        <div class="mb-4 w-full sm:w-72 relative">
            <input type="text" id="searchPeriode" onkeyup="filterTable('searchPeriode', 'tablePeriode')" 
                   placeholder="Cari periode..." 
                   class="w-full bg-gray-50 border border-gray-200 rounded-md pl-9 pr-4 py-2 focus:outline-none focus:ring-2 focus:ring-green-600 focus:border-green-600 text-sm">
            <span class="absolute left-3 top-2.5 text-gray-400 text-sm">🔍</span>
        </div>

        <div class="overflow-x-auto">
            <table id="tablePeriode" class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-gray-200 text-xs text-gray-500 bg-gray-50 uppercase">
                        <th class="py-3 px-4 font-semibold w-12">ID</th>
                        <th class="py-3 px-4 font-semibold">Periode</th>
                        <th class="py-3 px-4 font-semibold text-center">Status Verifikasi</th>
                        <th class="py-3 px-4 font-semibold text-center w-28">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($periodes as $index => $periode)
                    <tr class="border-b border-gray-100 hover:bg-gray-50 text-sm">
                        <td class="py-3 px-4 text-gray-600">{{ $index + 1 }}</td>
                        <td class="py-3 px-4 font-bold text-gray-800">{{ $periode->bulan }} {{ $periode->tahun }}</td>
                        <td class="py-3 px-4 text-center">
                            @if($periode->verifikasi && $periode->verifikasi->status_verifikasi == 'Disetujui')
                                <span class="inline-flex items-center gap-1 bg-green-100 text-green-700 px-2.5 py-1 rounded-full text-xs font-semibold">✔ Disetujui</span>
                            @elseif($periode->verifikasi && $periode->verifikasi->status_verifikasi == 'Ditolak')
                                <span class="inline-flex items-center gap-1 bg-red-100 text-red-700 px-2.5 py-1 rounded-full text-xs font-semibold">✖ Ditolak</span>
                            @else
                                <span class="inline-flex items-center gap-1 bg-yellow-100 text-yellow-700 px-2.5 py-1 rounded-full text-xs font-semibold">⏳ Menunggu</span>
                            @endif
                        </td>
                        <td class="py-3 px-4 text-center">
                            <a href="/admin/pencatatan/periode/{{ $periode->id_periode }}" 
                               class="inline-flex items-center gap-1 text-green-700 hover:text-green-900 font-semibold text-xs transition cursor-pointer">
                                👁️ Lihat
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-center py-6 text-gray-500">Unit usaha ini belum memiliki periode pencatatan.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4 flex justify-between items-center text-xs text-gray-500">
            <span>Menampilkan 1 hingga {{ $periodes->count() }} dari {{ $periodes->count() }} data</span>
            <div class="flex items-center space-x-1">
                <span class="px-2 py-1 border border-gray-200 rounded text-gray-400">&lt;</span>
                <span class="px-2.5 py-1 bg-green-100 text-green-700 rounded font-semibold">1</span>
                <span class="px-2 py-1 border border-gray-200 rounded text-gray-400">&gt;</span>
            </div>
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