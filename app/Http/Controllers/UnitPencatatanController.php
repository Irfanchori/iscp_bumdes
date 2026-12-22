<?php

namespace App\Http\Controllers;

use App\Models\Periode;
use App\Models\Keuangan;
use App\Models\Verifikasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UnitPencatatanController extends Controller
{
    // Helper: cek apakah periode sudah dikunci (Disetujui)
    private function isLocked(Periode $periode): bool
    {
        return $periode->verifikasi && $periode->verifikasi->status_verifikasi === 'Disetujui';
    }

    // 1. Daftar Periode milik Unit Usaha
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

    // 2. Form Tambah Periode
    public function create()
    {
        return view('unit.pencatatan.create');
    }

    // 3. Simpan Periode Baru (TIDAK membuat Verifikasi otomatis)
    public function store(Request $request)
    {
        $request->validate([
            'bulan' => 'required|string',
            'tahun' => 'required|numeric|min:2024|max:2030',
        ]);

        $unitId = Auth::guard('unit')->user()->id_unit_usaha;

        $exists = Periode::where('id_unit_usaha', $unitId)
                    ->where('bulan', $request->bulan)
                    ->where('tahun', $request->tahun)
                    ->exists();

        if ($exists) {
            return back()->withErrors(['bulan' => 'Periode ini sudah Anda buat sebelumnya.'])->withInput();
        }

        $periode = Periode::create([
            'id_unit_usaha' => $unitId,
            'bulan' => $request->bulan,
            'tahun' => $request->tahun,
            'tanggal_pengajuan' => now(),
        ]);

        // Verifikasi TIDAK dibuat di sini. Akan dibuat saat Unit menekan tombol Kirim.

        return redirect('/unit/pencatatan/' . $periode->id_periode)
            ->with('success', 'Periode berhasil dibuat. Silakan mulai input transaksi.');
    }

    // 4. Detail Catatan Keuangan (Pemisahan dari Status Verifikasi Admin)
    public function show($id)
    {
        $unitId = Auth::guard('unit')->user()->id_unit_usaha;
        
        $periode = Periode::with('verifikasi')
                    ->where('id_unit_usaha', $unitId)
                    ->where('id_periode', $id)
                    ->firstOrFail();

        $transaksis = Keuangan::where('id_periode', $id)
                        ->orderBy('id_keuangan', 'asc')
                        ->get();

        $totalPemasukan = $transaksis->sum('pemasukan');
        $totalPengeluaran = $transaksis->sum('pengeluaran');

        $lastTransaksi = null;
        $saldoSebelum = 0;
        if (session('last_transaksi_id')) {
            $lastTransaksi = Keuangan::where('id_periode', $id)
                            ->where('id_keuangan', session('last_transaksi_id'))
                            ->first();
            if ($lastTransaksi) {
                $delta = $lastTransaksi->pemasukan - $lastTransaksi->pengeluaran;
                $saldoSebelum = $lastTransaksi->saldo - $delta;
            }
        }

        $isLocked = $this->isLocked($periode);

        return view('unit.pencatatan.show', compact(
            'periode', 'transaksis', 'totalPemasukan', 'totalPengeluaran',
            'lastTransaksi', 'saldoSebelum', 'isLocked'
        ));
    }

    // 5. Form Tambah Transaksi
    public function createTransaksi($id_periode)
    {
        $unitId = Auth::guard('unit')->user()->id_unit_usaha;
        $periode = Periode::with('verifikasi')->where('id_unit_usaha', $unitId)->findOrFail($id_periode);

        if ($this->isLocked($periode)) {
            return redirect('/unit/pencatatan/' . $id_periode)
                ->withErrors(['lock' => 'Periode ini sudah disetujui Admin, transaksi tidak dapat ditambah.']);
        }

        return view('unit.pencatatan.create-transaksi', compact('periode'));
    }

    // 6. Simpan Transaksi Baru & Hitung Ulang Saldo (submitted_at default NULL = draft)
    public function storeTransaksi(Request $request, $id_periode)
    {
        $unitId = Auth::guard('unit')->user()->id_unit_usaha;
        $periode = Periode::with('verifikasi')->where('id_unit_usaha', $unitId)->findOrFail($id_periode);

        if ($this->isLocked($periode)) {
            return redirect('/unit/pencatatan/' . $id_periode)
                ->withErrors(['lock' => 'Periode ini sudah disetujui Admin, transaksi tidak dapat ditambah.']);
        }

        $request->validate([
            'tanggal' => 'required|date',
            'no_bukti' => 'required|string|max:20',
            'uraian' => 'required|string',
            'jenis_transaksi' => 'required|in:Pemasukan,Pengeluaran',
            'nominal' => 'required|numeric|min:1',
        ]);

        $pemasukan = $request->jenis_transaksi == 'Pemasukan' ? $request->nominal : 0;
        $pengeluaran = $request->jenis_transaksi == 'Pengeluaran' ? $request->nominal : 0;

        $transaksi = Keuangan::create([
            'id_periode' => $id_periode,
            'tanggal' => $request->tanggal,
            'no_bukti' => $request->no_bukti,
            'uraian' => $request->uraian,
            'pemasukan' => $pemasukan,
            'pengeluaran' => $pengeluaran,
            'saldo' => 0,
            'submitted_at' => null, // Draft
        ]);

        $this->recalculateSaldo($id_periode);

        return redirect('/unit/pencatatan/' . $id_periode)
            ->with('success', 'Data transaksi berhasil disimpan!')
            ->with('last_transaksi_id', $transaksi->id_keuangan);
    }

    // 7. Form Edit Transaksi
    public function editTransaksi($id_periode, $id_keuangan)
    {
        $unitId = Auth::guard('unit')->user()->id_unit_usaha;
        $periode = Periode::with('verifikasi')->where('id_unit_usaha', $unitId)->findOrFail($id_periode);

        if ($this->isLocked($periode)) {
            return redirect('/unit/pencatatan/' . $id_periode)
                ->withErrors(['lock' => 'Periode ini sudah disetujui Admin, transaksi tidak dapat diubah.']);
        }

        $transaksi = Keuangan::where('id_periode', $id_periode)->findOrFail($id_keuangan);
        
        return view('unit.pencatatan.edit-transaksi', compact('periode', 'transaksi'));
    }

    // 8. Update Transaksi & Hitung Ulang Saldo (submitted_at di-reset NULL = draft)
    public function updateTransaksi(Request $request, $id_periode, $id_keuangan)
    {
        $unitId = Auth::guard('unit')->user()->id_unit_usaha;
        $periode = Periode::with('verifikasi')->where('id_unit_usaha', $unitId)->findOrFail($id_periode);

        if ($this->isLocked($periode)) {
            return redirect('/unit/pencatatan/' . $id_periode)
                ->withErrors(['lock' => 'Periode ini sudah disetujui Admin, transaksi tidak dapat diubah.']);
        }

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
            'submitted_at' => null, // Reset ke draft karena data berubah
        ]);

        $this->recalculateSaldo($id_periode);

        return redirect('/unit/pencatatan/' . $id_periode)
            ->with('success', 'Transaksi berhasil diperbarui!')
            ->with('last_transaksi_id', $transaksi->id_keuangan);
    }

    // 9. Hapus Transaksi & Hitung Ulang Saldo
    public function destroyTransaksi($id_periode, $id_keuangan)
    {
        $unitId = Auth::guard('unit')->user()->id_unit_usaha;
        $periode = Periode::with('verifikasi')->where('id_unit_usaha', $unitId)->findOrFail($id_periode);

        if ($this->isLocked($periode)) {
            return redirect('/unit/pencatatan/' . $id_periode)
                ->withErrors(['lock' => 'Periode ini sudah disetujui Admin, transaksi tidak dapat dihapus.']);
        }

        $transaksi = Keuangan::where('id_periode', $id_periode)->findOrFail($id_keuangan);
        $transaksi->delete();

        $this->recalculateSaldo($id_periode);

        return redirect('/unit/pencatatan/' . $id_periode)->with('success', 'Transaksi berhasil dihapus!');
    }

    // 10. Kirim Data Keuangan ke Admin untuk Verifikasi (AJAX/Pop-up)
    public function kirim(Request $request, $id_periode)
    {
        $unitId = Auth::guard('unit')->user()->id_unit_usaha;
        $periode = Periode::with('verifikasi')->where('id_unit_usaha', $unitId)->findOrFail($id_periode);

        if ($this->isLocked($periode)) {
            return response()->json([
                'status' => 'info',
                'message' => 'Laporan periode ini sudah disetujui oleh Admin.'
            ]);
        }

        $jumlahTransaksi = Keuangan::where('id_periode', $id_periode)->count();
        if ($jumlahTransaksi === 0) {
            return response()->json([
                'status' => 'error',
                'message' => 'Belum ada transaksi yang dicatat pada periode ini.'
            ], 422);
        }

        $verifikasi = Verifikasi::where('id_periode', $id_periode)->first();
        if ($verifikasi) {
            if ($verifikasi->status_verifikasi !== 'Menunggu') {
                // Reset jejak penolakan lama saat dikirim ulang
                $verifikasi->update([
                    'status_verifikasi' => 'Menunggu',
                    'catatan_verifikasi' => null,
                    'id_admin' => null,
                    'tanggal_verifikasi' => null,
                ]);
            } else {
                $verifikasi->touch();
            }
        } else {
            Verifikasi::create([
                'id_periode' => $id_periode,
                'status_verifikasi' => 'Menunggu'
            ]);
        }

        // Tandai semua transaksi draft menjadi submitted
        Keuangan::where('id_periode', $id_periode)
            ->whereNull('submitted_at')
            ->update(['submitted_at' => now()]);

        // Reset semua tanda revisi saat dikirim ulang ke Admin
        Keuangan::where('id_periode', $id_periode)
            ->update(['perlu_revisi' => false]);

        $periode->update(['tanggal_pengajuan' => now()]);

        return response()->json([
            'status' => 'success',
            'message' => 'Notifikasi Verifikasi Telah Terkirim'
        ]);
    }

    // 11. Recalculate Saldo Berjalan
    private function recalculateSaldo($id_periode)
    {
        $transaksis = Keuangan::where('id_periode', $id_periode)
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
}