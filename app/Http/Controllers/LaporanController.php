<?php

namespace App\Http\Controllers;

use App\Models\Verifikasi;
use App\Models\Keuangan;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanController extends Controller
{
    // ==========================================
    // LAPORAN PENCATATAN KEUANGAN (3 TAHAP)
    // ==========================================

    // Tahap 1: Daftar Laporan Pencatatan Keuangan (Index)
    public function indexPencatatan()
    {
        $laporans = Verifikasi::with(['periode.unitUsaha', 'admin'])
                    ->whereIn('status_verifikasi', ['Disetujui', 'Ditolak'])
                    ->orderBy('id_verifikasi', 'desc')
                    ->get();

        return view('admin.laporan.pencatatan', compact('laporans'));
    }

    // Tahap 2: Preview Laporan Pencatatan Keuangan (HTML Pratinjau)
    public function previewPencatatan($id_verifikasi)
    {
        $verifikasi = Verifikasi::with(['periode.unitUsaha', 'admin'])->findOrFail($id_verifikasi);
        
        $transaksis = Keuangan::where('id_periode', $verifikasi->id_periode)
                        ->orderBy('tanggal', 'asc')
                        ->orderBy('id_keuangan', 'asc')
                        ->get();

        $totalPemasukan = $transaksis->sum('pemasukan');
        $totalPengeluaran = $transaksis->sum('pengeluaran');

        return view('admin.laporan.preview-pencatatan', compact('verifikasi', 'transaksis', 'totalPemasukan', 'totalPengeluaran'));
    }

    // Tahap 3: Cetak PDF Laporan Pencatatan
    public function cetakPencatatan($id_verifikasi)
    {
        $verifikasi = Verifikasi::with(['periode.unitUsaha', 'admin'])->findOrFail($id_verifikasi);
        
        $transaksis = Keuangan::where('id_periode', $verifikasi->id_periode)
                        ->orderBy('tanggal', 'asc')
                        ->orderBy('id_keuangan', 'asc')
                        ->get();

        $totalPemasukan = $transaksis->sum('pemasukan');
        $totalPengeluaran = $transaksis->sum('pengeluaran');

        $pdf = Pdf::loadView('admin.laporan.pdf-pencatatan', compact('verifikasi', 'transaksis', 'totalPemasukan', 'totalPengeluaran'));
        $pdf->setPaper('A4', 'landscape');

        return $pdf->stream('Laporan_Pencatatan_' . $verifikasi->periode->unitUsaha->nama_unit_usaha . '_' . $verifikasi->periode->bulan . '_' . $verifikasi->periode->tahun . '.pdf');
    }

    // ==========================================
    // LAPORAN VERIFIKASI KEUANGAN (SEMENTARA)
    // ==========================================

    public function indexVerifikasi()
    {
        $laporans = Verifikasi::with(['periode.unitUsaha', 'admin'])
                    ->whereIn('status_verifikasi', ['Disetujui', 'Ditolak'])
                    ->orderBy('id_verifikasi', 'desc')
                    ->get();

        return view('admin.laporan.verifikasi', compact('laporans'));
    }

    public function cetakVerifikasi()
    {
        $laporans = Verifikasi::with(['periode.unitUsaha', 'admin'])
                    ->whereIn('status_verifikasi', ['Disetujui', 'Ditolak'])
                    ->orderBy('id_verifikasi', 'desc')
                    ->get();

        $pdf = Pdf::loadView('admin.laporan.pdf-verifikasi', compact('laporans'));
        $pdf->setPaper('A4', 'landscape');

        return $pdf->stream('Laporan_Verifikasi_Keuangan.pdf');
    }
}