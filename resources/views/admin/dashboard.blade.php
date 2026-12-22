@extends('layouts.admin')

@section('content')
    <!-- Banner Sapaan Admin -->
    <div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-primary via-primary to-secondary text-white p-6 sm:p-8 mb-8 shadow-card">
        <div class="absolute -right-12 -top-12 w-56 h-56 rounded-full bg-white/10"></div>
        <div class="absolute right-24 -bottom-16 w-40 h-40 rounded-full bg-white/5"></div>

        <div class="relative flex flex-col sm:flex-row items-start sm:items-center justify-between gap-6">
            <div class="max-w-3xl">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/15 text-xs font-semibold tracking-wide mb-3">
                    <x-icon name="shield-check" class="w-4 h-4" />
                    Admin BUMDes
                </span>
                <h2 class="text-2xl sm:text-3xl font-bold leading-snug lg:whitespace-nowrap">
                    Selamat Datang, {{ Auth::guard('admin')->user()->nama_admin }}
                </h2>
                <p class="text-sm text-white/80 mt-2">
                    Pantau pencatatan, verifikasi keuangan, dan laporan operasional BUMDes Sambimulyo.
                </p>
            </div>

            <!-- Widget Hari/Tanggal/Jam Realtime -->
            <div class="shrink-0 self-start sm:self-center bg-white/15 backdrop-blur-sm border border-white/25 rounded-2xl px-5 py-3.5 text-white shadow-card-hover">
                <div class="flex items-center gap-2 text-[11px] font-semibold uppercase tracking-wider text-white/80">
                    <x-icon name="calendar" class="w-4 h-4" />
                    <span id="realtimeDate">Memuat tanggal...</span>
                </div>
                <div class="mt-1 flex items-baseline gap-1.5">
                    <span id="realtimeClock" class="text-2xl sm:text-3xl font-bold tracking-tight num-tabular">00:00:00</span>
                    <span class="text-xs font-semibold text-white/80">WIB</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistik Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <a href="/admin/data-unit" class="card card-interactive p-6 flex justify-between items-center group">
            <div>
                <p class="text-[11px] font-semibold text-outline uppercase tracking-[0.4px] group-hover:text-secondary transition">Total Unit Usaha</p>
                <h3 class="text-3xl font-bold text-primary mt-2 num-tabular">{{ $totalUnit }} <span class="text-base font-semibold text-slate-500">Unit</span></h3>
                <p class="text-xs font-medium text-emerald mt-1.5">Semua unit aktif</p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-secondary-container text-secondary flex items-center justify-center transition group-hover:scale-105">
                <x-icon name="building" class="w-6 h-6" />
            </div>
        </a>

        <a href="/admin/pencatatan" class="card card-interactive p-6 flex justify-between items-center group">
            <div>
                <p class="text-[11px] font-semibold text-outline uppercase tracking-[0.4px] group-hover:text-secondary transition">Total Data Keuangan</p>
                <h3 class="text-3xl font-bold text-primary mt-2 num-tabular">{{ $totalKeuangan }} <span class="text-base font-semibold text-slate-500">Data</span></h3>
                <p class="text-xs font-medium text-secondary mt-1.5">Seluruh transaksi tercatat</p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-secondary-container text-secondary flex items-center justify-center transition group-hover:scale-105">
                <x-icon name="banknotes" class="w-6 h-6" />
            </div>
        </a>

        <a href="/admin/verifikasi" class="card card-interactive p-6 flex justify-between items-center group">
            <div>
                <p class="text-[11px] font-semibold text-outline uppercase tracking-[0.4px] group-hover:text-amber transition">Verifikasi Menunggu</p>
                <h3 class="text-3xl font-bold text-amber mt-2 num-tabular">{{ $verifikasiMenunggu }} <span class="text-base font-semibold text-slate-500">Data</span></h3>
                <p class="text-xs font-medium text-amber-text mt-1.5">Perlu ditindaklanjuti</p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-amber-container text-amber flex items-center justify-center transition group-hover:scale-105">
                <x-icon name="clock" class="w-6 h-6" />
            </div>
        </a>
    </div>

    <!-- Grafik Analitik -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
        <!-- Tren Keuangan Unit Usaha -->
        <div class="card p-6 lg:col-span-2">
            <div class="flex flex-col sm:flex-row justify-between sm:items-center gap-3 mb-4">
                <div>
                    <h3 class="text-lg font-bold text-primary">Tren Keuangan Unit Usaha</h3>
                    <p class="text-xs text-slate-500 mt-0.5">
                        Pergerakan pendapatan dan pencatatan terverifikasi bulanan
                        @if(count($trenLabels) > 0)
                            ({{ $trenLabels[0] }} – {{ $trenLabels[count($trenLabels)-1] }})
                        @endif
                    </p>
                </div>
                <div class="flex items-center gap-1.5 bg-surface-container p-1 rounded-lg" id="trenFilterGroup">
                    <button type="button" data-filter="semua" class="filter-btn px-3 py-1.5 rounded-md text-xs font-semibold transition bg-primary text-white">Semua</button>
                    <button type="button" data-filter="pendapatan" class="filter-btn px-3 py-1.5 rounded-md text-xs font-semibold transition text-slate-600 hover:bg-surface-container-high">Pendapatan</button>
                    <button type="button" data-filter="pencatatan" class="filter-btn px-3 py-1.5 rounded-md text-xs font-semibold transition text-slate-600 hover:bg-surface-container-high">Pencatatan</button>
                </div>
            </div>
            <div class="relative h-72">
                <canvas id="chartTrenAdmin"></canvas>
            </div>
            <div class="mt-4 pt-3 border-t border-outline-variant flex flex-wrap items-center gap-4 text-xs text-slate-600">
                <span class="inline-flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-primary inline-block"></span> Total Pendapatan</span>
                <span class="inline-flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-emerald inline-block"></span> Pencatatan Terverifikasi</span>
            </div>
        </div>

        <!-- Proporsi Unit Usaha -->
        <div class="card p-6 flex flex-col justify-between">
            <div>
                <h3 class="text-lg font-bold text-primary">Proporsi Unit Usaha</h3>
                <p class="text-xs text-slate-500 mt-0.5">Kontribusi pendapatan dari {{ $totalUnit }} unit aktif</p>
            </div>

            <div class="relative w-48 h-48 mx-auto my-4">
                <canvas id="chartProporsiUnit"></canvas>
                <div class="absolute inset-0 flex flex-col items-center justify-center pointer-events-none">
                    <span class="text-2xl font-bold text-primary num-tabular">{{ $persenTerverifikasi }}%</span>
                    <span class="text-[11px] font-medium text-outline">Terverifikasi</span>
                </div>
            </div>

            <div class="space-y-2 text-xs">
                @php
                    $warnaProporsi = ['bg-primary', 'bg-emerald', 'bg-secondary', 'bg-amber'];
                @endphp
                @forelse($proporsiLabels as $idx => $label)
                    <div class="flex justify-between items-center">
                        <span class="inline-flex items-center gap-2 text-slate-700">
                            <span class="w-2.5 h-2.5 rounded-full {{ $warnaProporsi[$idx] ?? 'bg-outline' }} inline-block"></span>
                            {{ $label }}
                        </span>
                        <span class="font-semibold text-slate-800 num-tabular">{{ $proporsiPersen[$idx] ?? 0 }}%</span>
                    </div>
                @empty
                    <p class="text-center text-outline py-2">Belum ada data pendapatan.</p>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Tabel Aktivitas Terkini -->
    <div class="card p-6">
        <div class="flex justify-between items-center mb-4">
            <div>
                <h3 class="text-lg font-bold text-primary">Aktivitas Terkini</h3>
                <p class="text-xs text-slate-500 mt-0.5">Riwayat pencatatan dan status verifikasi laporan unit usaha.</p>
            </div>
            <a href="/admin/verifikasi/riwayat" class="text-sm font-semibold text-secondary hover:text-primary transition duration-150">
                Lihat Semua →
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-outline-variant text-[11px] text-outline uppercase tracking-[0.4px] bg-surface-container-low">
                        <th class="py-3 px-4 font-semibold">Tanggal</th>
                        <th class="py-3 px-4 font-semibold">Unit Usaha</th>
                        <th class="py-3 px-4 font-semibold">Aktivitas</th>
                        <th class="py-3 px-4 font-semibold">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($aktivitas as $act)
                    <tr class="border-b border-outline-variant hover:bg-surface-container-low transition duration-150">
                        <td class="py-3.5 px-4 text-sm text-slate-600 num-tabular">
                            {{ $act->tanggal_verifikasi ? \Carbon\Carbon::parse($act->tanggal_verifikasi)->format('d-m-Y') : \Carbon\Carbon::parse($act->created_at)->format('d-m-Y') }}
                        </td>
                        <td class="py-3.5 px-4 text-sm font-semibold text-slate-800">{{ $act->periode->unitUsaha->nama_unit_usaha }}</td>
                        <td class="py-3.5 px-4 text-sm text-slate-600">Pencatatan Periode {{ $act->periode->bulan }} {{ $act->periode->tahun }}</td>
                        <td class="py-3.5 px-4 text-sm">
                            @if($act->status_verifikasi == 'Menunggu')
                                <span class="badge badge-warning"><span>●</span> Menunggu</span>
                            @elseif($act->status_verifikasi == 'Disetujui')
                                <span class="badge badge-success"><span>●</span> Disetujui</span>
                            @elseif($act->status_verifikasi == 'Ditolak')
                                <span class="badge badge-danger"><span>●</span> Ditolak</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="py-6 text-center text-sm text-outline">Belum ada aktivitas terkini.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Chart.js CDN & Inisialisasi -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const formatRupiah = (val) => 'Rp ' + Number(val || 0).toLocaleString('id-ID');

            // === Realtime Clock (Hari/Tanggal/Jam) ===
            function updateRealtimeClock() {
                const now = new Date();
                const dateEl = document.getElementById('realtimeDate');
                const clockEl = document.getElementById('realtimeClock');
                if (!dateEl || !clockEl) return;

                dateEl.textContent = now.toLocaleDateString('id-ID', {
                    weekday: 'long',
                    day: 'numeric',
                    month: 'long',
                    year: 'numeric'
                });

                clockEl.textContent = now.toLocaleTimeString('id-ID', {
                    hour: '2-digit',
                    minute: '2-digit',
                    second: '2-digit',
                    hour12: false
                }).replace(/\./g, ':');
            }
            updateRealtimeClock();
            setInterval(updateRealtimeClock, 1000);

            // === 1. Line/Area Chart Tren Keuangan ===
            const ctxTren = document.getElementById('chartTrenAdmin').getContext('2d');
            const gradNavy = ctxTren.createLinearGradient(0, 0, 0, 280);
            gradNavy.addColorStop(0, 'rgba(22, 58, 95, 0.22)');
            gradNavy.addColorStop(1, 'rgba(22, 58, 95, 0.0)');

            const gradEmerald = ctxTren.createLinearGradient(0, 0, 0, 280);
            gradEmerald.addColorStop(0, 'rgba(21, 154, 114, 0.22)');
            gradEmerald.addColorStop(1, 'rgba(21, 154, 114, 0.0)');

            const trenLabels = @json($trenLabels);
            const trenPendapatan = @json($trenPendapatan);
            const trenTerverifikasi = @json($trenTerverifikasi);

            const chartTren = new Chart(ctxTren, {
                type: 'line',
                data: {
                    labels: trenLabels,
                    datasets: [
                        {
                            label: 'Total Pendapatan',
                            data: trenPendapatan,
                            borderColor: '#163A5F',
                            backgroundColor: gradNavy,
                            borderWidth: 2.5,
                            pointBackgroundColor: '#163A5F',
                            pointBorderColor: '#FFFFFF',
                            pointBorderWidth: 2,
                            pointRadius: 4,
                            tension: 0.35,
                            fill: true
                        },
                        {
                            label: 'Pencatatan Terverifikasi',
                            data: trenTerverifikasi,
                            borderColor: '#159A72',
                            backgroundColor: gradEmerald,
                            borderWidth: 2.5,
                            pointBackgroundColor: '#159A72',
                            pointBorderColor: '#FFFFFF',
                            pointBorderWidth: 2,
                            pointRadius: 4,
                            tension: 0.35,
                            fill: true
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    interaction: { mode: 'index', intersect: false },
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: '#163A5F',
                            padding: 10,
                            titleFont: { family: 'Poppins', size: 12, weight: '600' },
                            bodyFont: { family: 'Poppins', size: 12 },
                            callbacks: {
                                label: function (context) {
                                    return context.dataset.label + ': ' + formatRupiah(context.parsed.y);
                                }
                            }
                        }
                    },
                    scales: {
                        x: {
                            grid: { display: false },
                            ticks: { font: { family: 'Poppins', size: 11 }, color: '#94A3B8' }
                        },
                        y: {
                            beginAtZero: true,
                            grid: { color: '#E2E8F0', drawBorder: false },
                            ticks: {
                                font: { family: 'Poppins', size: 11 },
                                color: '#94A3B8',
                                callback: function (value) {
                                    if (value === 0) return 'Rp 0';
                                    return 'Rp ' + (value / 1000000).toLocaleString('id-ID') + ' Jt';
                                }
                            }
                        }
                    }
                }
            });

            // Filter tombol Semua / Pendapatan / Pencatatan
            const filterBtns = document.querySelectorAll('#trenFilterGroup .filter-btn');
            filterBtns.forEach(btn => {
                btn.addEventListener('click', function () {
                    const filter = this.dataset.filter;
                    filterBtns.forEach(b => {
                        b.classList.remove('bg-primary', 'text-white');
                        b.classList.add('text-slate-600', 'hover:bg-surface-container-high');
                    });
                    this.classList.remove('text-slate-600', 'hover:bg-surface-container-high');
                    this.classList.add('bg-primary', 'text-white');

                    if (filter === 'semua') {
                        chartTren.setDatasetVisibility(0, true);
                        chartTren.setDatasetVisibility(1, true);
                    } else if (filter === 'pendapatan') {
                        chartTren.setDatasetVisibility(0, true);
                        chartTren.setDatasetVisibility(1, false);
                    } else if (filter === 'pencatatan') {
                        chartTren.setDatasetVisibility(0, false);
                        chartTren.setDatasetVisibility(1, true);
                    }
                    chartTren.update();
                });
            });

            // === 2. Donut Proporsi Unit Usaha ===
            const ctxProporsi = document.getElementById('chartProporsiUnit').getContext('2d');
            const proporsiLabels = @json($proporsiLabels);
            const proporsiValues = @json($proporsiValues);

            new Chart(ctxProporsi, {
                type: 'doughnut',
                data: {
                    labels: proporsiLabels,
                    datasets: [{
                        data: proporsiValues,
                        backgroundColor: ['#163A5F', '#159A72', '#245581', '#D97706'],
                        borderColor: '#FFFFFF',
                        borderWidth: 2,
                        hoverOffset: 4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '68%',
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: '#163A5F',
                            padding: 10,
                            titleFont: { family: 'Poppins', size: 12, weight: '600' },
                            bodyFont: { family: 'Poppins', size: 12 },
                            callbacks: {
                                label: function (context) {
                                    const label = context.label || '';
                                    const val = context.parsed || 0;
                                    return label + ': ' + formatRupiah(val);
                                }
                            }
                        }
                    }
                }
            });
        });
    </script>
@endsection