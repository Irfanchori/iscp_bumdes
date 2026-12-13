<?php

namespace App\Http\Controllers;

use App\Models\Verifikasi;
use App\Models\Keuangan;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf; // Import library PDF

class LaporanController extends Controller
{
    // 1. Menampilkan halaman Laporan Pencatatan Keuangan
    public function indexPencatatan()
    {
        // Ambil semua data verifikasi yang sudah diproses (Disetujui/Ditolak)
        $laporans = Verifikasi::with(['periode.unitUsaha', 'admin'])
                    ->whereIn('status_verifikasi', ['Disetujui', 'Ditolak'])
                    ->orderBy('id_verifikasi', 'desc')
                    ->get();

        return view('admin.laporan.pencatatan', compact('laporans'));
    }

    // 2. Mencetak PDF Laporan Pencatatan
    public function cetakPencatatan($id_verifikasi)
    {
        $verifikasi = Verifikasi::with(['periode.unitUsaha'])->findOrFail($id_verifikasi);
        
        $transaksis = Keuangan::where('id_periode', $verifikasi->id_periode)
                        ->orderBy('tanggal', 'asc')
                        ->get();

        $totalPemasukan = $transaksis->sum('pemasukan');
        $totalPengeluaran = $transaksis->sum('pengeluaran');

        // Load view khusus PDF
        $pdf = Pdf::loadView('admin.laporan.pdf-pencatatan', compact('verifikasi', 'transaksis', 'totalPemasukan', 'totalPengeluaran'));
        
        // Atur ukuran kertas (A4, Landscape)
        $pdf->setPaper('A4', 'landscape');

        // Download atau stream
        return $pdf->stream('Laporan_Pencatatan_' . $verifikasi->periode->unitUsaha->nama_unit_usaha . '.pdf');
    }

    // 3. Menampilkan halaman Laporan Verifikasi
    public function indexVerifikasi()
    {
        $laporans = Verifikasi::with(['periode.unitUsaha', 'admin'])
                    ->whereIn('status_verifikasi', ['Disetujui', 'Ditolak'])
                    ->orderBy('id_verifikasi', 'desc')
                    ->get();

        return view('admin.laporan.verifikasi', compact('laporans'));
    }

    // 4. Mencetak PDF Laporan Verifikasi
    public function cetakVerifikasi()
    {
        // Ambil semua riwayat verifikasi
        $laporans = Verifikasi::with(['periode.unitUsaha', 'admin'])
                    ->whereIn('status_verifikasi', ['Disetujui', 'Ditolak'])
                    ->orderBy('id_verifikasi', 'desc')
                    ->get();

        $pdf = Pdf::loadView('admin.laporan.pdf-verifikasi', compact('laporans'));
        $pdf->setPaper('A4', 'landscape');

        return $pdf->stream('Laporan_Verifikasi_Keuangan.pdf');
    }
}