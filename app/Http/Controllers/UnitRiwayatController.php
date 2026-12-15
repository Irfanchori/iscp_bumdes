<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Periode;
use App\Models\Keuangan;

class UnitRiwayatController extends Controller
{
    public function index()
    {
        $unitId = Auth::guard('unit')->user()->id_unit_usaha;

        $periodes = Periode::with('verifikasi')
                    ->where('id_unit_usaha', $unitId)
                    ->orderBy('tahun', 'desc')
                    ->orderBy('id_periode', 'desc')
                    ->get();

        // Hitung total pemasukan & pengeluaran per periode untuk ringkasan di tabel
        foreach ($periodes as $p) {
            $p->total_pemasukan = Keuangan::where('id_periode', $p->id_periode)->sum('pemasukan');
            $p->total_pengeluaran = Keuangan::where('id_periode', $p->id_periode)->sum('pengeluaran');
            $p->jumlah_transaksi = Keuangan::where('id_periode', $p->id_periode)->count();
        }

        return view('unit.riwayat.index', compact('periodes'));
    }
}