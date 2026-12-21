@extends('layouts.admin')

@section('content')
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-primary">Data Unit Usaha</h2>
        <p class="text-slate-500 text-sm mt-1">Kelola data unit usaha yang terdaftar dalam sistem BUMDes Sambimulyo.</p>
    </div>

    @if(session('success'))
        <div class="bg-emerald-container border border-emerald/30 text-emerald-text px-4 py-3 rounded-lg mb-4 text-sm">
            {{ session('success') }}
        </div>
    @endif

    <div class="card p-6">
        <div class="flex flex-col sm:flex-row justify-between items-center gap-4 mb-4">
            <div class="w-full sm:w-80 relative">
                <input type="text" id="searchUnit" onkeyup="filterTable('searchUnit', 'tableUnit')"
                       placeholder="Cari data unit usaha..."
                       class="input pl-9 text-sm">
                <x-icon name="search" class="w-4 h-4 absolute left-3 top-3 text-outline" />
            </div>

            <a href="/admin/data-unit/create" class="btn btn-primary w-full sm:w-auto">
                <x-icon name="plus" class="w-4 h-4" /> Tambah Data
            </a>
        </div>

        <div class="overflow-x-auto">
            <table id="tableUnit" class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-outline-variant text-[11px] text-outline uppercase tracking-[0.4px] bg-surface-container-low">
                        <th class="py-3 px-4 font-semibold w-12">ID</th>
                        <th class="py-3 px-4 font-semibold">Nama Unit Usaha</th>
                        <th class="py-3 px-4 font-semibold">Alamat</th>
                        <th class="py-3 px-4 font-semibold">Email</th>
                        <th class="py-3 px-4 font-semibold">Nomor Telepon</th>
                        <th class="py-3 px-4 font-semibold text-center w-28">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($units as $index => $unit)
                    <tr class="border-b border-outline-variant hover:bg-surface-container-low transition duration-150">
                        <td class="py-3 px-4 text-sm text-slate-600 num-tabular">{{ $index + 1 }}</td>
                        <td class="py-3 px-4 text-sm font-semibold text-slate-800">
                            <div class="flex items-center gap-2.5">
                                <div class="w-8 h-8 rounded-full bg-secondary-container text-secondary flex items-center justify-center font-bold text-xs">
                                    {{ substr($unit->nama_unit_usaha, 0, 1) }}
                                </div>
                                {{ $unit->nama_unit_usaha }}
                            </div>
                        </td>
                        <td class="py-3 px-4 text-sm text-slate-600 max-w-xs truncate" title="{{ $unit->alamat_unit_usaha }}">{{ $unit->alamat_unit_usaha }}</td>
                        <td class="py-3 px-4 text-sm text-slate-600">{{ $unit->email }}</td>
                        <td class="py-3 px-4 text-sm text-slate-600 num-tabular">{{ $unit->no_tlpn }}</td>
                        <td class="py-3 px-4 text-sm text-center">
                            <div class="flex justify-center items-center gap-3">
                                <a href="/admin/data-unit/{{ $unit->id_unit_usaha }}/edit" class="text-secondary hover:text-primary transition cursor-pointer" title="Edit">
                                    <x-icon name="pencil" class="w-4 h-4" />
                                </a>
                                <button type="button" onclick="openDeleteModal('/admin/data-unit/{{ $unit->id_unit_usaha }}')" class="text-coral hover:text-coral-hover transition cursor-pointer" title="Hapus">
                                    <x-icon name="trash" class="w-4 h-4" />
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-6 text-slate-500">Belum ada data unit usaha.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4 text-xs text-slate-500">
            Menampilkan {{ $units->count() }} dari {{ $units->count() }} data
        </div>
    </div>

    <!-- Modal Konfirmasi Hapus -->
    <div id="deleteModal" class="hidden fixed inset-0 bg-gray-900/30 backdrop-blur-md flex items-center justify-center z-50 transition-opacity duration-200">
        <div class="bg-white rounded-2xl p-8 max-w-sm w-full mx-4 shadow-card-hover border border-outline-variant">
            <div class="text-center">
                <div class="mx-auto flex items-center justify-center h-16 w-16 rounded-full bg-coral-container mb-4">
                    <x-icon name="exclamation-triangle" class="w-8 h-8 text-coral" />
                </div>
                <h3 class="text-xl font-bold text-primary mb-2">Konfirmasi Hapus</h3>
                <p class="text-sm text-slate-500 mb-6 leading-relaxed">Apakah Anda yakin ingin menghapus data unit usaha ini? Tindakan ini tidak dapat dibatalkan.</p>
            </div>
            <form id="deleteForm" method="POST" class="flex justify-center space-x-3">
                @csrf
                @method('DELETE')
                <button type="button" onclick="closeDeleteModal()" class="btn btn-outline w-full">Batal</button>
                <button type="submit" class="btn btn-destructive w-full">Ya, Hapus</button>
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