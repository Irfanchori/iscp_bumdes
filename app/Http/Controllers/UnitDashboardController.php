<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Periode;
use App\Models\Keuangan;
use App\Models\Verifikasi;
use Carbon\Carbon;

class UnitDashboardController extends Controller
{
    public function index()
    {
        $unit = Auth::guard('unit')->user();
        $unitId = $unit->id_unit_usaha;

        $bulanMap = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
        ];
        $bulanSingkat = [
            'Januari'=>'Jan','Februari'=>'Feb','Maret'=>'Mar','April'=>'Apr','Mei'=>'Mei','Juni'=>'Jun',
            'Juli'=>'Jul','Agustus'=>'Agu','September'=>'Sep','Oktober'=>'Okt','November'=>'Nov','Desember'=>'Des'
        ];
        $bulanUrut = [
            'Januari'=>1,'Februari'=>2,'Maret'=>3,'April'=>4,'Mei'=>5,'Juni'=>6,
            'Juli'=>7,'Agustus'=>8,'September'=>9,'Oktober'=>10,'November'=>11,'Desember'=>12
        ];

        $now = Carbon::now();
        $bulanIni = $bulanMap[$now->month];
        $tahunIni = $now->year;

        // 1. Periode bulan berjalan
        $periodeBulanIni = Periode::with('verifikasi')
                            ->where('id_unit_usaha', $unitId)
                            ->where('bulan', $bulanIni)
                            ->where('tahun', $tahunIni)
                            ->first();

        if (!$periodeBulanIni) {
            $statusLaporan = 'Belum Ada Data';
            $statusBadge = 'bg-gray-100 text-gray-600';
        } else {
            $statusVerif = $periodeBulanIni->verifikasi->status_verifikasi ?? 'Menunggu';
            if ($statusVerif === 'Disetujui') {
                $statusLaporan = 'Disetujui';
                $statusBadge = 'bg-green-100 text-green-700';
            } elseif ($statusVerif === 'Ditolak') {
                $statusLaporan = 'Ditolak';
                $statusBadge = 'bg-red-100 text-red-700';
            } else {
                $statusLaporan = 'Menunggu Verifikasi';
                $statusBadge = 'bg-yellow-100 text-yellow-700';
            }
        }

        // 2. Total transaksi unit
        $totalTransaksi = Keuangan::whereHas('periode', function ($q) use ($unitId) {
            $q->where('id_unit_usaha', $unitId);
        })->count();

        // 3. Pendapatan & pengeluaran bulan berjalan
        $totalPendapatan = 0;
        $totalPengeluaran = 0;
        if ($periodeBulanIni) {
            $totalPendapatan = Keuangan::where('id_periode', $periodeBulanIni->id_periode)->sum('pemasukan');
            $totalPengeluaran = Keuangan::where('id_periode', $periodeBulanIni->id_periode)->sum('pengeluaran');
        }

        // 4. 3 periode terbaru
        $transaksiTerbaru = Periode::with('verifikasi')
                            ->where('id_unit_usaha', $unitId)
                            ->orderBy('tahun', 'desc')
                            ->orderBy('id_periode', 'desc')
                            ->take(3)
                            ->get();

        // === 5. Grafik Tren Pendapatan vs Pengeluaran per Periode (Unit Ini) ===
        $trenRaw = DB::table('keuangan')
            ->join('periode', 'keuangan.id_periode', '=', 'periode.id_periode')
            ->where('periode.id_unit_usaha', $unitId)
            ->selectRaw('periode.tahun, periode.bulan, SUM(keuangan.pemasukan) as total_pemasukan, SUM(keuangan.pengeluaran) as total_pengeluaran')
            ->groupBy('periode.tahun', 'periode.bulan')
            ->get();

        $trenSorted = $trenRaw->sortBy(function ($item) use ($bulanUrut) {
            return ((int)$item->tahun * 100) + ($bulanUrut[$item->bulan] ?? 0);
        })->values();

        $trenWindow = $trenSorted->take(-6)->values();

        $unitTrenLabels = $trenWindow->map(fn($i) => ($bulanSingkat[$i->bulan] ?? $i->bulan) . ' ' . $i->tahun)->toArray();
        $unitTrenPemasukan = $trenWindow->map(fn($i) => (float)$i->total_pemasukan)->toArray();
        $unitTrenPengeluaran = $trenWindow->map(fn($i) => (float)$i->total_pengeluaran)->toArray();

        // === 6. Distribusi Status Verifikasi Periode Unit ===
        $statusCounts = Verifikasi::whereHas('periode', function ($q) use ($unitId) {
                            $q->where('id_unit_usaha', $unitId);
                        })
                        ->selectRaw('status_verifikasi, COUNT(*) as jumlah')
                        ->groupBy('status_verifikasi')
                        ->pluck('jumlah', 'status_verifikasi');

        $statusDisetujui = (int)($statusCounts['Disetujui'] ?? 0);
        $statusMenunggu = (int)($statusCounts['Menunggu'] ?? 0);
        $statusDitolak = (int)($statusCounts['Ditolak'] ?? 0);

        return view('unit.dashboard', compact(
            'unit', 'bulanIni', 'tahunIni', 'statusLaporan', 'statusBadge',
            'totalTransaksi', 'totalPendapatan', 'totalPengeluaran', 'transaksiTerbaru',
            'unitTrenLabels', 'unitTrenPemasukan', 'unitTrenPengeluaran',
            'statusDisetujui', 'statusMenunggu', 'statusDitolak'
        ));
    }
}