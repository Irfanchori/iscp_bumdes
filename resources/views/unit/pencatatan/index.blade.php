@extends('layouts.unit')

@section('content')
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Pencatatan Keuangan</h2>
        <p class="text-gray-500 text-sm">Kelola periode dan catatan transaksi keuangan unit usaha Anda.</p>
    </div>

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-4 text-sm">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white rounded-lg shadow-sm border border-gray-100 p-6">
        <div class="flex flex-col sm:flex-row justify-between items-center gap-4 mb-4">
            <h3 class="text-lg font-bold text-gray-800">Daftar Periode</h3>
            <a href="/unit/pencatatan/create" class="bg-green-700 hover:bg-green-800 text-white px-4 py-2 rounded-md text-sm font-medium transition duration-150 cursor-pointer">
                + Buat Periode Baru
            </a>
        </div>

        <!-- Pencarian Lokal Cari Periode -->
        <div class="mb-4 w-full sm:w-80 relative">
            <input type="text" id="searchPeriodeUnit" onkeyup="filterTable('searchPeriodeUnit', 'tablePeriodeUnit')" 
                   placeholder="Cari periode..." 
                   class="w-full bg-gray-50 border border-gray-200 rounded-md pl-9 pr-4 py-2 focus:outline-none focus:ring-2 focus:ring-green-600 focus:border-green-600 text-sm">
            <span class="absolute left-3 top-2.5 text-gray-400 text-sm">🔍</span>
        </div>

        <div class="overflow-x-auto">
            <table id="tablePeriodeUnit" class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-gray-200 text-xs text-gray-500 bg-gray-50 uppercase">
                        <th class="py-3 px-4 font-semibold w-12">No</th>
                        <th class="py-3 px-4 font-semibold">Periode</th>
                        <th class="py-3 px-4 font-semibold">Tanggal Dibuat</th>
                        <th class="py-3 px-4 font-semibold text-center">Status</th>
                        <th class="py-3 px-4 font-semibold text-center w-28">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($periodes as $periode)
                    <tr class="border-b border-gray-100 hover:bg-gray-50 text-sm">
                        <td class="py-3 px-4 text-gray-600">{{ $loop->iteration }}</td>
                        <td class="py-3 px-4 font-bold text-gray-800">{{ $periode->bulan }} {{ $periode->tahun }}</td>
                        <td class="py-3 px-4 text-gray-600">{{ \Carbon\Carbon::parse($periode->tanggal_pengajuan)->format('d-m-Y') }}</td>
                        <td class="py-3 px-4 text-center">
                            @if($periode->verifikasi && $periode->verifikasi->status_verifikasi == 'Menunggu')
                                <span class="bg-yellow-100 text-yellow-700 px-2 py-0.5 rounded text-xs font-semibold">Menunggu</span>
                            @elseif($periode->verifikasi && $periode->verifikasi->status_verifikasi == 'Disetujui')
                                <span class="bg-green-100 text-green-700 px-2 py-0.5 rounded text-xs font-semibold">Disetujui</span>
                            @elseif($periode->verifikasi && $periode->verifikasi->status_verifikasi == 'Ditolak')
                                <span class="bg-red-100 text-red-700 px-2 py-0.5 rounded text-xs font-semibold">Ditolak</span>
                            @endif
                        </td>
                        <td class="py-3 px-4 text-center">
                            <a href="/unit/pencatatan/{{ $periode->id_periode }}" class="bg-blue-100 text-blue-700 hover:bg-blue-200 px-3 py-1 rounded text-xs font-medium transition cursor-pointer">
                                Lihat Data
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-6 text-gray-500">Belum ada periode yang dibuat. Silakan klik "Buat Periode Baru".</td>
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