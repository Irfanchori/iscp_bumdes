@extends('layouts.admin')

@section('content')
    <div class="mb-6 flex flex-col sm:flex-row justify-between sm:items-center gap-4">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Verifikasi Keuangan</h2>
            <p class="text-gray-500 text-sm">Menampilkan aktivitas pencatatan keuangan yang sedang menunggu verifikasi admin.</p>
        </div>
        <a href="/admin/verifikasi/riwayat" 
           class="inline-flex items-center justify-center gap-2 bg-white border border-green-600 text-green-700 hover:bg-green-50 px-4 py-2 rounded-md text-sm font-semibold transition cursor-pointer shadow-sm">
            <span>🕘</span> Riwayat Verifikasi Keuangan
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-4 text-sm">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white rounded-lg shadow-sm border border-gray-100 p-6">
        <!-- Pencarian Lokal -->
        <div class="mb-4 w-full sm:w-80 relative">
            <input type="text" id="searchVerifikasi" onkeyup="filterTable('searchVerifikasi', 'tableVerifikasi')" 
                   placeholder="Cari unit usaha, periode, atau tanggal..." 
                   class="w-full bg-gray-50 border border-gray-200 rounded-md pl-9 pr-4 py-2 focus:outline-none focus:ring-2 focus:ring-green-600 focus:border-green-600 text-sm">
            <span class="absolute left-3 top-2.5 text-gray-400 text-sm">🔍</span>
        </div>

        <div class="overflow-x-auto">
            <table id="tableVerifikasi" class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-gray-200 text-xs text-gray-500 bg-gray-50 uppercase">
                        <th class="py-3 px-4 font-semibold">Tanggal Pengajuan</th>
                        <th class="py-3 px-4 font-semibold">Unit Usaha</th>
                        <th class="py-3 px-4 font-semibold">Periode</th>
                        <th class="py-3 px-4 font-semibold text-center">Status Verifikasi</th>
                        <th class="py-3 px-4 font-semibold text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($verifikasis as $v)
                    <tr class="border-b border-gray-100 hover:bg-gray-50 text-sm">
                        <td class="py-3 px-4 text-gray-600">{{ \Carbon\Carbon::parse($v->periode->tanggal_pengajuan)->format('d-m-Y') }}</td>
                        <td class="py-3 px-4 font-bold text-gray-800">{{ $v->periode->unitUsaha->nama_unit_usaha }}</td>
                        <td class="py-3 px-4 text-gray-600">{{ $v->periode->bulan }} {{ $v->periode->tahun }}</td>
                        <td class="py-3 px-4 text-center">
                            <span class="bg-yellow-100 text-yellow-700 px-2.5 py-1 rounded-full text-xs font-semibold">Menunggu</span>
                        </td>
                        <td class="py-3 px-4 text-center">
                            <a href="/admin/verifikasi/{{ $v->id_verifikasi }}/show" class="text-green-700 hover:text-green-900 hover:underline font-semibold text-sm">
                                Lihat Semua Data
                            </a>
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