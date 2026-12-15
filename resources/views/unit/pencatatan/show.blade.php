@extends('layouts.unit')

@section('content')
    <div class="mb-6 flex justify-between items-start">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Data Catatan Keuangan</h2>
            <p class="text-gray-500 text-sm">Periode: <span class="font-bold text-green-700">{{ $periode->bulan }} {{ $periode->tahun }}</span></p>
        </div>
        <a href="/unit/pencatatan" class="text-sm text-gray-500 hover:text-green-700 flex items-center transition">
            <span class="mr-1">←</span> Kembali ke Daftar Periode
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-4 text-sm">
            {{ session('success') }}
        </div>
    @endif

    <!-- Info Metadata -->
    <div class="bg-white p-4 rounded-lg shadow-sm border border-gray-100 mb-6 flex flex-wrap justify-between items-center gap-4">
        <div>
            <p class="text-xs text-gray-500 uppercase font-semibold">Unit Usaha</p>
            <p class="text-base font-bold text-gray-800">{{ Auth::guard('unit')->user()->nama_unit_usaha }}</p>
        </div>
        <div>
            <p class="text-xs text-gray-500 uppercase font-semibold">Periode</p>
            <p class="text-base font-bold text-gray-800">📅 {{ $periode->bulan }} {{ $periode->tahun }}</p>
        </div>
        <div>
            <a href="/unit/pencatatan/{{ $periode->id_periode }}/create-transaksi" class="bg-green-700 hover:bg-green-800 text-white px-4 py-2 rounded-md text-sm font-medium transition cursor-pointer">
                + Tambah Transaksi
            </a>
        </div>
    </div>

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

    <!-- Tabel Rincian Transaksi -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-100 p-6 mb-6">
        <h3 class="text-lg font-bold text-gray-800 mb-4">Rincian Transaksi</h3>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-gray-200 text-xs text-gray-500 bg-gray-50 uppercase">
                        <th class="py-3 px-4 font-semibold">Tanggal</th>
                        <th class="py-3 px-4 font-semibold">Nomor Bukti</th>
                        <th class="py-3 px-4 font-semibold">Uraian</th>
                        <th class="py-3 px-4 font-semibold text-right">Pemasukan</th>
                        <th class="py-3 px-4 font-semibold text-right">Pengeluaran</th>
                        <th class="py-3 px-4 font-semibold text-right">Saldo</th>
                        <th class="py-3 px-4 font-semibold text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transaksis as $trx)
                    @php
                        $isBaru = (session('last_transaksi_id') == $trx->id_keuangan);
                    @endphp
                    <tr class="border-b border-gray-100 text-sm {{ $isBaru ? 'bg-blue-50/60' : 'hover:bg-gray-50' }}">
                        <td class="py-3 px-4 text-gray-800">{{ \Carbon\Carbon::parse($trx->tanggal)->format('d-m-Y') }}</td>
                        <td class="py-3 px-4 text-blue-600 font-semibold">{{ $trx->no_bukti }}</td>
                        <td class="py-3 px-4 text-gray-600">
                            {{ $trx->uraian }}
                            @if($isBaru)
                                <span class="ml-1.5 bg-blue-600 text-white text-[10px] font-bold px-1.5 py-0.5 rounded uppercase">BARU</span>
                            @endif
                        </td>
                        <td class="py-3 px-4 text-right text-green-600 font-medium">
                            {{ $trx->pemasukan > 0 ? ($isBaru ? '+ ' : '') . 'Rp ' . number_format($trx->pemasukan, 0, ',', '.') : '-' }}
                        </td>
                        <td class="py-3 px-4 text-right text-red-600 font-medium">
                            {{ $trx->pengeluaran > 0 ? ($isBaru ? '- ' : '') . 'Rp ' . number_format($trx->pengeluaran, 0, ',', '.') : '-' }}
                        </td>
                        <td class="py-3 px-4 text-right font-bold text-gray-800">
                            Rp {{ number_format($trx->saldo, 0, ',', '.') }}
                        </td>
                        <td class="py-3 px-4 text-center space-x-2">
                            <a href="/unit/pencatatan/{{ $periode->id_periode }}/edit-transaksi/{{ $trx->id_keuangan }}" class="text-blue-500 hover:text-blue-700 cursor-pointer" title="Edit">✏️</a>
                            <button type="button" onclick="openDeleteModal('/unit/pencatatan/{{ $periode->id_periode }}/destroy-transaksi/{{ $trx->id_keuangan }}')" class="text-red-500 hover:text-red-700 cursor-pointer" title="Hapus">🗑️</button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-6 text-gray-500">Belum ada transaksi di periode ini. Silakan klik "+ Tambah Transaksi".</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Panel Pembaruan Saldo Terakhir -->
        @if($lastTransaksi)
            <div class="mt-4 pt-4 border-t border-gray-100">
                <p class="text-xs text-gray-500 font-semibold mb-2">Pembaruan Saldo Terakhir</p>
                <div class="inline-flex items-center gap-4 bg-gray-50 border border-gray-200 rounded-lg px-4 py-2.5 text-sm">
                    <div>
                        <p class="text-[10px] text-gray-400 uppercase">Saldo Sebelum</p>
                        <p class="font-semibold text-gray-700">Rp {{ number_format($saldoSebelum, 0, ',', '.') }}</p>
                    </div>
                    <span class="text-gray-400 text-lg">+</span>
                    <div>
                        <p class="text-[10px] text-gray-400 uppercase">Transaksi Baru</p>
                        <p class="font-semibold {{ $lastTransaksi->pemasukan > 0 ? 'text-blue-700' : 'text-red-600' }}">
                            {{ $lastTransaksi->pemasukan > 0 ? '+ ' : '- ' }}Rp {{ number_format($lastTransaksi->pemasukan > 0 ? $lastTransaksi->pemasukan : $lastTransaksi->pengeluaran, 0, ',', '.') }}
                        </p>
                    </div>
                    <span class="text-gray-400 text-lg">→</span>
                    <div>
                        <p class="text-[10px] text-gray-400 uppercase">Saldo Sekarang</p>
                        <p class="font-bold text-green-700">Rp {{ number_format($lastTransaksi->saldo, 0, ',', '.') }}</p>
                    </div>
                </div>
            </div>
        @endif
    </div>

    <!-- Panel Bawah Kirim ke Admin -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-100 p-5 flex flex-col sm:flex-row justify-between items-center gap-4">
        <div class="flex items-start gap-2.5 text-xs text-gray-600">
            <span class="text-base">ℹ️</span>
            <p>Data catatan keuangan yang telah lengkap dapat dikirim untuk proses verifikasi admin. Pastikan rincian saldo akhir sesuai sebelum mengirimkan data.</p>
        </div>
        <button type="button" onclick="kirimKeAdmin()" id="btnKirim" class="shrink-0 inline-flex items-center gap-2 bg-green-100 hover:bg-green-200 text-green-800 border border-green-600 px-4 py-2 rounded-md text-xs font-bold transition cursor-pointer">
            <span>▶</span> Kirim
        </button>
    </div>

    <!-- MODAL KONFIRMASI HAPUS -->
    <div id="deleteModal" class="hidden fixed inset-0 bg-gray-900/30 backdrop-blur-md flex items-center justify-center z-50 transition-opacity duration-300">
        <div class="bg-white rounded-2xl p-8 max-w-sm w-full mx-4 shadow-2xl">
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

    <!-- MODAL NOTIFIKASI TERKIRIM -->
    <div id="kirimModal" class="hidden fixed inset-0 bg-gray-900/30 backdrop-blur-md flex items-center justify-center z-50 transition-opacity duration-300">
        <div class="bg-white rounded-2xl p-8 max-w-sm w-full mx-4 shadow-2xl text-center">
            <div class="mx-auto flex items-center justify-center h-16 w-16 rounded-full bg-green-50 mb-4">
                <span class="text-3xl text-green-600">✔</span>
            </div>
            <h3 id="kirimModalTitle" class="text-lg font-bold text-gray-900 mb-2">Notifikasi Verifikasi Telah Terkirim</h3>
            <p id="kirimModalMessage" class="text-sm text-gray-500 mb-6">Data pencatatan keuangan periode ini telah dikirim ke Admin untuk dilakukan verifikasi.</p>
            <button type="button" onclick="closeKirimModal()" class="w-full bg-green-700 hover:bg-green-800 text-white py-2.5 rounded-lg font-semibold text-sm transition cursor-pointer">
                Tutup
            </button>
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
        function closeKirimModal() {
            document.getElementById('kirimModal').classList.add('hidden');
        }

        async function kirimKeAdmin() {
            const btn = document.getElementById('btnKirim');
            btn.disabled = true;
            btn.innerHTML = 'Mengirim...';

            try {
                const response = await fetch('/unit/pencatatan/{{ $periode->id_periode }}/kirim', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    }
                });
                const data = await response.json();

                document.getElementById('kirimModalTitle').textContent =
                    data.status === 'success' ? 'Notifikasi Verifikasi Telah Terkirim' : (data.status === 'info' ? 'Informasi' : 'Perhatian');
                document.getElementById('kirimModalMessage').textContent = data.message || 'Terjadi kesalahan.';
                document.getElementById('kirimModal').classList.remove('hidden');
            } catch (error) {
                document.getElementById('kirimModalTitle').textContent = 'Perhatian';
                document.getElementById('kirimModalMessage').textContent = 'Gagal mengirim data. Pastikan sudah terdapat transaksi pada periode ini.';
                document.getElementById('kirimModal').classList.remove('hidden');
            } finally {
                btn.disabled = false;
                btn.innerHTML = '<span>▶</span> Kirim';
            }
        }
    </script>
@endsection