@extends('layouts.unit')

@section('content')
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-primary">Riwayat Data Keuangan</h2>
        <p class="text-slate-500 text-sm mt-1">Pantau status verifikasi dan catatan dari Admin untuk setiap periode pencatatan Anda.</p>
    </div>

    @if(session('success'))
        <div class="bg-emerald-container border border-emerald/30 text-emerald-text px-4 py-3 rounded-lg mb-4 text-sm">
            {{ session('success') }}
        </div>
    @endif

    <div class="card p-6">
        <div class="mb-4 w-full sm:w-80 relative">
            <input type="text" id="searchRiwayatUnit" placeholder="Cari periode, status, atau catatan..." class="input pl-9 text-sm">
            <span class="absolute left-3 top-2.5 text-outline text-sm">🔍</span>
        </div>

        <div class="overflow-x-auto">
            <table id="tableRiwayatUnit" class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-outline-variant text-[11px] text-outline uppercase tracking-[0.4px] bg-surface-container-low">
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
                        $verif = $periode->verifikasi;
                        $status = $verif->status_verifikasi ?? 'Belum Dikirim';
                        $catatan = $verif->catatan_verifikasi ?? null;
                    @endphp
                    <tr class="border-b border-outline-variant text-sm transition duration-150 {{ $status == 'Ditolak' ? 'bg-coral-container/40 hover:bg-coral-container/60' : 'hover:bg-surface-container-low' }}">
                        <td class="py-3.5 px-4 text-slate-600 num-tabular">{{ $index + 1 }}</td>
                        <td class="py-3.5 px-4 font-bold text-slate-800">
                            {{ $periode->bulan }} {{ $periode->tahun }}
                            <span class="block text-xs font-normal text-slate-500 mt-0.5 num-tabular">
                                {{ $periode->jumlah_transaksi }} transaksi
                                @if($periode->jumlah_draft > 0)
                                    · {{ $periode->jumlah_draft }} draft
                                @endif
                            </span>
                        </td>
                        <td class="py-3.5 px-4 text-slate-600 num-tabular">
                            {{ \Carbon\Carbon::parse($periode->tanggal_pengajuan)->format('d-m-Y') }}
                        </td>
                        <td class="py-3.5 px-4 text-center">
                            @if($status === 'Disetujui')
                                <span class="badge badge-success"><span>●</span> Disetujui</span>
                            @elseif($status === 'Ditolak')
                                <span class="badge badge-danger"><span>●</span> Ditolak</span>
                            @elseif($status === 'Menunggu')
                                <span class="badge badge-warning"><span>●</span> Menunggu</span>
                            @else
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-surface-container text-slate-600">
                                    <span>●</span> Belum Dikirim
                                </span>
                            @endif
                        </td>
                        <td class="py-3.5 px-4 text-slate-600 max-w-xs">
                            @if($status === 'Ditolak')
                                <div class="flex items-start gap-2 text-coral-text">
                                    <span class="font-bold text-base leading-none">!</span>
                                    <span class="text-xs font-medium">{{ $catatan ?? 'Perlu perbaikan data keuangan.' }}</span>
                                </div>
                            @elseif($catatan)
                                <span class="text-xs">{{ $catatan }}</span>
                            @else
                                <span class="text-xs text-outline">-</span>
                            @endif
                        </td>
                        <td class="py-3.5 px-4 text-center">
                            @if($status === 'Ditolak')
                                <a href="/unit/pencatatan/{{ $periode->id_periode }}"
                                   class="btn btn-destructive !py-1.5 !px-3 !text-xs">
                                    <span>✏️</span> Perbarui Data Keuangan
                                </a>
                            @else
                                <a href="/unit/pencatatan/{{ $periode->id_periode }}"
                                   class="btn btn-outline !py-1.5 !px-3 !text-xs whitespace-nowrap">
                                    <span>👁️</span> Lihat Data
                                </a>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-6 text-slate-500">Belum ada riwayat pencatatan keuangan.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4 flex justify-between items-center text-xs text-slate-500">
            <span id="infoRiwayatUnit"></span>
            <div id="paginationRiwayatUnit" class="flex items-center space-x-1"></div>
        </div>
    </div>

    <script>
        (function () {
            const tableId = 'tableRiwayatUnit';
            const searchInputId = 'searchRiwayatUnit';
            const infoId = 'infoRiwayatUnit';
            const controlsId = 'paginationRiwayatUnit';
            const pageSize = 12;

            const table = document.getElementById(tableId);
            if (!table) return;
            const tbody = table.querySelector('tbody');
            const searchInput = document.getElementById(searchInputId);
            const infoEl = document.getElementById(infoId);
            const controlsEl = document.getElementById(controlsId);
            let currentPage = 1;

            function getDataRows() {
                return Array.from(tbody.querySelectorAll('tr')).filter(tr => !tr.querySelector('td[colspan]'));
            }

            function update() {
                const rows = getDataRows();
                const emptyRows = Array.from(tbody.querySelectorAll('tr')).filter(tr => tr.querySelector('td[colspan]'));
                const keyword = (searchInput?.value || '').toLowerCase().trim();

                const matchedRows = rows.filter(row => row.textContent.toLowerCase().includes(keyword));
                const total = matchedRows.length;
                const totalPages = Math.max(1, Math.ceil(total / pageSize));
                if (currentPage > totalPages) currentPage = totalPages;

                rows.forEach(r => r.style.display = 'none');
                emptyRows.forEach(r => r.style.display = total === 0 ? '' : 'none');

                const start = (currentPage - 1) * pageSize;
                const end = Math.min(start + pageSize, total);
                matchedRows.slice(start, end).forEach(r => r.style.display = '');

                if (infoEl) {
                    infoEl.textContent = total === 0
                        ? 'Menampilkan 0 data'
                        : `Menampilkan ${start + 1} hingga ${end} dari ${total} data`;
                }

                if (controlsEl) {
                    controlsEl.innerHTML = '';
                    const base = 'px-2.5 py-1 rounded-md border text-xs font-semibold transition duration-150';

                    const prevBtn = document.createElement('button');
                    prevBtn.type = 'button';
                    prevBtn.innerHTML = '&lt;';
                    prevBtn.className = `${base} ${currentPage === 1
                        ? 'border-outline-variant text-outline opacity-40 cursor-not-allowed'
                        : 'border-outline-variant text-secondary hover:bg-surface-container cursor-pointer'}`;
                    if (currentPage > 1) prevBtn.onclick = () => { currentPage--; update(); };
                    controlsEl.appendChild(prevBtn);

                    for (let p = 1; p <= totalPages; p++) {
                        const pageBtn = document.createElement('button');
                        pageBtn.type = 'button';
                        pageBtn.textContent = p;
                        if (p === currentPage) {
                            pageBtn.className = 'px-2.5 py-1 rounded-md bg-secondary-container text-secondary text-xs font-bold border border-transparent';
                        } else {
                            pageBtn.className = `${base} border-outline-variant text-slate-600 hover:bg-surface-container cursor-pointer`;
                            pageBtn.onclick = () => { currentPage = p; update(); };
                        }
                        controlsEl.appendChild(pageBtn);
                    }

                    const nextBtn = document.createElement('button');
                    nextBtn.type = 'button';
                    nextBtn.innerHTML = '&gt;';
                    nextBtn.className = `${base} ${currentPage === totalPages
                        ? 'border-outline-variant text-outline opacity-40 cursor-not-allowed'
                        : 'border-outline-variant text-secondary hover:bg-surface-container cursor-pointer'}`;
                    if (currentPage < totalPages) nextBtn.onclick = () => { currentPage++; update(); };
                    controlsEl.appendChild(nextBtn);
                }
            }

            if (searchInput) {
                searchInput.addEventListener('input', () => { currentPage = 1; update(); });
            }

            update();
        })();
    </script>
@endsection