<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Periode;
use App\Models\Keuangan;
use Barryvdh\DomPDF\Facade\Pdf;

class UnitLaporanController extends Controller
{
    // 1. Daftar Laporan (Hanya yang Disetujui milik unit aktif)
    public function index()
    {
        $unitId = Auth::guard('unit')->user()->id_unit_usaha;

        $periodes = Periode::with('verifikasi')
                    ->where('id_unit_usaha', $unitId)
                    ->whereHas('verifikasi', function ($q) {
                        $q->where('status_verifikasi', 'Disetujui');
                    })
                    ->orderBy('tahun', 'desc')
                    ->orderBy('id_periode', 'desc')
                    ->get();

        foreach ($periodes as $p) {
            $p->total_pemasukan = Keuangan::where('id_periode', $p->id_periode)->sum('pemasukan');
            $p->total_pengeluaran = Keuangan::where('id_periode', $p->id_periode)->sum('pengeluaran');
            $p->jumlah_transaksi = Keuangan::where('id_periode', $p->id_periode)->count();
        }

        return view('unit.laporan.index', compact('periodes'));
    }

    // 2. Preview Laporan (HTML Pratinjau)
    public function preview($id_periode)
    {
        $unitId = Auth::guard('unit')->user()->id_unit_usaha;

        $periode = Periode::with(['unitUsaha', 'verifikasi'])
                    ->where('id_unit_usaha', $unitId)
                    ->where('id_periode', $id_periode)
                    ->firstOrFail();

        // Pastikan hanya periode yang disetujui yang bisa dicetak
        if (!$periode->verifikasi || $periode->verifikasi->status_verifikasi !== 'Disetujui') {
            return redirect('/unit/laporan')->with('error', 'Laporan periode ini belum disetujui oleh Admin.');
        }

        $transaksis = Keuangan::where('id_periode', $id_periode)
                        ->orderBy('id_keuangan', 'asc')
                        ->get();

        $totalPemasukan = $transaksis->sum('pemasukan');
        $totalPengeluaran = $transaksis->sum('pengeluaran');

        return view('unit.laporan.preview', compact('periode', 'transaksis', 'totalPemasukan', 'totalPengeluaran'));
    }

    // 3. Cetak PDF Laporan
    public function cetak($id_periode)
    {
        $unitId = Auth::guard('unit')->user()->id_unit_usaha;

        $periode = Periode::with(['unitUsaha', 'verifikasi'])
                    ->where('id_unit_usaha', $unitId)
                    ->where('id_periode', $id_periode)
                    ->firstOrFail();

        if (!$periode->verifikasi || $periode->verifikasi->status_verifikasi !== 'Disetujui') {
            abort(403, 'Laporan belum disetujui.');
        }

        $transaksis = Keuangan::where('id_periode', $id_periode)
                        ->orderBy('id_keuangan', 'asc')
                        ->get();

        $totalPemasukan = $transaksis->sum('pemasukan');
        $totalPengeluaran = $transaksis->sum('pengeluaran');

        $pdf = Pdf::loadView('unit.laporan.pdf', compact('periode', 'transaksis', 'totalPemasukan', 'totalPengeluaran'));
        $pdf->setPaper('A4', 'landscape');

        return $pdf->stream('Laporan_Keuangan_' . $periode->unitUsaha->nama_unit_usaha . '_' . $periode->bulan . '_' . $periode->tahun . '.pdf');
    }
}