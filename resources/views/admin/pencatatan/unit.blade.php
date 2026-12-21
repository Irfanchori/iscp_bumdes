@extends('layouts.admin')

@section('content')
    <div class="mb-6 flex justify-between items-start gap-4">
        <div>
            <h2 class="text-2xl font-bold text-primary">Data Keuangan Unit Usaha</h2>
            <p class="text-slate-500 text-sm mt-1">Menampilkan daftar pencatatan keuangan Unit Usaha <span class="font-semibold text-slate-700">{{ $unit->nama_unit_usaha }}</span> yang telah diverifikasi.</p>
        </div>
        <a href="/admin/pencatatan"
           class="btn btn-outline !border-coral !text-coral hover:!bg-coral-container !py-1.5 !px-3 !text-xs shrink-0">
            <x-icon name="arrow-left" class="w-3.5 h-3.5" /> Kembali ke Daftar Unit
        </a>
    </div>

    <!-- Info Card Identitas Unit Usaha -->
    <div class="card p-5 mb-6 flex items-center gap-4">
        <div class="w-12 h-12 rounded-xl bg-secondary-container text-secondary flex items-center justify-center">
            <x-icon name="building" class="w-6 h-6" />
        </div>
        <div>
            <p class="text-sm font-bold text-primary">Nama Unit Usaha: {{ $unit->nama_unit_usaha }}</p>
            <p class="text-xs text-slate-500 mt-0.5 inline-flex items-center gap-1.5">
                <x-icon name="map-pin" class="w-3.5 h-3.5 text-outline" />
                Alamat: {{ $unit->alamat_unit_usaha }}
            </p>
        </div>
    </div>

    <div class="card p-6">
        <div class="mb-4 w-full sm:w-72 relative">
            <input type="text" id="searchPeriode"
                   placeholder="Cari periode..."
                   class="input pl-9 text-sm">
            <x-icon name="search" class="w-4 h-4 absolute left-3 top-3 text-outline" />
        </div>

        <div class="overflow-x-auto">
            <table id="tablePeriode" class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-outline-variant text-[11px] text-outline uppercase tracking-[0.4px] bg-surface-container-low">
                        <th class="py-3 px-4 font-semibold w-12">ID</th>
                        <th class="py-3 px-4 font-semibold">Periode</th>
                        <th class="py-3 px-4 font-semibold text-center">Status Verifikasi</th>
                        <th class="py-3 px-4 font-semibold text-center w-28">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($periodes as $index => $periode)
                    <tr class="border-b border-outline-variant hover:bg-surface-container-low transition duration-150 text-sm">
                        <td class="py-3 px-4 text-slate-600 num-tabular">{{ $index + 1 }}</td>
                        <td class="py-3 px-4 font-bold text-slate-800">{{ $periode->bulan }} {{ $periode->tahun }}</td>
                        <td class="py-3 px-4 text-center">
                            @if($periode->verifikasi && $periode->verifikasi->status_verifikasi == 'Disetujui')
                                <span class="badge badge-success"><span>●</span> Disetujui</span>
                            @elseif($periode->verifikasi && $periode->verifikasi->status_verifikasi == 'Ditolak')
                                <span class="badge badge-danger"><span>●</span> Ditolak</span>
                            @else
                                <span class="badge badge-warning"><span>●</span> Menunggu</span>
                            @endif
                        </td>
                        <td class="py-3 px-4 text-center">
                            <a href="/admin/pencatatan/periode/{{ $periode->id_periode }}"
                               class="inline-flex items-center gap-1 text-secondary hover:text-primary font-semibold text-xs transition duration-150 cursor-pointer">
                                <x-icon name="eye" class="w-3.5 h-3.5" /> Lihat
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-center py-6 text-slate-500">Unit usaha ini belum memiliki periode pencatatan.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4 flex justify-between items-center text-xs text-slate-500">
            <span id="infoPeriode"></span>
            <div id="paginationPeriode" class="flex items-center space-x-1"></div>
        </div>
    </div>

    <script>
        (function () {
            const tableId = 'tablePeriode';
            const searchInputId = 'searchPeriode';
            const infoId = 'infoPeriode';
            const controlsId = 'paginationPeriode';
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
                    prevBtn.className = `${base} ${currentPage === 1 ? 'border-outline-variant text-outline opacity-40 cursor-not-allowed' : 'border-outline-variant text-secondary hover:bg-surface-container cursor-pointer'}`;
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
                    nextBtn.className = `${base} ${currentPage === totalPages ? 'border-outline-variant text-outline opacity-40 cursor-not-allowed' : 'border-outline-variant text-secondary hover:bg-surface-container cursor-pointer'}`;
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