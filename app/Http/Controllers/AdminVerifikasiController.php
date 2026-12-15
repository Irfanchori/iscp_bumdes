<?php

namespace App\Http\Controllers;

use App\Models\Verifikasi;
use App\Models\Keuangan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminVerifikasiController extends Controller
{
    // 1. Daftar pengajuan yang menunggu verifikasi
    public function index()
    {
        $verifikasis = Verifikasi::with(['periode.unitUsaha'])
                        ->where('status_verifikasi', 'Menunggu')
                        ->orderBy('id_verifikasi', 'asc')
                        ->get();

        return view('admin.verifikasi.index', compact('verifikasis'));
    }

    // 2. Halaman Riwayat Verifikasi Keuangan (Disetujui & Ditolak)
    public function riwayat()
    {
        $riwayats = Verifikasi::with(['periode.unitUsaha', 'admin'])
                        ->whereIn('status_verifikasi', ['Disetujui', 'Ditolak'])
                        ->orderBy('tanggal_verifikasi', 'desc')
                        ->orderBy('id_verifikasi', 'desc')
                        ->get();

        return view('admin.verifikasi.riwayat', compact('riwayats'));
    }

    // 3. Detail transaksi yang akan diverifikasi
    public function show($id_verifikasi)
    {
        $verifikasi = Verifikasi::with(['periode.unitUsaha'])->findOrFail($id_verifikasi);
        
        $transaksis = Keuangan::where('id_periode', $verifikasi->id_periode)
                        ->orderBy('tanggal', 'asc')
                        ->orderBy('id_keuangan', 'asc')
                        ->get();

        $totalPemasukan = $transaksis->sum('pemasukan');
        $totalPengeluaran = $transaksis->sum('pengeluaran');

        return view('admin.verifikasi.show', compact('verifikasi', 'transaksis', 'totalPemasukan', 'totalPengeluaran'));
    }

    // 4. Proses verifikasi (Setujui / Tolak)
    public function process(Request $request, $id_verifikasi)
    {
        $request->validate([
            'status_verifikasi' => 'required|in:Disetujui,Ditolak',
            'catatan_verifikasi' => 'nullable|string'
        ]);

        $verifikasi = Verifikasi::findOrFail($id_verifikasi);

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