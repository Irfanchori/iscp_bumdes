@extends('layouts.unit')

@section('content')
    <div class="mb-6 flex justify-between items-start gap-4">
        <div>
            <h2 class="text-2xl font-bold text-primary">Data Catatan Keuangan</h2>
            <p class="text-slate-500 text-sm mt-1">Periode: <span class="font-bold text-secondary">{{ $periode->bulan }} {{ $periode->tahun }}</span></p>
        </div>
        <a href="/unit/pencatatan"
           class="btn btn-outline !border-coral !text-coral hover:!bg-coral-container !py-1.5 !px-3 !text-xs shrink-0">
            ← Kembali ke Daftar Periode
        </a>
    </div>

    @if(session('success'))
        <div class="bg-emerald-container border border-emerald/30 text-emerald-text px-4 py-3 rounded-lg mb-4 text-sm">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="bg-coral-container border border-coral/30 text-coral-text px-4 py-3 rounded-lg mb-4 text-sm">
            {{ $errors->first() }}
        </div>
    @endif

    @if($isLocked)
        <div class="bg-secondary-container border border-secondary/30 text-secondary px-4 py-3 rounded-lg mb-4 text-sm flex items-start gap-2">
            <span class="font-bold">🔒</span>
            <span>Periode ini sudah <strong>disetujui</strong> oleh Admin. Transaksi dikunci dan tidak dapat ditambah, diubah, atau dihapus.</span>
        </div>
    @endif

    <!-- Info Metadata -->
    <div class="card p-4 mb-6 flex flex-wrap justify-between items-center gap-4">
        <div>
            <p class="text-[11px] text-outline uppercase font-semibold tracking-[0.4px]">Unit Usaha</p>
            <p class="text-base font-bold text-primary">{{ Auth::guard('unit')->user()->nama_unit_usaha }}</p>
        </div>
        <div>
            <p class="text-[11px] text-outline uppercase font-semibold tracking-[0.4px]">Periode</p>
            <p class="text-base font-bold text-primary">📅 {{ $periode->bulan }} {{ $periode->tahun }}</p>
        </div>
        <div>
            @if(!$isLocked)
                <a href="/unit/pencatatan/{{ $periode->id_periode }}/create-transaksi" class="btn btn-primary">
                    + Tambah Transaksi
                </a>
            @endif
        </div>
    </div>

    <!-- Ringkasan Saldo -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
        <div class="card p-4">
            <p class="text-xs text-emerald-text font-semibold">Total Pemasukan</p>
            <h3 class="text-xl font-bold text-emerald mt-1 num-tabular">Rp {{ number_format($totalPemasukan, 0, ',', '.') }}</h3>
        </div>
        <div class="card p-4">
            <p class="text-xs text-coral-text font-semibold">Total Pengeluaran</p>
            <h3 class="text-xl font-bold text-coral mt-1 num-tabular">Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}</h3>
        </div>
        <div class="card p-4">
            <p class="text-xs text-secondary font-semibold">Saldo Akhir Periode Ini</p>
            <h3 class="text-xl font-bold text-primary mt-1 num-tabular">Rp {{ number_format($totalPemasukan - $totalPengeluaran, 0, ',', '.') }}</h3>
        </div>
    </div>

    <!-- Tabel Rincian Transaksi -->
    <div class="card p-6 mb-6">
        <h3 class="text-lg font-bold text-primary mb-4">Rincian Transaksi</h3>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-outline-variant text-[11px] text-outline uppercase tracking-[0.4px] bg-surface-container-low">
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
                        $isDraft = is_null($trx->submitted_at);
                    @endphp
                    <tr class="border-b border-outline-variant text-sm transition duration-150 {{ $isBaru ? 'bg-secondary-container/40' : 'hover:bg-surface-container-low' }}">
                        <td class="py-3 px-4 text-slate-800 num-tabular">{{ \Carbon\Carbon::parse($trx->tanggal)->format('d-m-Y') }}</td>
                        <td class="py-3 px-4 text-secondary font-semibold">{{ $trx->no_bukti }}</td>
                        <td class="py-3 px-4 text-slate-600">
                            {{ $trx->uraian }}
                            @if($isBaru)
                                <span class="ml-1.5 bg-secondary text-white text-[10px] font-bold px-1.5 py-0.5 rounded uppercase">BARU</span>
                            @endif
                            @if($isDraft)
                                <span class="ml-1.5 bg-outline text-white text-[10px] font-bold px-1.5 py-0.5 rounded uppercase" title="Belum dikirim ke Admin">DRAFT</span>
                            @endif
                        </td>
                        <td class="py-3 px-4 text-right text-emerald-text font-medium num-tabular">
                            {{ $trx->pemasukan > 0 ? ($isBaru ? '+ ' : '') . 'Rp ' . number_format($trx->pemasukan, 0, ',', '.') : '-' }}
                        </td>
                        <td class="py-3 px-4 text-right text-coral-text font-medium num-tabular">
                            {{ $trx->pengeluaran > 0 ? ($isBaru ? '- ' : '') . 'Rp ' . number_format($trx->pengeluaran, 0, ',', '.') : '-' }}
                        </td>
                        <td class="py-3 px-4 text-right font-bold text-slate-800 num-tabular">
                            Rp {{ number_format($trx->saldo, 0, ',', '.') }}
                        </td>
                        <td class="py-3 px-4 text-center space-x-2">
                            @if(!$isLocked)
                                <a href="/unit/pencatatan/{{ $periode->id_periode }}/edit-transaksi/{{ $trx->id_keuangan }}" class="text-secondary hover:text-primary transition cursor-pointer" title="Edit">✏️</a>
                                <button type="button" onclick="openDeleteModal('/unit/pencatatan/{{ $periode->id_periode }}/destroy-transaksi/{{ $trx->id_keuangan }}')" class="text-coral hover:text-coral-hover transition cursor-pointer" title="Hapus">🗑️</button>
                            @else
                                <span class="text-outline text-xs">—</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-6 text-slate-500">Belum ada transaksi di periode ini. Silakan klik "+ Tambah Transaksi".</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($lastTransaksi)
            <div class="mt-4 pt-4 border-t border-outline-variant">
                <p class="text-xs text-outline font-semibold mb-2 uppercase tracking-[0.4px]">Pembaruan Saldo Terakhir</p>
                <div class="inline-flex flex-wrap items-center gap-4 bg-surface-container-low border border-outline-variant rounded-xl px-4 py-2.5 text-sm">
                    <div>
                        <p class="text-[10px] text-outline uppercase">Saldo Sebelum</p>
                        <p class="font-semibold text-slate-700 num-tabular">Rp {{ number_format($saldoSebelum, 0, ',', '.') }}</p>
                    </div>
                    <span class="text-outline text-lg">+</span>
                    <div>
                        <p class="text-[10px] text-outline uppercase">Transaksi Baru</p>
                        <p class="font-semibold num-tabular {{ $lastTransaksi->pemasukan > 0 ? 'text-emerald-text' : 'text-coral-text' }}">
                            {{ $lastTransaksi->pemasukan > 0 ? '+ ' : '- ' }}Rp {{ number_format($lastTransaksi->pemasukan > 0 ? $lastTransaksi->pemasukan : $lastTransaksi->pengeluaran, 0, ',', '.') }}
                        </p>
                    </div>
                    <span class="text-outline text-lg">→</span>
                    <div>
                        <p class="text-[10px] text-outline uppercase">Saldo Sekarang</p>
                        <p class="font-bold text-primary num-tabular">Rp {{ number_format($lastTransaksi->saldo, 0, ',', '.') }}</p>
                    </div>
                </div>
            </div>
        @endif
    </div>

    @if(!$isLocked)
        <div class="card p-5 flex flex-col sm:flex-row justify-between items-center gap-4">
            <div class="flex items-start gap-2.5 text-xs text-slate-600">
                <span class="text-base text-secondary font-semibold">ℹ️</span>
                <p>Data catatan keuangan yang telah lengkap dapat dikirim untuk proses verifikasi admin. Pastikan rincian saldo akhir sesuai sebelum mengirimkan data. Transaksi berlabel <strong>DRAFT</strong> belum akan tampil ke Admin sampai Anda menekan <strong>Kirim</strong>.</p>
            </div>
            <button type="button" onclick="kirimKeAdmin()" id="btnKirim" class="btn btn-outline !border-emerald !text-emerald-text hover:!bg-emerald-container shrink-0 !text-xs whitespace-nowrap">
                <span>▶</span> Kirim
            </button>
        </div>
    @endif

    <!-- MODAL KONFIRMASI HAPUS -->
    <div id="deleteModal" class="hidden fixed inset-0 bg-gray-900/30 backdrop-blur-md flex items-center justify-center z-50 transition-opacity duration-200">
        <div class="bg-white rounded-2xl p-8 max-w-sm w-full mx-4 shadow-card-hover border border-outline-variant">
            <div class="text-center">
                <div class="mx-auto flex items-center justify-center h-16 w-16 rounded-full bg-coral-container mb-5">
                    <span class="text-3xl text-coral">⚠️</span>
                </div>
                <h3 class="text-xl font-bold text-primary mb-2">Konfirmasi Hapus</h3>
                <p class="text-sm text-slate-500 mb-6 leading-relaxed">Apakah Anda yakin ingin menghapus transaksi ini? Saldo akan dihitung ulang secara otomatis.</p>
            </div>
            <form id="deleteForm" method="POST" class="flex justify-center space-x-3">
                @csrf
                @method('DELETE')
                <button type="button" onclick="closeDeleteModal()" class="btn btn-outline w-full">Batal</button>
                <button type="submit" class="btn btn-destructive w-full">Ya, Hapus</button>
            </form>
        </div>
    </div>

    <!-- MODAL NOTIFIKASI TERKIRIM -->
    <div id="kirimModal" class="hidden fixed inset-0 bg-gray-900/30 backdrop-blur-md flex items-center justify-center z-50 transition-opacity duration-200">
        <div class="bg-white rounded-2xl p-8 max-w-sm w-full mx-4 shadow-card-hover border border-outline-variant text-center">
            <div class="mx-auto flex items-center justify-center h-16 w-16 rounded-full bg-emerald-container mb-4">
                <span class="text-3xl text-emerald">✔</span>
            </div>
            <h3 id="kirimModalTitle" class="text-lg font-bold text-primary mb-2">Notifikasi Verifikasi Telah Terkirim</h3>
            <p id="kirimModalMessage" class="text-sm text-slate-500 mb-6">Data pencatatan keuangan periode ini telah dikirim ke Admin untuk dilakukan verifikasi.</p>
            <button type="button" onclick="closeKirimModal()" class="btn btn-primary w-full">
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

                // Muat ulang halaman setelah sukses agar badge DRAFT berubah & status Menunggu tampil
                if (data.status === 'success') {
                    setTimeout(() => location.reload(), 900);
                }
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