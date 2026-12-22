@extends('layouts.unit')

@section('content')
    <!-- Banner Sapaan Unit Usaha -->
    <div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-emerald-text via-emerald to-emerald-text text-white p-6 sm:p-8 mb-8 shadow-card">
        <div class="absolute -right-12 -top-12 w-56 h-56 rounded-full bg-white/10"></div>
        <div class="absolute right-24 -bottom-16 w-40 h-40 rounded-full bg-white/5"></div>

        <div class="relative flex flex-col sm:flex-row items-start sm:items-center justify-between gap-6">
            <div class="max-w-xl">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/15 text-xs font-semibold tracking-wide mb-3">
                    <x-icon name="user-circle" class="w-4 h-4" />
                    Pengelola Unit Usaha
                </span>
                <h2 class="text-2xl sm:text-3xl font-bold leading-snug">
                    Selamat Datang, {{ $unit->nama_unit_usaha }}
                </h2>
                <p class="text-sm text-white/80 mt-2">
                    Kelola pencatatan keuangan operasional unit usaha Anda dengan tertib.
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

    <!-- Kartu Identitas Unit Usaha (Interaktif -> Profil Unit Usaha) -->
    <a href="/unit/profil"
       class="card card-interactive p-5 mb-6 flex items-start sm:items-center gap-4 group"
       title="Lihat & perbarui Profil Unit Usaha">
        <div class="w-12 h-12 rounded-xl bg-secondary-container text-secondary flex items-center justify-center shrink-0 transition duration-150 group-hover:scale-105">
            <x-icon name="building" class="w-6 h-6" />
        </div>
        <div>
            <p class="text-[11px] font-semibold text-outline uppercase tracking-[0.4px] mb-1">
                Identitas Unit Usaha
            </p>
            <h3 class="text-base font-bold text-primary leading-snug">
                {{ $unit->nama_unit_usaha }}
            </h3>
            <p class="text-xs text-slate-500 mt-1 inline-flex items-center gap-1.5">
                <x-icon name="map-pin" class="w-3.5 h-3.5 text-outline" />
                {{ $unit->alamat_unit_usaha }}
            </p>

            <div class="flex flex-wrap items-center gap-2 mt-2.5">
                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-surface-container text-slate-600 text-[11px] font-medium">
                    <x-icon name="user" class="w-3.5 h-3.5" /> {{ $unit->username }}
                </span>
                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-surface-container text-slate-600 text-[11px] font-medium">
                    <x-icon name="envelope" class="w-3.5 h-3.5" /> {{ $unit->email }}
                </span>
                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-surface-container text-slate-600 text-[11px] font-medium num-tabular">
                    <x-icon name="phone" class="w-3.5 h-3.5" /> {{ $unit->no_tlpn }}
                </span>
            </div>
        </div>
    </a>

    <!-- 4 Kartu Ringkasan Realtime (Clickable) -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">

        <a href="/unit/riwayat" class="card card-interactive p-5 flex justify-between items-center group">
            <div>
                <p class="text-[11px] font-semibold text-outline uppercase tracking-[0.4px] group-hover:text-secondary transition">Status Laporan {{ $bulanIni }}</p>
                <div class="mt-2.5">
                    @if($statusLaporan === 'Disetujui')
                        <span class="badge badge-success"><span>●</span> Disetujui</span>
                    @elseif($statusLaporan === 'Ditolak')
                        <span class="badge badge-danger"><span>●</span> Ditolak</span>
                    @elseif($statusLaporan === 'Menunggu Verifikasi')
                        <span class="badge badge-warning"><span>●</span> Menunggu</span>
                    @else
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-surface-container text-slate-500">
                            <span>●</span> {{ $statusLaporan }}
                        </span>
                    @endif
                </div>
            </div>
            <div class="w-11 h-11 rounded-xl bg-surface-container text-secondary flex items-center justify-center transition group-hover:scale-105">
                <x-icon name="chart-bar" class="w-5 h-5" />
            </div>
        </a>

        <a href="/unit/pencatatan" class="card card-interactive p-5 flex justify-between items-center group">
            <div>
                <p class="text-[11px] font-semibold text-outline uppercase tracking-[0.4px] group-hover:text-secondary transition">Total Transaksi Dicatat</p>
                <h3 class="text-2xl font-bold text-primary mt-2 num-tabular">{{ $totalTransaksi }} <span class="text-xs font-semibold text-slate-500">Transaksi</span></h3>
            </div>
            <div class="w-11 h-11 rounded-xl bg-secondary-container text-secondary flex items-center justify-center transition group-hover:scale-105">
                <x-icon name="banknotes" class="w-5 h-5" />
            </div>
        </a>

        <a href="/unit/pencatatan" class="card card-interactive p-5 flex justify-between items-center group">
            <div>
                <p class="text-[11px] font-semibold text-outline uppercase tracking-[0.4px] group-hover:text-emerald transition">Total Pendapatan ({{ $bulanIni }})</p>
                <h3 class="text-xl font-bold text-emerald mt-2 num-tabular">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</h3>
            </div>
            <div class="w-11 h-11 rounded-xl bg-emerald-container text-emerald flex items-center justify-center transition group-hover:scale-105">
                <x-icon name="trending-up" class="w-5 h-5" />
            </div>
        </a>

        <a href="/unit/pencatatan" class="card card-interactive p-5 flex justify-between items-center group">
            <div>
                <p class="text-[11px] font-semibold text-outline uppercase tracking-[0.4px] group-hover:text-coral transition">Total Pengeluaran ({{ $bulanIni }})</p>
                <h3 class="text-xl font-bold text-coral mt-2 num-tabular">Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}</h3>
            </div>
            <div class="w-11 h-11 rounded-xl bg-coral-container text-coral flex items-center justify-center transition group-hover:scale-105">
                <x-icon name="trending-down" class="w-5 h-5" />
            </div>
        </a>
    </div>

    <!-- Grafik Analitik Unit Usaha -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
        <div class="card p-6 lg:col-span-2">
            <div class="mb-4">
                <h3 class="text-lg font-bold text-primary">Tren Pendapatan vs Pengeluaran</h3>
                <p class="text-xs text-slate-500 mt-0.5">Perbandingan arus kas unit usaha per periode pencatatan.</p>
            </div>
            <div class="relative h-72">
                <canvas id="chartTrenUnit"></canvas>
            </div>
            <div class="mt-4 pt-3 border-t border-outline-variant flex flex-wrap items-center gap-4 text-xs text-slate-600">
                <span class="inline-flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-emerald inline-block"></span> Total Pendapatan</span>
                <span class="inline-flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-coral inline-block"></span> Total Pengeluaran</span>
            </div>
        </div>

        <div class="card p-6 flex flex-col justify-between">
            <div>
                <h3 class="text-lg font-bold text-primary">Status Verifikasi</h3>
                <p class="text-xs text-slate-500 mt-0.5">Ringkasan status verifikasi periode Anda.</p>
            </div>

            <div class="relative w-44 h-44 mx-auto my-4">
                <canvas id="chartStatusUnit"></canvas>
                <div class="absolute inset-0 flex flex-col items-center justify-center pointer-events-none">
                    <span class="text-2xl font-bold text-primary num-tabular">{{ $statusDisetujui + $statusMenunggu + $statusDitolak }}</span>
                    <span class="text-[11px] font-medium text-outline">Total Periode</span>
                </div>
            </div>

            <div class="space-y-2 text-xs">
                <div class="flex justify-between items-center">
                    <span class="inline-flex items-center gap-2 text-slate-700"><span class="w-2.5 h-2.5 rounded-full bg-emerald inline-block"></span> Disetujui</span>
                    <span class="font-semibold text-slate-800 num-tabular">{{ $statusDisetujui }}</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="inline-flex items-center gap-2 text-slate-700"><span class="w-2.5 h-2.5 rounded-full bg-amber inline-block"></span> Menunggu</span>
                    <span class="font-semibold text-slate-800 num-tabular">{{ $statusMenunggu }}</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="inline-flex items-center gap-2 text-slate-700"><span class="w-2.5 h-2.5 rounded-full bg-coral inline-block"></span> Ditolak</span>
                    <span class="font-semibold text-slate-800 num-tabular">{{ $statusDitolak }}</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabel Transaksi Terbaru -->
    <div class="card p-6">
        <div class="flex justify-between items-center mb-4">
            <div>
                <h3 class="text-lg font-bold text-primary">Transaksi Terbaru</h3>
                <p class="text-xs text-slate-500 mt-0.5">Tiga periode pencatatan terbaru unit usaha Anda.</p>
            </div>
            <a href="/unit/pencatatan" class="text-sm font-semibold text-secondary hover:text-primary transition duration-150">
                Lihat Semua →
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-outline-variant text-[11px] text-outline uppercase tracking-[0.4px] bg-surface-container-low">
                        <th class="py-3 px-4 font-semibold">Periode</th>
                        <th class="py-3 px-4 font-semibold text-center">Status Verifikasi</th>
                        <th class="py-3 px-4 font-semibold text-center w-28">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transaksiTerbaru as $item)
                    <tr class="border-b border-outline-variant hover:bg-surface-container-low transition duration-150 text-sm">
                        <td class="py-3.5 px-4 font-bold text-slate-800">{{ $item->bulan }} {{ $item->tahun }}</td>
                        <td class="py-3.5 px-4 text-center">
                            @php $st = $item->verifikasi->status_verifikasi ?? 'Menunggu'; @endphp
                            @if($st === 'Disetujui')
                                <span class="badge badge-success"><span>●</span> Disetujui</span>
                            @elseif($st === 'Ditolak')
                                <span class="badge badge-danger"><span>●</span> Ditolak</span>
                            @else
                                <span class="badge badge-warning"><span>●</span> Menunggu</span>
                            @endif
                        </td>
                        <td class="py-3.5 px-4 text-center">
                            <a href="/unit/pencatatan/{{ $item->id_periode }}" class="btn btn-outline !py-1.5 !px-3 !text-xs">Detail</a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" class="text-center py-6 text-slate-500 text-sm">
                            Belum ada data periode atau transaksi. Silakan mulai melalui menu <a href="/unit/pencatatan" class="text-secondary underline font-semibold">Input Data Keuangan</a>.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4 pt-3 border-t border-outline-variant flex items-center gap-2 text-xs text-slate-500">
            <x-icon name="information-circle" class="w-4 h-4 text-secondary shrink-0" />
            <span>Status verifikasi digunakan untuk mengetahui hasil pemeriksaan data keuangan.</span>
        </div>
    </div>

    <!-- Chart.js CDN & Inisialisasi Unit -->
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

            // === 1. Line/Area Chart Tren Unit ===
            const ctxTren = document.getElementById('chartTrenUnit').getContext('2d');
            const gradGreen = ctxTren.createLinearGradient(0, 0, 0, 280);
            gradGreen.addColorStop(0, 'rgba(21, 154, 114, 0.22)');
            gradGreen.addColorStop(1, 'rgba(21, 154, 114, 0.0)');

            const gradCoral = ctxTren.createLinearGradient(0, 0, 0, 280);
            gradCoral.addColorStop(0, 'rgba(220, 38, 38, 0.18)');
            gradCoral.addColorStop(1, 'rgba(220, 38, 38, 0.0)');

            new Chart(ctxTren, {
                type: 'line',
                data: {
                    labels: @json($unitTrenLabels),
                    datasets: [
                        {
                            label: 'Total Pendapatan',
                            data: @json($unitTrenPemasukan),
                            borderColor: '#159A72',
                            backgroundColor: gradGreen,
                            borderWidth: 2.5,
                            pointBackgroundColor: '#159A72',
                            pointBorderColor: '#FFFFFF',
                            pointBorderWidth: 2,
                            pointRadius: 4,
                            tension: 0.35,
                            fill: true
                        },
                        {
                            label: 'Total Pengeluaran',
                            data: @json($unitTrenPengeluaran),
                            borderColor: '#DC2626',
                            backgroundColor: gradCoral,
                            borderWidth: 2.5,
                            pointBackgroundColor: '#DC2626',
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

            // === 2. Doughnut Status Verifikasi ===
            const ctxStatus = document.getElementById('chartStatusUnit').getContext('2d');
            const statusData = [{{ $statusDisetujui }}, {{ $statusMenunggu }}, {{ $statusDitolak }}];

            new Chart(ctxStatus, {
                type: 'doughnut',
                data: {
                    labels: ['Disetujui', 'Menunggu', 'Ditolak'],
                    datasets: [{
                        data: statusData,
                        backgroundColor: ['#159A72', '#D97706', '#DC2626'],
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
                            bodyFont: { family: 'Poppins', size: 12 }
                        }
                    }
                }
            });
        });
    </script>
@endsection