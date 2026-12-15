<?php

namespace App\Http\Controllers;

use App\Models\UnitUsaha;
use App\Models\Periode;
use App\Models\Keuangan;
use Illuminate\Http\Request;

class AdminPencatatanController extends Controller
{
    // Level 1: Daftar Unit Usaha
    public function index()
    {
        $units = UnitUsaha::orderBy('id_unit_usaha', 'asc')->get();
        return view('admin.pencatatan.index', compact('units'));
    }

    // Level 2: Daftar Periode per Unit Usaha
    public function showUnit($id_unit)
    {
        $unit = UnitUsaha::findOrFail($id_unit);

        $periodes = Periode::with('verifikasi')
                    ->where('id_unit_usaha', $id_unit)
                    ->orderBy('tahun', 'desc')
                    ->orderBy('id_periode', 'desc')
                    ->get();

        return view('admin.pencatatan.unit', compact('unit', 'periodes'));
    }

    // Level 3: Rincian Buku Kas per Periode
    public function detailPeriode($id_periode)
    {
        $periode = Periode::with(['unitUsaha', 'verifikasi'])->findOrFail($id_periode);

        $transaksis = Keuangan::where('id_periode', $id_periode)
                        ->orderBy('tanggal', 'asc')
                        ->orderBy('id_keuangan', 'asc')
                        ->get();

        $totalPemasukan = $transaksis->sum('pemasukan');
        $totalPengeluaran = $transaksis->sum('pengeluaran');

        return view('admin.pencatatan.detail', compact('periode', 'transaksis', 'totalPemasukan', 'totalPengeluaran'));
    }
}