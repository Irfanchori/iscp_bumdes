<?php

namespace App\Http\Controllers;

use App\Models\UnitUsaha;
use App\Models\Periode;
use App\Models\Keuangan;

class AdminPencatatanController extends Controller
{
    public function index()
    {
        $units = UnitUsaha::orderBy('id_unit_usaha', 'asc')->get();
        return view('admin.pencatatan.index', compact('units'));
    }

    // Layer 2: Hanya periode yang sudah terverifikasi (Disetujui / Ditolak)
    public function showUnit($id_unit)
    {
        $unit = UnitUsaha::findOrFail($id_unit);

        $bulanOrderSql = "FIELD(bulan, 'Desember','November','Oktober','September','Agustus','Juli','Juni','Mei','April','Maret','Februari','Januari')";

        $periodes = Periode::with('verifikasi')
                    ->where('id_unit_usaha', $id_unit)
                    ->whereHas('verifikasi', function ($q) {
                        $q->whereIn('status_verifikasi', ['Disetujui', 'Ditolak']);
                    })
                    ->orderBy('tahun', 'desc')
                    ->orderByRaw($bulanOrderSql . ' ASC')
                    ->orderBy('id_periode', 'desc')
                    ->get();

        return view('admin.pencatatan.unit', compact('unit', 'periodes'));
    }

    // Layer 3: Rincian hanya transaksi yang sudah terkirim & periode terverifikasi
    public function detailPeriode($id_periode)
    {
        $periode = Periode::with(['unitUsaha', 'verifikasi'])->findOrFail($id_periode);

        if (!$periode->verifikasi || !in_array($periode->verifikasi->status_verifikasi, ['Disetujui', 'Ditolak'])) {
            abort(404);
        }

        $transaksis = Keuangan::where('id_periode', $id_periode)
                        ->whereNotNull('submitted_at')
                        ->orderBy('id_keuangan', 'asc')
                        ->get();

        $totalPemasukan = $transaksis->sum('pemasukan');
        $totalPengeluaran = $transaksis->sum('pengeluaran');

        return view('admin.pencatatan.detail', compact('periode', 'transaksis', 'totalPemasukan', 'totalPengeluaran'));
    }
}