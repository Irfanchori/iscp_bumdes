@extends('layouts.unit')

@section('content')
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Riwayat Data Keuangan</h2>
        <p class="text-gray-500 text-sm">Pantau status verifikasi dan catatan dari Admin untuk setiap periode pencatatan Anda.</p>
    </div>

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-4 text-sm">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white rounded-lg shadow-sm border border-gray-100 p-6">
        <!-- Pencarian Lokal -->
        <div class="mb-4 w-full sm:w-80 relative">
            <input type="text" id="searchRiwayatUnit" onkeyup="filterTable('searchRiwayatUnit', 'tableRiwayatUnit')" 
                   placeholder="Cari periode, status, atau catatan..." 
                   class="w-full bg-gray-50 border border-gray-200 rounded-md pl-9 pr-4 py-2 focus:outline-none focus:ring-2 focus:ring-green-600 focus:border-green-600 text-sm">
            <span class="absolute left-3 top-2.5 text-gray-400 text-sm">🔍</span>
        </div>

        <div class="overflow-x-auto">
            <table id="tableRiwayatUnit" class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-gray-200 text-xs text-gray-500 bg-gray-50 uppercase">
                        <th class="py-3 px-4 font-semibold w-12">No</th>
                        <th class="py-3 px-4 font-semibold">Periode</th>
                        <th class="py-3 px-4 font-semibold">Tanggal Pengajuan</th>
                        <th class="py-3 px-4 font-semibold text-center">Status Verifikasi</th>
                        <th class="py-3 px-4 font-semibold">Catatan Admin</th>
                        <th class="py-3 px-4 font-semibold text-center w-44">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($periodes as $index => $periode)
                    @php
                        $status = $periode->verifikasi->status_verifikasi ?? 'Menunggu';
                        $catatan = $periode->verifikasi->catatan_verifikasi ?? null;
                    @endphp
                    <tr class="border-b border-gray-100 text-sm {{ $status == 'Ditolak' ? 'bg-red-50/40 hover:bg-red-50/70' : 'hover:bg-gray-50' }}">
                        <td class="py-3.5 px-4 text-gray-600">{{ $index + 1 }}</td>
                        <td class="py-3.5 px-4 font-bold text-gray-800">
                            {{ $periode->bulan }} {{ $periode->tahun }}
                            <span class="block text-xs font-normal text-gray-500 mt-0.5">{{ $periode->jumlah_transaksi }} transaksi</span>
                        </td>
                        <td class="py-3.5 px-4 text-gray-600">
                            {{ \Carbon\Carbon::parse($periode->tanggal_pengajuan)->format('d-m-Y') }}
                        </td>
                        <td class="py-3.5 px-4 text-center">
                            @if($status === 'Disetujui')
                                <span class="inline-flex items-center gap-1 bg-green-100 text-green-700 px-2.5 py-1 rounded-full text-xs font-semibold">✔ Disetujui</span>
                            @elseif($status === 'Ditolak')
                                <span class="inline-flex items-center gap-1 bg-red-100 text-red-700 px-2.5 py-1 rounded-full text-xs font-semibold">❗ Ditolak</span>
                            @else
                                <span class="inline-flex items-center gap-1 bg-yellow-100 text-yellow-700 px-2.5 py-1 rounded-full text-xs font-semibold">⏳ Menunggu</span>
                            @endif
                        </td>
                        <td class="py-3.5 px-4 text-gray-600 max-w-xs">
                            @if($status === 'Ditolak')
                                <div class="flex items-start gap-2 text-red-700">
                                    <span class="font-bold text-base leading-none">!</span>
                                    <span class="text-xs font-medium">{{ $catatan ?? 'Perlu perbaikan data keuangan.' }}</span>
                                </div>
                            @elseif($catatan)
                                <span class="text-xs">{{ $catatan }}</span>
                            @else
                                <span class="text-xs text-gray-400">-</span>
                            @endif
                        </td>
                        <td class="py-3.5 px-4 text-center">
                            @if($status === 'Ditolak')
                                <a href="/unit/pencatatan/{{ $periode->id_periode }}" 
                                   class="inline-flex items-center justify-center gap-1 bg-red-600 hover:bg-red-700 text-white px-3 py-1.5 rounded-md text-xs font-semibold transition cursor-pointer shadow-sm">
                                    <span>✏️</span> Perbarui Data Keuangan
                                </a>
                            @else
                                <a href="/unit/pencatatan/{{ $periode->id_periode }}" 
                                   class="inline-flex items-center justify-center gap-1 border border-green-600 text-green-700 hover:bg-green-50 px-3 py-1.5 rounded-md text-xs font-semibold transition cursor-pointer">
                                    Lihat Data
                                </a>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-6 text-gray-500">Belum ada riwayat pencatatan keuangan.</td>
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