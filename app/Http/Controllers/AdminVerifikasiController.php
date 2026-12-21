<?php

namespace App\Http\Controllers;

use App\Models\Verifikasi;
use App\Models\Keuangan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminVerifikasiController extends Controller
{
    public function index()
    {
        $verifikasis = Verifikasi::with(['periode.unitUsaha'])
                        ->where('status_verifikasi', 'Menunggu')
                        ->orderBy('id_verifikasi', 'asc')
                        ->get();

        return view('admin.verifikasi.index', compact('verifikasis'));
    }

    public function riwayat()
    {
        $riwayats = Verifikasi::with(['periode.unitUsaha', 'admin'])
                        ->whereIn('status_verifikasi', ['Disetujui', 'Ditolak'])
                        ->orderBy('tanggal_verifikasi', 'desc')
                        ->orderBy('id_verifikasi', 'desc')
                        ->get();

        return view('admin.verifikasi.riwayat', compact('riwayats'));
    }

    public function show($id_verifikasi)
    {
        $verifikasi = Verifikasi::with(['periode.unitUsaha'])->findOrFail($id_verifikasi);
        
        $transaksis = Keuangan::where('id_periode', $verifikasi->id_periode)
                        ->whereNotNull('submitted_at')
                        ->orderBy('id_keuangan', 'asc')
                        ->get();

        $totalPemasukan = $transaksis->sum('pemasukan');
        $totalPengeluaran = $transaksis->sum('pengeluaran');

        return view('admin.verifikasi.show', compact('verifikasi', 'transaksis', 'totalPemasukan', 'totalPengeluaran'));
    }

    public function process(Request $request, $id_verifikasi)
    {
        $verifikasi = Verifikasi::findOrFail($id_verifikasi);

        $request->validate([
            'status_verifikasi' => 'required|in:Disetujui,Ditolak',
            'catatan_verifikasi' => 'nullable|string',
            'revisi_ids' => 'nullable|array',
            'revisi_ids.*' => 'integer',
        ]);

        if ($request->status_verifikasi === 'Ditolak') {
            $catatan = trim((string) $request->input('catatan_verifikasi', ''));
            $revisiIds = $request->input('revisi_ids', []);
            if (empty($revisiIds) && $catatan === '') {
                return back()->withErrors([
                    'catatan_verifikasi' => 'Pilih minimal satu transaksi yang perlu direvisi atau isi catatan verifikasi.'
                ])->withInput();
            }
        }

        // Reset semua tanda revisi pada periode ini dulu
        Keuangan::where('id_periode', $verifikasi->id_periode)
            ->update(['perlu_revisi' => false]);

        // Jika Ditolak, tandai baris yang dicentang
        if ($request->status_verifikasi === 'Ditolak') {
            $revisiIds = $request->input('revisi_ids', []);
            if (!empty($revisiIds)) {
                Keuangan::where('id_periode', $verifikasi->id_periode)
                    ->whereIn('id_keuangan', $revisiIds)
                    ->update(['perlu_revisi' => true]);
            }
        }

        $verifikasi->update([
            'id_admin' => Auth::guard('admin')->user()->id_admin,
            'tanggal_verifikasi' => now(),
            'status_verifikasi' => $request->status_verifikasi,
            'catatan_verifikasi' => $request->catatan_verifikasi,
        ]);

        $pesan = $request->status_verifikasi == 'Disetujui' 
            ? 'Laporan berhasil disetujui!' 
            : 'Laporan telah ditolak dan dikembalikan ke unit usaha.';
        
        return redirect('/admin/verifikasi')->with('success', $pesan);
    }
}