<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Periode;
use App\Models\Keuangan;
use Carbon\Carbon;

class UnitDashboardController extends Controller
{
    public function index()
    {
        $unit = Auth::guard('unit')->user();
        $unitId = $unit->id_unit_usaha;

        // Mapping nama bulan Indonesia
        $bulanMap = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
        ];

        $now = Carbon::now();
        $bulanIni = $bulanMap[$now->month];
        $tahunIni = $now->year;

        // 1. Periode bulan berjalan milik unit ini
        $periodeBulanIni = Periode::with('verifikasi')
                            ->where('id_unit_usaha', $unitId)
                            ->where('bulan', $bulanIni)
                            ->where('tahun', $tahunIni)
                            ->first();

        // Tentukan status laporan bulan ini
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

        // 2. Total transaksi yang dicatat unit ini (seluruh periode)
        $totalTransaksi = Keuangan::whereHas('periode', function ($q) use ($unitId) {
            $q->where('id_unit_usaha', $unitId);
        })->count();

        // 3. Total pendapatan & pengeluaran bulan berjalan (jika periode bulan ini ada)
        $totalPendapatan = 0;
        $totalPengeluaran = 0;

        if ($periodeBulanIni) {
            $totalPendapatan = Keuangan::where('id_periode', $periodeBulanIni->id_periode)->sum('pemasukan');
            $totalPengeluaran = Keuangan::where('id_periode', $periodeBulanIni->id_periode)->sum('pengeluaran');
        }

        // 4. 3 periode terbaru milik unit ini untuk tabel Transaksi Terbaru
        $transaksiTerbaru = Periode::with('verifikasi')
                            ->where('id_unit_usaha', $unitId)
                            ->orderBy('tahun', 'desc')
                            ->orderBy('id_periode', 'desc')
                            ->take(3)
                            ->get();

        return view('unit.dashboard', compact(
            'unit',
            'bulanIni',
            'tahunIni',
            'statusLaporan',
            'statusBadge',
            'totalTransaksi',
            'totalPendapatan',
            'totalPengeluaran',
            'transaksiTerbaru'
        ));
    }
}