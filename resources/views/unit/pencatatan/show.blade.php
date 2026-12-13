@extends('layouts.unit')

@section('content')
    <div class="mb-6 flex justify-between items-start">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Detail Pencatatan Keuangan</h2>
            <p class="text-gray-500 text-sm">Periode: <span class="font-bold text-blue-700">{{ $periode->bulan }} {{ $periode->tahun }}</span></p>
        </div>
        <a href="/unit/pencatatan" class="text-sm text-gray-500 hover:text-gray-800 flex items-center">
            <span class="mr-1">←</span> Kembali ke Daftar Periode
        </a>
    </div>

    <!-- Info Status -->
    <div class="bg-white p-4 rounded-lg shadow-sm border border-gray-100 mb-6 flex justify-between items-center">
        <div>
            <p class="text-sm text-gray-500">Status Verifikasi:</p>
            @if($periode->verifikasi && $periode->verifikasi->status_verifikasi == 'Menunggu')
                <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-xs font-semibold">Menunggu Verifikasi Admin</span>
            @elseif($periode->verifikasi && $periode->verifikasi->status_verifikasi == 'Disetujui')
                <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-semibold">Disetujui</span>
            @elseif($periode->verifikasi && $periode->verifikasi->status_verifikasi == 'Ditolak')
                <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-xs font-semibold">Ditolak (Silakan Perbaiki)</span>
            @endif
        </div>
        
        <!-- Tombol Tambah Transaksi (Hanya muncul jika belum disetujui admin) -->
        @if(!$periode->verifikasi || $periode->verifikasi->status_verifikasi != 'Disetujui')
            <a href="/unit/pencatatan/{{ $periode->id_periode }}/create-transaksi" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md text-sm font-medium transition duration-200">
                + Tambah Transaksi
            </a>
        @endif
    </div>

    <!-- KOTAK CATATAN VERIFIKASI ADMIN -->
    @if($periode->verifikasi && $periode->verifikasi->status_verifikasi == 'Ditolak')
        <div class="bg-red-50 border-l-4 border-red-500 p-4 mb-6 rounded-r-lg shadow-sm">
            <div class="flex items-start">
                <div class="flex-shrink-0 text-red-500 text-2xl mr-3">⚠️</div>
                <div>
                    <h3 class="text-sm font-bold text-red-800">Laporan Ditolak - Perlu Revisi</h3>
                    <p class="text-sm text-red-700 mt-1"><strong>Catatan Admin:</strong> {{ $periode->verifikasi->catatan_verifikasi ?? 'Tidak ada catatan spesifik.' }}</p>
                    <p class="text-xs text-red-600 mt-2 font-medium">*Silakan periksa kembali transaksi Anda. Anda dapat menambah, mengubah, atau menghapus transaksi di bawah ini, lalu ajukan ulang ke Admin.</p>
                </div>
            </div>
        </div>
    @elseif($periode->verifikasi && $periode->verifikasi->status_verifikasi == 'Disetujui')
        <div class="bg-green-50 border-l-4 border-green-500 p-4 mb-6 rounded-r-lg shadow-sm">
            <div class="flex items-start">
                <div class="flex-shrink-0 text-green-500 text-2xl mr-3">✅</div>
                <div>
                    <h3 class="text-sm font-bold text-green-800">Laporan Disetujui</h3>
                    <p class="text-sm text-green-700 mt-1"><strong>Catatan Admin:</strong> {{ $periode->verifikasi->catatan_verifikasi ?? 'Data telah sesuai.' }}</p>
                </div>
            </div>
        </div>
    @endif

    <!-- Ringkasan Saldo -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
        <div class="bg-green-50 p-4 rounded-lg border border-green-100">
            <p class="text-sm text-green-700 font-medium">Total Pemasukan</p>
            <h3 class="text-xl font-bold text-green-800 mt-1">Rp {{ number_format($totalPemasukan, 0, ',', '.') }}</h3>
        </div>
        <div class="bg-red-50 p-4 rounded-lg border border-red-100">
            <p class="text-sm text-red-700 font-medium">Total Pengeluaran</p>
            <h3 class="text-xl font-bold text-red-800 mt-1">Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}</h3>
        </div>
        <div class="bg-blue-50 p-4 rounded-lg border border-blue-100">
            <p class="text-sm text-blue-700 font-medium">Saldo Akhir Periode Ini</p>
            <h3 class="text-xl font-bold text-blue-800 mt-1">Rp {{ number_format($totalPemasukan - $totalPengeluaran, 0, ',', '.') }}</h3>
        </div>
    </div>

    <!-- Tabel Transaksi -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-100 p-6">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-gray-200 text-sm text-gray-500 bg-gray-50">
                    <th class="py-3 px-4 font-medium">TANGGAL</th>
                    <th class="py-3 px-4 font-medium">NO BUKTI</th>
                    <th class="py-3 px-4 font-medium">URAIAN</th>
                    <th class="py-3 px-4 font-medium text-right">PEMASUKAN</th>
                    <th class="py-3 px-4 font-medium text-right">PENGELUARAN</th>
                    <th class="py-3 px-4 font-medium text-right">SALDO</th>
                    
                    @if(!$periode->verifikasi || $periode->verifikasi->status_verifikasi != 'Disetujui')
                        <th class="py-3 px-4 font-medium text-center">AKSI</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @forelse($transaksis as $trx)
                <tr class="border-b border-gray-100 hover:bg-gray-50 text-sm">
                    <td class="py-3 px-4 text-gray-800">{{ \Carbon\Carbon::parse($trx->tanggal)->format('d-m-Y') }}</td>
                    <td class="py-3 px-4 text-blue-600 font-medium">{{ $trx->no_bukti }}</td>
                    <td class="py-3 px-4 text-gray-600">{{ $trx->uraian }}</td>
                    <td class="py-3 px-4 text-right text-green-600 font-medium">
                        {{ $trx->pemasukan > 0 ? 'Rp ' . number_format($trx->pemasukan, 0, ',', '.') : '-' }}
                    </td>
                    <td class="py-3 px-4 text-right text-red-600 font-medium">
                        {{ $trx->pengeluaran > 0 ? 'Rp ' . number_format($trx->pengeluaran, 0, ',', '.') : '-' }}
                    </td>
                    <td class="py-3 px-4 text-right font-bold text-gray-800">
                        Rp {{ number_format($trx->saldo, 0, ',', '.') }}
                    </td>
                    
                    <!-- KOLOM AKSI (DIPERBAIKI) -->
                    @if(!$periode->verifikasi || $periode->verifikasi->status_verifikasi != 'Disetujui')
                        <td class="py-3 px-4 text-center space-x-2">
                            <a href="/unit/pencatatan/{{ $periode->id_periode }}/edit-transaksi/{{ $trx->id_keuangan }}" class="text-blue-500 hover:text-blue-700 cursor-pointer text-lg" title="Edit">✏️</a>
                            
                            <button type="button" onclick="openDeleteModal('/unit/pencatatan/{{ $periode->id_periode }}/destroy-transaksi/{{ $trx->id_keuangan }}')" class="text-red-500 hover:text-red-700 cursor-pointer text-lg" title="Hapus">🗑️</button>
                        </td>
                    @endif
                </tr>
                @empty
                <tr>
                    <!-- Colspan disesuaikan menjadi 7 jika ada aksi, atau 6 jika tidak -->
                    <td colspan="7" class="text-center py-6 text-gray-500">
                        Belum ada transaksi di periode ini. Silakan klik "+ Tambah Transaksi".
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- MODAL KONFIRMASI HAPUS -->
    <div id="deleteModal" class="hidden fixed inset-0 bg-gray-900/30 backdrop-blur-md flex items-center justify-center z-50 transition-opacity duration-300">
        <div class="bg-white rounded-2xl p-8 max-w-sm w-full mx-4 shadow-2xl transform transition-all">
            <div class="text-center">
                <div class="mx-auto flex items-center justify-center h-16 w-16 rounded-full bg-red-50 mb-5">
                    <span class="text-3xl">⚠️</span>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-2">Konfirmasi Hapus</h3>
                <p class="text-sm text-gray-500 mb-8 leading-relaxed">Apakah Anda yakin ingin menghapus transaksi ini? Saldo akan dihitung ulang secara otomatis.</p>
            </div>
            <form id="deleteForm" method="POST" class="flex justify-center space-x-3">
                @csrf
                @method('DELETE')
                <button type="button" onclick="closeDeleteModal()" class="px-4 py-2.5 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition w-full font-medium cursor-pointer">Batal</button>
                <button type="submit" class="px-4 py-2.5 bg-red-500 text-white rounded-lg hover:bg-red-600 transition w-full font-medium shadow-sm cursor-pointer">Ya, Hapus</button>
            </form>
        </div>
    </div>

    <script>
        function openDeleteModal(actionUrl) {
            document.getElementById('deleteForm').action = actionUrl;
            document.getElementById('deleteModal').classList.remove('hidden');
        }
        function closeDeleteModal() {
            document.getElementById('deleteModal').classList.add('hidden');
        }
    </script>
@endsection