<?php

namespace App\Http\Controllers;

use App\Models\Verifikasi;
use App\Models\Keuangan;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanController extends Controller
{
    // Daftar urutan bulan untuk konversi filter periode
    private array $bulanMap = [
        'Januari' => 1, 'Februari' => 2, 'Maret' => 3, 'April' => 4,
        'Mei' => 5, 'Juni' => 6, 'Juli' => 7, 'Agustus' => 8,
        'September' => 9, 'Oktober' => 10, 'November' => 11, 'Desember' => 12
    ];

    // ==========================================
    // LAPORAN PENCATATAN KEUANGAN (3 TAHAP)
    // ==========================================

    public function indexPencatatan()
    {
        $laporans = Verifikasi::with(['periode.unitUsaha', 'admin'])
                    ->whereIn('status_verifikasi', ['Disetujui', 'Ditolak'])
                    ->orderBy('id_verifikasi', 'desc')
                    ->get();

        return view('admin.laporan.pencatatan', compact('laporans'));
    }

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
    // LAPORAN VERIFIKASI KEUANGAN (4 TAHAP BERBASIS PERIODE)
    // ==========================================

    // Tahap 1: Index + Filter Rentang Periode
    public function indexVerifikasi(Request $request)
    {
        // Default filter: Januari tahun berjalan s.d. Desember tahun berjalan
        $bulanMulai = $request->input('bulan_mulai', 'Januari');
        $tahunMulai = $request->input('tahun_mulai', date('Y'));
        $bulanSelesai = $request->input('bulan_selesai', 'Desember');
        $tahunSelesai = $request->input('tahun_selesai', date('Y'));

        $laporans = $this->getVerifikasiByPeriode($bulanMulai, $tahunMulai, $bulanSelesai, $tahunSelesai);
        $periodeLabel = $this->formatPeriodeLabel($bulanMulai, $tahunMulai, $bulanSelesai, $tahunSelesai);
        $bulanList = array_keys($this->bulanMap);

        return view('admin.laporan.verifikasi', compact(
            'laporans', 'bulanMulai', 'tahunMulai', 'bulanSelesai', 'tahunSelesai', 'periodeLabel', 'bulanList'
        ));
    }

    // Tahap 3: Preview Laporan Verifikasi Keuangan (HTML Pratinjau)
    public function previewVerifikasi(Request $request)
    {
        $bulanMulai = $request->input('bulan_mulai', 'Januari');
        $tahunMulai = $request->input('tahun_mulai', date('Y'));
        $bulanSelesai = $request->input('bulan_selesai', 'Desember');
        $tahunSelesai = $request->input('tahun_selesai', date('Y'));

        $laporans = $this->getVerifikasiByPeriode($bulanMulai, $tahunMulai, $bulanSelesai, $tahunSelesai);
        $periodeLabel = $this->formatPeriodeLabel($bulanMulai, $tahunMulai, $bulanSelesai, $tahunSelesai);

        $queryParams = http_build_query([
            'bulan_mulai' => $bulanMulai,
            'tahun_mulai' => $tahunMulai,
            'bulan_selesai' => $bulanSelesai,
            'tahun_selesai' => $tahunSelesai,
        ]);

        return view('admin.laporan.preview-verifikasi', compact('laporans', 'periodeLabel', 'queryParams'));
    }

    // Tahap 4: Cetak PDF Laporan Verifikasi Keuangan
    public function cetakVerifikasi(Request $request)
    {
        $bulanMulai = $request->input('bulan_mulai', 'Januari');
        $tahunMulai = $request->input('tahun_mulai', date('Y'));
        $bulanSelesai = $request->input('bulan_selesai', 'Desember');
        $tahunSelesai = $request->input('tahun_selesai', date('Y'));

        $laporans = $this->getVerifikasiByPeriode($bulanMulai, $tahunMulai, $bulanSelesai, $tahunSelesai);
        $periodeLabel = $this->formatPeriodeLabel($bulanMulai, $tahunMulai, $bulanSelesai, $tahunSelesai);

        $pdf = Pdf::loadView('admin.laporan.pdf-verifikasi', compact('laporans', 'periodeLabel'));
        $pdf->setPaper('A4', 'landscape');

        return $pdf->stream('Laporan_Verifikasi_Keuangan_' . $periodeLabel . '.pdf');
    }

    // Helper: Ambil Verifikasi berdasarkan rentang bulan & tahun
    private function getVerifikasiByPeriode($bulanMulai, $tahunMulai, $bulanSelesai, $tahunSelesai)
    {
        $startNum = ((int)$tahunMulai * 100) + ($this->bulanMap[$bulanMulai] ?? 1);
        $endNum   = ((int)$tahunSelesai * 100) + ($this->bulanMap[$bulanSelesai] ?? 12);

        if ($startNum > $endNum) {
            [$startNum, $endNum] = [$endNum, $startNum];
        }

        $all = Verifikasi::with(['periode.unitUsaha', 'admin'])
                    ->whereIn('status_verifikasi', ['Disetujui', 'Ditolak'])
                    ->orderBy('tanggal_verifikasi', 'desc')
                    ->orderBy('id_verifikasi', 'desc')
                    ->get();

        return $all->filter(function ($item) use ($startNum, $endNum) {
            if (!$item->periode) return false;
            $bulanNum = $this->bulanMap[$item->periode->bulan] ?? 0;
            $val = ((int)$item->periode->tahun * 100) + $bulanNum;
            return $val >= $startNum && $val <= $endNum;
        })->values();
    }

    // Helper: Format label periode (misal: "Januari - Maret 2026")
    private function formatPeriodeLabel($bulanMulai, $tahunMulai, $bulanSelesai, $tahunSelesai)
    {
        if ((int)$tahunMulai === (int)$tahunSelesai) {
            return "{$bulanMulai} - {$bulanSelesai} {$tahunMulai}";
        }
        return "{$bulanMulai} {$tahunMulai} - {$bulanSelesai} {$tahunSelesai}";
    }
}