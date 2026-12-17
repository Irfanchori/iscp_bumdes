<?php

namespace App\Http\Controllers;

use App\Models\UnitUsaha;
use App\Models\Keuangan;
use App\Models\Verifikasi;
use App\Models\Periode;
use Illuminate\Support\Facades\DB;

class AdminDashboardController extends Controller
{
    public function index()
    {
        // Metrik kartu: hanya transaksi yang sudah terkirim
        $totalUnit = UnitUsaha::count();
        $totalKeuangan = Keuangan::whereNotNull('submitted_at')->count();
        $verifikasiMenunggu = Verifikasi::where('status_verifikasi', 'Menunggu')->count();

        $aktivitas = Verifikasi::with(['periode.unitUsaha', 'admin'])
                        ->orderBy('updated_at', 'desc')
                        ->take(5)
                        ->get();

        // Tren keuangan bulanan (hanya submitted)
        $bulanUrut = [
            'Januari'=>1,'Februari'=>2,'Maret'=>3,'April'=>4,'Mei'=>5,'Juni'=>6,
            'Juli'=>7,'Agustus'=>8,'September'=>9,'Oktober'=>10,'November'=>11,'Desember'=>12
        ];
        $bulanSingkat = [
            'Januari'=>'Jan','Februari'=>'Feb','Maret'=>'Mar','April'=>'Apr','Mei'=>'Mei','Juni'=>'Jun',
            'Juli'=>'Jul','Agustus'=>'Agu','September'=>'Sep','Oktober'=>'Okt','November'=>'Nov','Desember'=>'Des'
        ];

        $trenRaw = DB::table('keuangan')
            ->join('periode', 'keuangan.id_periode', '=', 'periode.id_periode')
            ->leftJoin('verifikasi', 'periode.id_periode', '=', 'verifikasi.id_periode')
            ->whereNotNull('keuangan.submitted_at')
            ->selectRaw("periode.tahun, periode.bulan,
                SUM(keuangan.pemasukan) as total_pendapatan,
                SUM(CASE WHEN verifikasi.status_verifikasi = 'Disetujui' THEN keuangan.pemasukan ELSE 0 END) as pencatatan_terverifikasi")
            ->groupBy('periode.tahun', 'periode.bulan')
            ->get();

        $trenSorted = $trenRaw->sortBy(function ($item) use ($bulanUrut) {
            return ((int)$item->tahun * 100) + ($bulanUrut[$item->bulan] ?? 0);
        })->values();

        $trenWindow = $trenSorted->take(-6)->values();

        $trenLabels = $trenWindow->map(fn($i) => ($bulanSingkat[$i->bulan] ?? $i->bulan) . ' ' . $i->tahun)->toArray();
        $trenPendapatan = $trenWindow->map(fn($i) => (float)$i->total_pendapatan)->toArray();
        $trenTerverifikasi = $trenWindow->map(fn($i) => (float)$i->pencatatan_terverifikasi)->toArray();

        // Proporsi Unit Usaha (hanya submitted)
        $proporsiRaw = DB::table('keuangan')
            ->join('periode', 'keuangan.id_periode', '=', 'periode.id_periode')
            ->join('unit_usaha', 'periode.id_unit_usaha', '=', 'unit_usaha.id_unit_usaha')
            ->whereNotNull('keuangan.submitted_at')
            ->selectRaw('unit_usaha.nama_unit_usaha, SUM(keuangan.pemasukan) as total_pendapatan')
            ->groupBy('unit_usaha.id_unit_usaha', 'unit_usaha.nama_unit_usaha')
            ->orderByDesc('total_pendapatan')
            ->get();

        $grandTotalPendapatan = $proporsiRaw->sum('total_pendapatan');
        $topUnits = $proporsiRaw->take(3);
        $restUnits = $proporsiRaw->slice(3);
        $restTotal = $restUnits->sum('total_pendapatan');

        $proporsiLabels = [];
        $proporsiValues = [];
        $proporsiPersen = [];

        foreach ($topUnits as $u) {
            $proporsiLabels[] = $u->nama_unit_usaha;
            $val = (float)$u->total_pendapatan;
            $proporsiValues[] = $val;
            $proporsiPersen[] = $grandTotalPendapatan > 0 ? round(($val / $grandTotalPendapatan) * 100) : 0;
        }
        if ($restUnits->count() > 0) {
            $proporsiLabels[] = $restUnits->count() . ' Unit Lainnya';
            $proporsiValues[] = (float)$restTotal;
            $proporsiPersen[] = $grandTotalPendapatan > 0 ? round(($restTotal / $grandTotalPendapatan) * 100) : 0;
        }

        $totalPeriode = Periode::count();
        $periodeDisetujui = Verifikasi::where('status_verifikasi', 'Disetujui')->count();
        $persenTerverifikasi = $totalPeriode > 0 ? round(($periodeDisetujui / $totalPeriode) * 100) : 0;

        return view('admin.dashboard', compact(
            'totalUnit', 'totalKeuangan', 'verifikasiMenunggu', 'aktivitas',
            'trenLabels', 'trenPendapatan', 'trenTerverifikasi',
            'proporsiLabels', 'proporsiValues', 'proporsiPersen',
            'persenTerverifikasi'
        ));
    }
}