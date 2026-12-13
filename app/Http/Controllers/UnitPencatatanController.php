<?php

namespace App\Http\Controllers;

use App\Models\Periode;
use App\Models\Keuangan;
use App\Models\Verifikasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UnitPencatatanController extends Controller
{
    // 1. Menampilkan daftar periode milik unit usaha yang login
    public function index()
    {
        $unitId = Auth::guard('unit')->user()->id_unit_usaha;
        
        $periodes = Periode::with('verifikasi')
                    ->where('id_unit_usaha', $unitId)
                    ->orderBy('tahun', 'desc')
                    ->orderBy('id_periode', 'desc')
                    ->get();

        return view('unit.pencatatan.index', compact('periodes'));
    }

    // 2. Menampilkan form tambah periode
    public function create()
    {
        return view('unit.pencatatan.create');
    }

    // 3. Menyimpan periode baru
    public function store(Request $request)
    {
        $request->validate([
            'bulan' => 'required|string',
            'tahun' => 'required|numeric|min:2024|max:2030',
        ]);

        $unitId = Auth::guard('unit')->user()->id_unit_usaha;

        // Cek apakah periode ini sudah pernah dibuat
        $exists = Periode::where('id_unit_usaha', $unitId)
                    ->where('bulan', $request->bulan)
                    ->where('tahun', $request->tahun)
                    ->exists();

        if ($exists) {
            return back()->withErrors(['bulan' => 'Periode ini sudah Anda buat sebelumnya.'])->withInput();
        }

        // Buat Periode
        $periode = Periode::create([
            'id_unit_usaha' => $unitId,
            'bulan' => $request->bulan,
            'tahun' => $request->tahun,
            'tanggal_pengajuan' => now(),
        ]);

        // Buatkan entri Verifikasi awal dengan status 'Menunggu'
        Verifikasi::create([
            'id_periode' => $periode->id_periode,
            'status_verifikasi' => 'Menunggu'
        ]);

        return redirect('/unit/pencatatan')->with('success', 'Periode berhasil dibuat. Silakan mulai input transaksi.');
    }

    // 4. Menampilkan detail transaksi per periode
    public function show($id)
    {
        $unitId = Auth::guard('unit')->user()->id_unit_usaha;
        
        $periode = Periode::with('verifikasi')
                    ->where('id_unit_usaha', $unitId)
                    ->where('id_periode', $id)
                    ->firstOrFail();

        $transaksis = Keuangan::where('id_periode', $id)
                        ->orderBy('tanggal', 'asc')
                        ->orderBy('id_keuangan', 'asc')
                        ->get();

        $totalPemasukan = $transaksis->sum('pemasukan');
        $totalPengeluaran = $transaksis->sum('pengeluaran');

        return view('unit.pencatatan.show', compact('periode', 'transaksis', 'totalPemasukan', 'totalPengeluaran'));
    }

    // 5. Menampilkan form tambah transaksi
    public function createTransaksi($id_periode)
    {
        $periode = Periode::findOrFail($id_periode);
        return view('unit.pencatatan.create-transaksi', compact('periode'));
    }

    // 6. Menyimpan transaksi baru dan memanggil recalculate
    public function storeTransaksi(Request $request, $id_periode)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'no_bukti' => 'required|string|max:20',
            'uraian' => 'required|string',
            'jenis_transaksi' => 'required|in:Pemasukan,Pengeluaran',
            'nominal' => 'required|numeric|min:1',
        ]);

        $pemasukan = $request->jenis_transaksi == 'Pemasukan' ? $request->nominal : 0;
        $pengeluaran = $request->jenis_transaksi == 'Pengeluaran' ? $request->nominal : 0;

        Keuangan::create([
            'id_periode' => $id_periode,
            'tanggal' => $request->tanggal,
            'no_bukti' => $request->no_bukti,
            'uraian' => $request->uraian,
            'pemasukan' => $pemasukan,
            'pengeluaran' => $pengeluaran,
            'saldo' => 0, 
        ]);

        $this->recalculateSaldo($id_periode);

        return redirect('/unit/pencatatan/' . $id_periode)->with('success', 'Transaksi berhasil ditambahkan!');
    }

    // 7. Fungsi Menghitung Ulang Saldo Berjalan (Running Balance)
    private function recalculateSaldo($id_periode)
    {
        $transaksis = Keuangan::where('id_periode', $id_periode)
                        ->orderBy('tanggal', 'asc')
                        ->orderBy('id_keuangan', 'asc')
                        ->get();

        $saldoBerjalan = 0;

        foreach ($transaksis as $trx) {
            $saldoBerjalan += $trx->pemasukan;
            $saldoBerjalan -= $trx->pengeluaran;

            $trx->saldo = $saldoBerjalan;
            $trx->save();
        }
    }

        // 8. Menampilkan form edit transaksi
    public function editTransaksi($id_periode, $id_keuangan)
    {
        $periode = Periode::findOrFail($id_periode);
        $transaksi = Keuangan::where('id_periode', $id_periode)->findOrFail($id_keuangan);
        
        return view('unit.pencatatan.edit-transaksi', compact('periode', 'transaksi'));
    }

    // 9. Menyimpan perubahan transaksi & hitung ulang saldo
    public function updateTransaksi(Request $request, $id_periode, $id_keuangan)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'no_bukti' => 'required|string|max:20',
            'uraian' => 'required|string',
            'jenis_transaksi' => 'required|in:Pemasukan,Pengeluaran',
            'nominal' => 'required|numeric|min:1',
        ]);

        $transaksi = Keuangan::where('id_periode', $id_periode)->findOrFail($id_keuangan);

        $pemasukan = $request->jenis_transaksi == 'Pemasukan' ? $request->nominal : 0;
        $pengeluaran = $request->jenis_transaksi == 'Pengeluaran' ? $request->nominal : 0;

        $transaksi->update([
            'tanggal' => $request->tanggal,
            'no_bukti' => $request->no_bukti,
            'uraian' => $request->uraian,
            'pemasukan' => $pemasukan,
            'pengeluaran' => $pengeluaran,
        ]);

        // WAJIB: Hitung ulang saldo setelah diubah
        $this->recalculateSaldo($id_periode);

        return redirect('/unit/pencatatan/' . $id_periode)->with('success', 'Transaksi berhasil diperbarui!');
    }

    // 10. Menghapus transaksi & hitung ulang saldo
    public function destroyTransaksi($id_periode, $id_keuangan)
    {
        $transaksi = Keuangan::where('id_periode', $id_periode)->findOrFail($id_keuangan);
        $transaksi->delete();

        // WAJIB: Hitung ulang saldo setelah dihapus
        $this->recalculateSaldo($id_periode);

        return redirect('/unit/pencatatan/' . $id_periode)->with('success', 'Transaksi berhasil dihapus!');
    }
}